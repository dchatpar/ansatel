<?php
session_start();

// Database configurations
define('TRANSACTIONS_DB_SERVER', 'localhost');
define('TRANSACTIONS_DB_USERNAME', 'u362391755_transactions');
define('TRANSACTIONS_DB_PASSWORD', 'Partner@@@123');
define('TRANSACTIONS_DB_NAME', 'u362391755_transactions');

define('ORDERS_DB_SERVER', 'localhost');
define('ORDERS_DB_USERNAME', 'u362391755_orders_db');
define('ORDERS_DB_PASSWORD', 'Partner@@@123');
define('ORDERS_DB_NAME', 'u362391755_orders_db');

// Partner ID - in real app this would come from session
$partner_id = 'vansh1';

// Initialize variables
$balance = 0;
$earned = 0;
$withdrawn = 0;
$pending = 0;
$todayEarnings = 0;
$weekEarnings = 0;
$monthEarnings = 0;
$transactions = [];
$withdrawals = [];
$weeklyData = array_fill(0, 7, 0);
$message = '';
$error = '';

// Process form submissions with anti-duplicate protection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli(TRANSACTIONS_DB_SERVER, TRANSACTIONS_DB_USERNAME, TRANSACTIONS_DB_PASSWORD, TRANSACTIONS_DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Generate unique form token
    if (!isset($_SESSION['form_token'])) {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }
    
    // Process credit transaction with token verification
    if (isset($_POST['credit_amount']) && isset($_POST['form_token']) && $_POST['form_token'] === $_SESSION['form_token']) {
        $amount = floatval($_POST['credit_amount']);
        $note = $conn->real_escape_string($_POST['credit_note']);
        
        if ($amount <= 0) {
            $error = "Credit amount must be greater than 0";
        } else {
            // Get current balance first
            $balance_sql = "SELECT balance FROM $partner_id ORDER BY id DESC LIMIT 1";
            $balance_result = $conn->query($balance_sql);
            $current_balance = ($balance_result->num_rows > 0) ? $balance_result->fetch_assoc()['balance'] : 0;
            
            // Add transaction
            $sql = "INSERT INTO $partner_id (txn_type, txn_amount, txn_note, txn_status, txn_time, balance) 
                    VALUES ('credit', $amount, '$note', 'completed', NOW(), $current_balance + $amount)";
            
            if ($conn->query($sql) === TRUE) {
                // Update earned total
                $update_sql = "UPDATE $partner_id 
                              SET earned = earned + $amount 
                              ORDER BY id DESC LIMIT 1";
                if ($conn->query($update_sql)) {
                    $message = "Successfully credited ₹" . number_format($amount, 2);
                    // Regenerate token after successful submission
                    $_SESSION['form_token'] = bin2hex(random_bytes(32));
                } else {
                    $error = "Error updating earned total: " . $conn->error;
                }
            } else {
                $error = "Error processing credit: " . $conn->error;
            }
        }
    }
    
    // Process withdrawal request with token verification
    if (isset($_POST['withdraw_amount']) && isset($_POST['form_token']) && $_POST['form_token'] === $_SESSION['form_token']) {
        $amount = floatval($_POST['withdraw_amount']);
        $bank_name = $conn->real_escape_string($_POST['bank_name']);
        $bank_acc = $conn->real_escape_string($_POST['bank_acc']);
        $bank_ifsc = $conn->real_escape_string($_POST['bank_ifsc']);
        
        // Check if balance is sufficient
        $balance_check = $conn->query("SELECT balance FROM $partner_id ORDER BY id DESC LIMIT 1");
        $current_balance = $balance_check->fetch_assoc()['balance'];
        
        if ($amount > $current_balance) {
            $error = "Withdrawal amount exceeds available balance";
        } elseif ($amount < 100) {
            $error = "Minimum withdrawal amount is ₹100";
        } else {
            // Get current withdrawn and pending amounts
            $totals_check = $conn->query("SELECT withdrawn, pending FROM $partner_id ORDER BY id DESC LIMIT 1");
            $totals = $totals_check->fetch_assoc();
            $current_withdrawn = $totals['withdrawn'] ?? 0;
            $current_pending = $totals['pending'] ?? 0;
            
            // Add withdrawal request with updated balance
            $sql = "INSERT INTO $partner_id (txn_type, txn_amount, txn_note, txn_status, withdraw_status, withdraw_time, bank_name, bank_acc, bank_ifsc, balance) 
                    VALUES ('debit', $amount, 'Withdrawal request', 'pending', 'requested', NOW(), '$bank_name', '$bank_acc', '$bank_ifsc', $current_balance - $amount)";
            
            if ($conn->query($sql)) {
                // Update pending and withdrawn amounts
                $update_sql = "UPDATE $partner_id 
                              SET pending = pending + $amount,
                                  withdrawn = withdrawn + $amount
                              ORDER BY id DESC LIMIT 1";
                if ($conn->query($update_sql)) {
                    $message = "Withdrawal request submitted for ₹" . number_format($amount, 2);
                    // Regenerate token after successful submission
                    $_SESSION['form_token'] = bin2hex(random_bytes(32));
                } else {
                    $error = "Error updating pending amount: " . $conn->error;
                }
            } else {
                $error = "Error processing withdrawal: " . $conn->error;
            }
        }
    }
    
    $conn->close();
    
    // Redirect to prevent form resubmission
    if (empty($error)) {
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
}

