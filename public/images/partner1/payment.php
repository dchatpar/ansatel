<?php
session_start();
// if (!isset($_SESSION['userid'])) {
//     header("Location: login.php");
//     exit();
// }

$partner_id = 'vansh1';
$order_id = $_GET['order_id'] ?? '';

// Database connection
$conn = new mysqli("localhost", "u362391755_orders_db", "Partner@@@123", "u362391755_orders_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch order details from partner's table
$order = [];
if ($order_id) {
    $sql = "SELECT * FROM `$partner_id` WHERE order_id = '$order_id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();
    } else {
        header("Location: orders.php");
        exit();
    }
} else {
    header("Location: orders.php");
    exit();
}

// Handle payment completion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update order status to 'completed' in partner's table
    $update_sql = "UPDATE `$partner_id` 
                  SET status = 'completed', 
                      payment_received = 1,
                      completion_time = NOW()
                  WHERE order_id = '$order_id'";
    
    if ($conn->query($update_sql)) {
        $_SESSION['payment_success'] = true;
        header("Location: order-completed.php?order_id=$order_id");
        exit();
    } else {
        $error = "Failed to update order status: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary: #8a63d2;
            --primary-light: #8a63d2;
            --primary-dark: #5a4ad1;
            --text: #333;
            --light-bg: #f5f5f7;
            --card-bg: #fff;
            --border: #e0e0e0;
            --success: #28a745;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--light-bg);
            margin: 0;
            padding-bottom: 60px;
            color: var(--text);
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: var(--primary);
            color: white;
        }
        
        .navbar-title {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .profile-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
        }
        
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .payment-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .payment-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .payment-instructions {
            color: #666;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .order-summary {
            background: #f9f9fb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-label {
            color: #666;
        }
        
        .summary-value {
            font-weight: 500;
        }
        
        .total-row {
            border-top: 1px solid var(--border);
            padding-top: 10px;
            margin-top: 10px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .payment-options {
            margin-bottom: 20px;
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-option:hover {
            border-color: var(--primary);
            background: #f5f1ff;
        }
        
        .payment-option.selected {
            border-color: var(--primary);
            background: #f5f1ff;
        }
        
        .payment-icon-small {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 1.2rem;
        }
        
        .payment-method {
            flex: 1;
        }
        
        .payment-method-name {
            font-weight: 500;
            margin-bottom: 3px;
        }
        
        .payment-method-desc {
            color: #666;
            font-size: 0.8rem;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            background: var(--primary);
            color: white;
            padding: 10px 0;
        }
        
        .nav-item {
            flex: 1;
            text-align: center;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.8rem;
        }
        
        .nav-item.active {
            color: white;
        }
        
        .nav-icon {
            font-size: 1.2rem;
            margin-bottom: 3px;
        }
        
        .nav-label {
            font-size: 0.7rem;
        }
        
        .error-message {
            color: #dc3545;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8d7da;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Payment Collection</div>
        <img src="https://via.placeholder.com/40" alt="Profile" class="profile-photo">
    </div>

    <div class="container">
        <div class="card">
            <div class="payment-header">
                <div class="payment-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h2 class="payment-title">Collect Payment</h2>
                <p class="payment-instructions">Please collect payment from the customer and confirm below</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="order-summary">
                <div class="summary-row">
                    <span class="summary-label">Order ID:</span>
                    <span class="summary-value">#<?php echo htmlspecialchars($order['order_id']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Customer Name:</span>
                    <span class="summary-value"><?php echo htmlspecialchars($order['customer_name'] ?? 'Customer'); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Service:</span>
                    <span class="summary-value"><?php echo htmlspecialchars($order['order_details'] ?? 'Service'); ?></span>
                </div>
                <div class="summary-row total-row">
                    <span class="summary-label">Total Amount:</span>
                    <span class="summary-value">₹<?php echo htmlspecialchars($order['total_amount'] ?? '0'); ?></span>
                </div>
            </div>
            
            <form method="POST">
                <div class="payment-options">
                    <div class="payment-option selected">
                        <div class="payment-icon-small">
                            <i class="fas fa-money-bill"></i>
                        </div>
                        <div class="payment-method">
                            <div class="payment-method-name">Cash Payment</div>
                            <div class="payment-method-desc">Customer paid in cash</div>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Confirm Payment Received
                </button>
            </form>
        </div>
    </div>

    <div class="bottom-nav">
        <a href="dashboard.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="orders.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div class="nav-label">Orders</div>
        </a>
        <a href="earnings.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div class="nav-label">Earnings</div>
        </a>
        <a href="profile.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-user"></i></div>
            <div class="nav-label">Profile</div>
        </a>
    </div>
</body>
</html>