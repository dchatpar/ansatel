<?php
session_start();
$partner_id = 'vansh1';
$order_id = $_GET['order_id'] ?? '';

$latitude = 23.0225;  // Example: replace with your database value
$longitude = 72.5714;

// Database connection
$conn = new mysqli("localhost", "u362391755_orders_db", "Partner@@@123", "u362391755_orders_db");

// Fetch order details
$order = [];
if ($order_id) {
    $result = $conn->query("SELECT * FROM `$partner_id` WHERE order_id = '$order_id'");
    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();
        $services = json_decode($order['order_details'], true) ?: [['service_name' => $order['order_details']]];
    } else {
        header("Location: orders.php");
        exit();
    }
} else {
    header("Location: orders.php");
    exit();
}
$conn->close();

// Generate initials
$initials = substr(array_reduce(explode(' ', $order['customer_name'] ?? ''), 
              function($carry, $item) { return $carry . strtoupper(substr($item,0,1)); }, ''), 0, 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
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
            color: white;
            /*background: var(--card-bg);*/
            /*box-shadow: 0 2px 5px rgba(0,0,0,0.1);*/
            background-color: #8a63d2;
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
        }
        
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
        }
        
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            /*box-shadow: 0 2px 10px rgba(0,0,0,0.05);*/
            margin-bottom: 15px;
            overflow: hidden;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .order-id {
            color: var(--primary);
            font-weight: 600;
        }
        
        .order-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-accepted { background: #d4edda; color: #155724; }
        .status-in_progress { background: #cce5ff; color: #004085; }
        .status-completed { background: #d1ecf1; color: #0c5460; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .section {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .section-title {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .customer-info {
            display: flex;
            align-items: center;
        }
        
        .customer-avatar {
            width: 45px;
            height: 45px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 12px;
        }
        
        .customer-name {
            font-weight: 600;
        }
        
        .customer-phone {
            color: #666;
            font-size: 0.9rem;
        }
        
        .service-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }
        
        .service-duration {
            color: #666;
        }
        
        .time-slot {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
        }
        
        .time-slot i {
            color: var(--primary);
            width: 20px;
            text-align: center;
        }
        
        .price-display {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding: 12px;
            background: #f9f9fb;
            border-radius: 8px;
        }
        
        .price-label {
            font-weight: 600;
        }
        
        .price-amount {
            font-weight: 700;
            color: var(--primary);
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            padding: 15px;
        }
        
        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            background: white;
            /*box-shadow: 0 -2px 5px rgba(0,0,0,0.1);*/
            padding: 10px 0;
        }
        
        .nav-item {
            flex: 1;
            text-align: center;
            color: #666;
            text-decoration: none;
            font-size: 0.8rem;
        }
        
        .nav-item.active {
            color: var(--primary);
        }
        
        .nav-icon {
            font-size: 1.2rem;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Order Details</div>
        <img src="https://via.placeholder.com/40" alt="Profile" class="profile-photo">
    </div>

    <div class="container">
        <div class="card">
            <div class="order-header">
                <div class="order-id">#<?= htmlspecialchars($order['order_id']) ?></div>
                <div class="order-status status-<?= strtolower($order['status']) ?>">
                    <?= ucfirst(str_replace('_', ' ', $order['status'])) ?>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Customer Details</div>
                <div class="customer-info">
                    <div class="customer-avatar"><?= $initials ?></div>
                    <div>
                        <div class="customer-name"><?= htmlspecialchars($order['customer_name']) ?></div>
                       
                    </div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Service Details</div>
                <?php foreach ($services as $service): ?>
                <div class="service-item">
                    <div class="service-name">
                        <?= htmlspecialchars(is_array($service) ? ($service['service_name'] ?? $service['name'] ?? 'Service') : $service) ?>
                    </div>
                    <?php if (is_array($service) && isset($service['duration'])): ?>
                    <div class="service-duration">
                        <i class="far fa-clock"></i> <?= htmlspecialchars($service['duration']) ?> mins
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                
                <div class="price-display">
                    <div class="price-label">Total Amount</div>
                    <div class="price-amount">₹<?= number_format($order['total_amount'], 2) ?></div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Booking Information</div>
                <div class="time-slot">
                    <i class="far fa-calendar-alt"></i>
                    <div><?= date('D, M j, Y', strtotime($order['created_at'])) ?></div>
                </div>
                <div class="time-slot">
                    <i class="far fa-clock"></i>
                    <div><?= date('g:i A', strtotime($order['created_at'])) ?></div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Payment</div>
                <div class="time-slot">
                    <i class="fas fa-money-bill-wave"></i>
                    <div><?= ucfirst($order['payment_mode']) ?> Payment</div>
                </div>
                <div class="time-slot">
                    <i class="fas fa-hourglass-half text-warning" ></i>
                    <div>Status: <?= ucfirst($order['payment_status']) ?></div>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <button class="btn btn-outline" onclick="location.href='https://www.google.com/maps/search/?api=1&query=<?php echo $latitude; ?>,<?php echo $longitude; ?>'">
                <i class="fas fa-map-marker-alt"></i> Location
            </button>
            <button class="btn btn-primary" onclick="location.href='otp-inprogress.php?order_id=<?= $order_id ?>'">
                <i class="fas fa-user-check"></i> Reached
            </button>
            
        </div>
    </div>

    <div class="bottom-nav">
        <a href="dashboard.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div>Dashboard</div>
        </a>
        <a href="orders.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div>Orders</div>
        </a>
        <a href="earnings.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div>Earnings</div>
        </a>
        <a href="profile.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-user"></i></div>
            <div>Profile</div>
        </a>
    </div>
</body>
</html>