// Get current data
$transactions_conn = new mysqli(TRANSACTIONS_DB_SERVER, TRANSACTIONS_DB_USERNAME, TRANSACTIONS_DB_PASSWORD, TRANSACTIONS_DB_NAME);
if ($transactions_conn->connect_error) {
    die("Transactions DB connection failed: " . $transactions_conn->connect_error);
}

// Connect to orders database
$orders_conn = new mysqli(ORDERS_DB_SERVER, ORDERS_DB_USERNAME, ORDERS_DB_PASSWORD, ORDERS_DB_NAME);
if ($orders_conn->connect_error) {
    die("Orders DB connection failed: " . $orders_conn->connect_error);
}

// Get current balance and totals from transactions DB
$sql = "SELECT balance, earned, withdrawn, pending FROM $partner_id ORDER BY id DESC LIMIT 1";
$result = $transactions_conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $balance = $row['balance'] ?? 0;
    $earned = $row['earned'] ?? 0;
    $withdrawn = $row['withdrawn'] ?? 0;
    $pending = $row['pending'] ?? 0;
}

// Get earnings data from orders DB
// Total earned from completed orders
$sql = "SELECT SUM(total_amount) as total_earned FROM $partner_id WHERE status = 'completed'";
$result = $orders_conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $earned = $row['total_earned'] ?? 0;
}

// Today's earnings from completed orders
$sql = "SELECT SUM(total_amount) as amount FROM $partner_id 
        WHERE status = 'completed' AND DATE(completed_at) = CURDATE()";
$result = $orders_conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $todayEarnings = $row['amount'] ?? 0;
}

// This week's earnings from completed orders
$sql = "SELECT SUM(total_amount) as amount FROM $partner_id 
        WHERE status = 'completed' AND YEARWEEK(completed_at, 1) = YEARWEEK(CURDATE(), 1)";
$result = $orders_conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $weekEarnings = $row['amount'] ?? 0;
}

// This month's earnings from completed orders
$sql = "SELECT SUM(total_amount) as amount FROM $partner_id 
        WHERE status = 'completed' AND MONTH(completed_at) = MONTH(CURDATE()) 
        AND YEAR(completed_at) = YEAR(CURDATE())";
$result = $orders_conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $monthEarnings = $row['amount'] ?? 0;
}

// Weekly earnings data for chart (last 7 days)
$sql = "SELECT DAYOFWEEK(completed_at) as day, SUM(total_amount) as amount 
        FROM $partner_id 
        WHERE status = 'completed' 
        AND completed_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DAYOFWEEK(completed_at)";
$result = $orders_conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $index = $row['day'] - 2; // Makes Monday=0, Sunday=6
        if ($index < 0) $index = 6;
        $weeklyData[$index] = $row['amount'];
    }
}

// Get recent transactions from transactions DB
$sql = "SELECT txn_type, txn_amount, txn_note, txn_status, txn_time, withdraw_status, balance 
        FROM $partner_id 
        ORDER BY txn_time DESC LIMIT 5";
$result = $transactions_conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
}

// Get withdrawal requests from transactions DB
$sql = "SELECT txn_amount as withdraw_amount, withdraw_status, txn_time as withdraw_time, bank_name, bank_acc, bank_ifsc 
        FROM $partner_id 
        WHERE withdraw_status IS NOT NULL
        ORDER BY txn_time DESC LIMIT 3";
$result = $transactions_conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $withdrawals[] = $row;
    }
}

