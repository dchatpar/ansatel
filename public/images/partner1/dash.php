<?php
session_start();
require_once 'db.php'; // Include your database connection file

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$partner_id = $_SESSION['userid'];
$partner_table = "partner_$partner_id"; // Dynamic table name for partner's orders

// Initialize variables
$total_earnings = 0;
$stats = [
    'account_status' => 'Verified',
    'total_orders' => 0,
    'avg_time' => 0,
    'completion_rate' => 0,
    'balance' => 0
];
$orders = [];
$profile_pic = 'https://via.placeholder.com/40';

try {
    // 1. Get partner profile information
    $stmt = $conn->prepare("SELECT profile_pic, status FROM partner_details WHERE partnerid = ?");
    $stmt->bind_param("s", $partner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $partner_data = $result->fetch_assoc();
        $profile_pic = $partner_data['profile_pic'] ?: $profile_pic;
        // $stats['account_status'] = $partner_data['account_status'] ?: 'Verified';
    }
    $stmt->close();

    // 2. Check if orders table exists for this partner
    $table_check = $conn_orders->query("SHOW TABLES LIKE '$partner_table'");
    if ($table_check->num_rows > 0) {
        // Get order statistics
        $stats_query = $conn_orders->query("
            SELECT 
                COUNT(*) as total_orders,
                AVG(TIMESTAMPDIFF(MINUTE, created_at, completed_at)) as avg_time,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) / COUNT(*) * 100 as completion_rate,
                SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END) as total_earnings
            FROM $partner_table
        ");
        
        if ($stats_result = $stats_query->fetch_assoc()) {
            $stats['total_orders'] = $stats_result['total_orders'] ?? 0;
            $stats['avg_time'] = round($stats_result['avg_time'] ?? 0);
            $stats['completion_rate'] = round($stats_result['completion_rate'] ?? 0);
            $total_earnings = $stats_result['total_earnings'] ?? 0;
        }

        // Get recent orders (both pending and recent completed)
        $orders_query = $conn_orders->query("
            SELECT * FROM $partner_table 
            WHERE status = 'pending' OR 
                  (status = 'completed' AND completed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY))
            ORDER BY 
                CASE WHEN status = 'pending' THEN 0 ELSE 1 END,
                created_at DESC
            LIMIT 10
        ");
        
       
        
        while ($order = $orders_query->fetch_assoc()) {
            $orders[] = $order;
        }
        
         if (!$orders_query) {
    die("Query Failed: " . $conn_orders->error);
}
    }

    // 3. Get partner's current balance from transactions database
    // $balance_query = $conn_transactions->prepare("
    //     SELECT SUM(amount) as balance 
    //     FROM partner_transactions 
    //     WHERE partner_id = ?
    // ");
    // $balance_query->bind_param("s", $partner_id);
    // $balance_query->execute();
    // $balance_result = $balance_query->get_result();
    
    // if ($balance_result->num_rows > 0) {
    //     $balance_data = $balance_result->fetch_assoc();
    //     $stats['balance'] = $balance_data['balance'] ?? 0;
    // }
    // $balance_query->close();

}
catch(Exception $e) {
     $error = "System Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Partner Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6a0dad;
            --secondary-color: #f8f9fa;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding-bottom: 80px;
        }
        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .summary-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .summary-card:hover {
            transform: translateY(-5px);
        }
        .earnings-card {
            background: linear-gradient(135deg, #8a63d2, #b88aff);
            color: white;
        }
        .order-card {
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s;
        }
        .order-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-in_progress {
            background-color: #cce5ff;
            color: #004085;
        }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .nav-icon {
            font-size: 1.2rem;
        }
        .nav-item.active {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Delivery Partner</span>
            <a href="profile.php" class="ms-auto">
                <img src="<?= htmlspecialchars($profile_pic) ?>" class="profile-img" alt="Profile">
            </a>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Earnings Card -->
        <div class="card earnings-card mb-4 summary-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-1">Total Earnings</h6>
                        <p class="small mb-2">Available balance: ₹<?= number_format($stats['balance'], 2) ?></p>
                        <h3 class="card-title mb-0">₹<?= number_format($total_earnings, 2) ?></h3>
                    </div>
                    <i class="fas fa-wallet fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-3">
                <div class="card summary-card h-100">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Account</h6>
                        <h5 class="card-title"><?= htmlspecialchars($stats['account_status']) ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card summary-card h-100">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Orders</h6>
                        <h5 class="card-title"><?= $stats['total_orders'] ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card summary-card h-100">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Avg. Time</h6>
                        <h5 class="card-title"><?= $stats['avg_time'] ?> min</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card summary-card h-100">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Completion</h6>
                        <h5 class="card-title"><?= $stats['completion_rate'] ?>%</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Section -->
        <h5 class="mb-3 fw-bold">Recent Orders</h5>
        
        <?php if (empty($orders)): ?>
            <div class="card">
                <div class="card-body text-center py-4">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5>No orders found</h5>
                    <p class="text-muted">You don't have any recent orders</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="card order-card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">#<?= htmlspecialchars($order['order_id']) ?></span>
                            <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                                <?= ucfirst(str_replace('_', ' ', $order['status'])) ?>
                            </span>
                        </div>
                        
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 36px; height: 36px;">
                                <?= strtoupper(substr($order['customer_name'], 0, 1)) ?>
                            </div>
                            <div class="ms-2">
                                <div class="fw-bold"><?= htmlspecialchars($order['customer_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($order['customer_contact']) ?></small>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                            <small><?= htmlspecialchars($order['address']) ?></small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-shopping-bag text-muted me-2"></i>
                                <small><?= htmlspecialchars($order['order_details']) ?></small>
                            </div>
                            <span class="fw-bold">₹<?= number_format($order['total_amount'], 2) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-3">
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                <?php
                                $created = new DateTime($order['created_at']);
                                $now = new DateTime();
                                $diff = $now->diff($created);
                                
                                if ($diff->d > 0) echo $diff->d . ' days ago';
                                elseif ($diff->h > 0) echo $diff->h . ' hours ago';
                                else echo ($diff->i == 0 ? 'just now' : $diff->i . ' min ago');
                                ?>
                            </small>
                            
                            <?php if ($order['status'] == 'pending'): ?>
                                <div>
                                    <button class="btn btn-sm btn-outline-danger me-2" 
                                            onclick="updateOrder('<?= $order['order_id'] ?>', 'rejected')">
                                        Reject
                                    </button>
                                    <button class="btn btn-sm btn-primary" 
                                            onclick="updateOrder('<?= $order['order_id'] ?>', 'accepted')">
                                        Accept
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav py-2">
        <div class="container">
            <div class="d-flex justify-content-around">
                <a href="dashboard.php" class="text-center nav-item active">
                    <div class="nav-icon"><i class="fas fa-home"></i></div>
                    <small>Home</small>
                </a>
                <a href="orders.php" class="text-center nav-item">
                    <div class="nav-icon"><i class="fas fa-clipboard-list"></i></div>
                    <small>Orders</small>
                </a>
                <a href="earnings.php" class="text-center nav-item">
                    <div class="nav-icon"><i class="fas fa-rupee-sign"></i></div>
                    <small>Earnings</small>
                </a>
                <a href="profile.php" class="text-center nav-item">
                    <div class="nav-icon"><i class="fas fa-user"></i></div>
                    <small>Profile</small>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateOrder(orderId, action) {
            fetch('update_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `order_id=${encodeURIComponent(orderId)}&action=${action}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Order ${action} successfully!`);
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to update order'));
                }
            })
            .catch(error => {
                alert('Error: ' + error.message);
            });
        }
    </script>
</body>
</html>