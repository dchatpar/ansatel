<?php
session_start();
include 'db.php';

// Check if the partner is logged in
if (!isset($_SESSION['phone'])) {
    header("Location: login.php");
    exit();
}

// Fetch partner details using the phone stored in the session
$phone = $_SESSION['phone'];
$stmt = $conn->prepare("SELECT email FROM partner_details WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$partner = $result->fetch_assoc();

if (!$partner) {
    header("Location: login.php");
    exit();
}

// Extract email username (part before @)
$email = $partner['email'];
$emailUsername = explode('@', $email)[0];
$tableName = strtolower(preg_replace("/[^a-zA-Z0-9_]/", "", $emailUsername)); // Sanitize table name

// SQL to create a table dynamically in the transactions database
$createTableSQL = "CREATE TABLE IF NOT EXISTS `$tableName` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    type ENUM('credit', 'debit') NOT NULL,
    status ENUM('success', 'pending', 'failed') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL
)";

if ($conn_transactions->query($createTableSQL) === TRUE) {
    // Table created successfully or already exists
} else {
    die("Error creating table: " . $conn_transactions->error);
}

// Fetch transactions from the dynamically created table
$transactions_stmt = $conn_transactions->prepare("SELECT date, type, status, amount FROM `$tableName` ORDER BY date DESC");
$transactions_stmt->execute();
$transactions_result = $transactions_stmt->get_result();

// Fetch wallet details for the partner
$wallet_stmt = $conn_transactions->prepare("
    SELECT balance, pending_amount, total_earnings, total_withdrawn 
    FROM wallet 
   
");
// $wallet_stmt->bind_param("s", $partner_id);
$wallet_stmt->execute();
$wallet_result = $wallet_stmt->get_result();
$wallet = $wallet_result->fetch_assoc();

// Default values if no wallet data is found
$balance = $wallet['balance'] ?? 0.00;
$pending_amount = $wallet['pending_amount'] ?? 0.00;
$total_earnings = $wallet['total_earnings'] ?? 0.00;
$total_withdrawn = $wallet['total_withdrawn'] ?? 0.00;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowUp - Service Provider Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./CSS/earnings.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <span>GlowUp</span>
            </div>
            <nav>
                <ul>
                <li class="active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                    <li><a href="loans.php"><i class="fas fa-piggy-bank"></i> Loans</a></li>
                    <li><a href="earnings.php"><i class="fas fa-wallet"></i> Earnings</a></li>
                    <li class="active"><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <form id="logout-form" action="" method="POST" style="display: none;">
                        <input type="hidden" name="logout" value="1">
                    </form>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
                        session_start();
                        session_unset();
                        session_destroy();
                        header('Location: login.php'); // Redirect to login page
                        exit();
                    }
                    ?>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header>
                <div class="header-left">
                    <h1>Earnings</h1>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="card">
                    <div class="card-icon bg-blue">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="card-info">
                        <h3>Wallet Balance</h3>
                        <p>₹<?= number_format($balance, 2) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-info">
                        <h3>Pending Amount</h3>
                        <p>₹<?= number_format($pending_amount, 2) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-green">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="card-info">
                        <h3>Total Earnings</h3>
                        <p>₹<?= number_format($total_earnings, 2) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-red">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="card-info">
                        <h3>Total Withdrawn</h3>
                        <p>₹<?= number_format($total_withdrawn, 2) ?></p>
                    </div>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="transactions-section">
                <h2>Transaction History</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($transaction = $transactions_result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($transaction['id'])  ?>
                            </td>
                                <td><?= date('d M Y, h:i A', strtotime($transaction['date'])) ?></td>
                                <td><?= ucfirst($transaction['type']) ?></td>
                                <td><?= ucfirst($transaction['status']) ?></td>
                                <td>₹<?= number_format($transaction['amount'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="./JS/earnings.js"></script>
</body>
</html>