$transactions_conn->close();
$orders_conn->close();

// Generate new form token if not exists
if (!isset($_SESSION['form_token'])) {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Wallet System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #5e3a9e;
            --secondary-color: #8a63d2;
            --success-color: #4CAF50;
            --warning-color: #FFA500;
            --danger-color: #F44336;
            --info-color: #2196F3;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .navbar {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar-title {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .profile-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
            padding-bottom: 80px;
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            padding: 20px;
        }
        
        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .balance-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .balance-amount {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-item {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .stat-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .transaction-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .transaction-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .transaction-amount.credit { color: var(--success-color); }
        .transaction-amount.debit { color: var(--danger-color); }
        
        .status-pending { color: var(--warning-color); }
        .status-completed { color: var(--success-color); }
        .status-failed { color: var(--danger-color); }
        .status-requested { color: var(--info-color); }
        .status-approved { color: var(--success-color); }
        .status-rejected { color: var(--danger-color); }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #4a2d7d;
            border-color: #4a2d7d;
        }
        
        .chart-container {
            height: 300px;
            margin-bottom: 20px;
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #666;
            text-decoration: none;
            font-size: 0.8rem;
        }
        
        .nav-item.active {
            color: var(--primary-color);
        }
        
        .nav-icon {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .form-label {
            font-weight: 600;
        }
        
        .alert {
            margin-bottom: 20px;
        }
        
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .container {
                padding-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-title">Partner Wallet</div>
        <div>
            <img src="https://via.placeholder.com/40" alt="Profile" class="profile-photo">
        </div>
    </div>

   <div class="container">
        <!-- Display messages -->
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Balance Card -->
        <div class="balance-card">
            <div>Current Balance</div>
            <div class="balance-amount">₹<?php echo number_format($balance, 2); ?></div>
            <div class="d-flex justify-content-between">
                <button class="btn btn-light btn-sm" onclick="openCreditModal()">
                    <i class="fas fa-plus-circle"></i> Add Money
                </button>
                <button class="btn btn-light btn-sm" onclick="openWithdrawModal()">
                    <i class="fas fa-university"></i> Withdraw
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-label">Total Earned</div>
                <div class="stat-value">₹<?php echo number_format($earned, 2); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Total Withdrawn</div>
                <div class="stat-value">₹<?php echo number_format($withdrawn, 2); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Pending Withdrawal</div>
                <div class="stat-value">₹<?php echo number_format($pending, 2); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">This Month</div>
                <div class="stat-value">₹<?php echo number_format($monthEarnings, 2); ?></div>
            </div>
        </div>

        <!-- Weekly Earnings Chart -->
        <div class="section-title">Weekly Earnings</div>
        <div class="card">
            <div class="chart-container">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="section-title">Recent Transactions</div>
        <div class="card">
            <?php if (empty($transactions)): ?>
                <div class="text-center py-3 text-muted">No transactions found</div>
            <?php else: ?>
                <?php foreach ($transactions as $txn): ?>
                    <div class="transaction-card">
                        <div class="transaction-header">
                            <div>
                                <strong><?php echo ucfirst($txn['txn_type']); ?></strong>
                                <?php if (isset($txn['withdraw_status'])): ?>
                                    <span class="status-<?php echo $txn['withdraw_status']; ?>">
                                        (<?php echo ucfirst($txn['withdraw_status']); ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="status-<?php echo $txn['txn_status']; ?>">
                                        (<?php echo ucfirst($txn['txn_status']); ?>)
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="transaction-amount <?php echo $txn['txn_type']; ?>">
                                ₹<?php echo number_format($txn['txn_amount'], 2); ?>
                            </div>
                        </div>
                        <div><?php echo $txn['txn_note'] ?? 'No description'; ?></div>
                        <div class="text-muted small mt-1">
                            <?php echo date('d M Y h:i A', strtotime($txn['txn_time'])); ?>
                        </div>
                        <div class="small">Balance: ₹<?php echo number_format($txn['balance'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Withdrawal Requests -->
        <?php if (!empty($withdrawals)): ?>
            <div class="section-title">Recent Withdrawals</div>
            <div class="card">
                <?php foreach ($withdrawals as $withdrawal): ?>
                    <div class="transaction-card">
                        <div class="transaction-header">
                            <div>
                                <strong>Withdrawal</strong>
                                <span class="status-<?php echo $withdrawal['withdraw_status']; ?>">
                                    (<?php echo ucfirst($withdrawal['withdraw_status']); ?>)
                                </span>
                            </div>
                            <div class="transaction-amount debit">
                                ₹<?php echo number_format($withdrawal['withdraw_amount'], 2); ?>
                            </div>
                        </div>
                        <div class="small">
                            <div><strong>Bank:</strong> <?php echo $withdrawal['bank_name']; ?></div>
                            <div><strong>Account:</strong> ****<?php echo substr($withdrawal['bank_acc'], -4); ?></div>
                        </div>
                        <div class="text-muted small mt-1">
                            <?php echo date('d M Y h:i A', strtotime($withdrawal['withdraw_time'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Credit Modal -->
    <div id="creditModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCreditModal()">&times;</span>
            <h4>Add Money to Wallet</h4>
            <form method="POST" id="creditForm">
                <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                <div class="mb-3">
                    <label for="credit_amount" class="form-label">Amount (₹)</label>
                    <input type="number" class="form-control" id="credit_amount" name="credit_amount" min="1" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label for="credit_note" class="form-label">Description</label>
                    <input type="text" class="form-control" id="credit_note" name="credit_note" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Money</button>
            </form>
        </div>
    </div>

    <!-- Withdraw Modal -->
    <div id="withdrawModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeWithdrawModal()">&times;</span>
            <h4>Withdraw Funds</h4>
            <form method="POST" id="withdrawForm">
                <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                <div class="mb-3">
                    <label for="withdraw_amount" class="form-label">Amount (₹)</label>
                    <input type="number" class="form-control" id="withdraw_amount" name="withdraw_amount" 
                           min="100" max="<?php echo $balance; ?>" step="0.01" required>
                    <div class="form-text">Available: ₹<?php echo number_format($balance, 2); ?></div>
                </div>
                <div class="mb-3">
                    <label for="bank_name" class="form-label">Bank Name</label>
                    <input type="text" class="form-control" id="bank_name" name="bank_name" required>
                </div>
                <div class="mb-3">
                    <label for="bank_acc" class="form-label">Account Number</label>
                    <input type="text" class="form-control" id="bank_acc" name="bank_acc" required>
                </div>
                <div class="mb-3">
                    <label for="bank_ifsc" class="form-label">IFSC Code</label>
                    <input type="text" class="form-control" id="bank_ifsc" name="bank_ifsc" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Request Withdrawal</button>
            </form>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="#" class="nav-item">
            <div class="nav-icon"><i class="fas fa-home"></i></div>
            <div>Home</div>
        </a>
        <a href="#" class="nav-item">
            <div class="nav-icon"><i class="fas fa-shopping-bag"></i></div>
            <div>Orders</div>
        </a>
        <a href="#" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div>Wallet</div>
        </a>
        <a href="#" class="nav-item">
            <div class="nav-icon"><i class="fas fa-user"></i></div>
            <div>Profile</div>
        </a>
    </div>

    <script>
        // Earnings Chart
        const ctx = document.getElementById('earningsChart').getContext('2d');
        const earningsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Earnings (₹)',
                    data: <?php echo json_encode($weeklyData); ?>,
                    backgroundColor: '#8a63d2',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Modal Functions
        function openCreditModal() {
            document.getElementById('creditModal').style.display = 'block';
        }
        
        function closeCreditModal() {
            document.getElementById('creditModal').style.display = 'none';
        }
        
        function openWithdrawModal() {
            document.getElementById('withdrawModal').style.display = 'block';
        }
        
        function closeWithdrawModal() {
            document.getElementById('withdrawModal').style.display = 'none';
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('creditModal')) {
                closeCreditModal();
            }
            if (event.target == document.getElementById('withdrawModal')) {
                closeWithdrawModal();
            }
        }
        
        // Form validation
        document.getElementById('withdrawForm').addEventListener('submit', function(e) {
            const amount = parseFloat(document.getElementById('withdraw_amount').value);
            const balance = parseFloat(<?php echo $balance; ?>);
            
            if (amount > balance) {
                alert('Withdrawal amount cannot exceed your current balance.');
                e.preventDefault();
                return;
            }
            
            if (amount < 100) {
                alert('Minimum withdrawal amount is ₹100.');
                e.preventDefault();
                return;
            }
        });
        
        document.getElementById('creditForm').addEventListener('submit', function(e) {
            const amount = parseFloat(document.getElementById('credit_amount').value);
            
            if (amount <= 0) {
                alert('Credit amount must be greater than 0.');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>