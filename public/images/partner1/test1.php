<?php
// Start the session
session_start();
// if (!isset($_SESSION['userid'])) {
    // header("Location: login.php");
    // exit();
// }

$partner_id = 'vansh1';
// Database connection
$servername = "localhost";
$username = "u362391755_orders_db";
$password = "Partner@@@123";
$dbname = "u362391755_orders_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX status check request
if (isset($_GET['check_status'])) {
    header('Content-Type: application/json');
    
    $order_id = $_GET['order_id'] ?? '';
    $sql = "SELECT order_status FROM orders_main WHERE order_id = '$order_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['order_status' => $row['order_status']]);
    } else {
        echo json_encode(['error' => 'Order not found']);
    }
    
    $conn->close();
    exit();
}

if (isset($_GET['fetch_pending_orders'])) {
    header('Content-Type: application/json');
    
    $sql = "SELECT order_id FROM `$partner_id` WHERE status != 'pending'";
    $result = $conn->query($sql);

    $non_pending_orders = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $non_pending_orders[] = $row['order_id'];
        }
    }

    echo json_encode(['non_pending_orders' => $non_pending_orders]);
    $conn->close();
    exit();
}

// Handle order actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['order_id'])) {
        $order_id = $_POST['order_id'];
        $action = $_POST['action'];
        
        // First check if the order is still pending
        $check_sql = "SELECT order_status FROM orders_main WHERE order_id = '$order_id'";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows > 0) {
            $row = $check_result->fetch_assoc();
            $current_status = $row['order_status'];
            
            if ($current_status !== 'pending') {
                // Order is no longer pending, show missed alert
                $_SESSION['missed_order'] = $order_id;
                
                // Update partner's table with missed status
                $update_sql = "UPDATE `$partner_id` SET status = 'missed' WHERE order_id = '$order_id'";
                if (!$conn->query($update_sql)) {
                    error_log("Failed to update missed order status: " . $conn->error);
                }
                
                header("Location: ".$_SERVER['PHP_SELF']);
                exit();
            }
            
            // Proceed with the action if order is still pending
            if ($action === 'accept') {
                   
                 $sql1 = "UPDATE orders_main SET order_status = 'accepted', partner_id='$partner_id' WHERE order_id = '$order_id'";
                $query1_result = $conn->query($sql1);

                  
                 $sql2 = "UPDATE `$partner_id` SET status = 'accepted' WHERE order_id = '$order_id'";
                 $query2_result = $conn->query($sql2);

                if ($query1_result && $query2_result) {
       
                 $_SESSION['order_action'] = ['type' => 'accepted', 'order_id' => $order_id];
                // header("Location: order_details.php?order_id=" . $order_id); // You can pass the order ID in the URL
                    // exit(); 
                }
            } elseif ($action === 'reject') {
                // $sql = "UPDATE orders_main SET order_status = 'cancelled', partner_id='$partner_id' WHERE order_id = '$order_id'";
                // $conn->query($sql);
                $sql2 = "UPDATE `$partner_id` SET status = 'cancelled' WHERE order_id = '$order_id'";
                $conn->query($sql2);
                $_SESSION['order_action'] = ['type' => 'rejected', 'order_id' => $order_id];
            }
        }
        
        // Refresh the page to show updated orders
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
}

// Fetch pending orders from database
$sql = "SELECT * FROM `$partner_id` WHERE status = 'pending' ORDER BY created_at DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Partner - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .order-status {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-accepted {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-in_progress {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-completed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-missed {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        
    /* Add these styles to your existing CSS */
    
    .orders-table {
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
        /*box-shadow: 0 1px 3px rgba(0,0,0,0.1);*/
        margin-bottom: 20px;
    }
    
    .orders-header {
        display: flex;
        background-color: #6c5ce7;
        color: white;
        padding: 12px 15px;
        font-weight: 600;
    }
    
    .order-row {
        display: flex;
        align-items: center;
        padding: 15px;
        background-color: white;
        border-bottom: 1px solid #eee;
        transition: all 0.2s ease;
    }
    
    .order-row:hover {
        background-color: #f9f9f9;
    }
    
    .order-col {
        padding: 0 10px;
        flex: 1;
    }
    
    .order-col.order-id {
        flex: 0.5;
        font-weight: 600;
        color: #6c5ce7;
    }
    
    .order-col.customer {
        flex: 1.2;
        display: flex;
        align-items: center;
    }
    
    .order-col.amount {
        flex: 0.7;
        font-weight: 600;
    }
    
    .order-col.time-slot {
        flex: 0.8;
    }
    
    .order-col.address {
        flex: 1.5;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .order-col.status {
        flex: 0.7;
    }
    
    .order-col.actions {
        flex: 0.8;
        display: flex;
        gap: 8px;
    }
    
    .customer-avatar {
        width: 32px;
        height: 32px;
        background-color: #6c5ce7;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .no-orders {
        text-align: center;
        padding: 30px;
    }
    
    .no-orders-icon {
        font-size: 2.5rem;
        color: #ccc;
        margin-bottom: 15px;
    }
    
    .no-orders-text {
        color: #666;
        font-size: 1.1rem;
    }
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    
    @media (max-width: 768px) {
        .orders-header {
            display: none;
        }
        
        .order-row {
            flex-wrap: wrap;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }
        
        .order-col {
            flex: 0 0 50%;
            margin-bottom: 10px;
        }
        
        .order-col.actions {
            flex: 0 0 100%;
            justify-content: flex-end;
            margin-top: 10px;
        }
    }
    
     /* Add these new styles for the orders section */
        .orders-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
            margin-top: 16px;
        }
        
         .stats-grid {
            display: grid;
            /*grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));*/
            gap: 10px;
            margin-top: 16px;
        }
        
        .order-card-new {
            background-color: white;
            border-radius: 12px;
            padding: 16px;
            /*box-shadow: 0 2px 8px rgba(138, 99, 210, 0.1);*/
            transition: all 0.3s ease;
            /*border-left: 4px solid #8a63d2;*/
        }
        
        .order-card-new:hover {
            transform: translateY(-2px);
            /*box-shadow: 0 4px 12px rgba(138, 99, 210, 0.15);*/
        }
        
        .order-header-new {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f1eaff;
        }
        
        .order-id-new {
            font-weight: 600;
            color: #5e3a9e;
            font-size: 1rem;
        }
        
        .order-status-new {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .order-customer-new {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .customer-avatar-new {
            width: 36px;
            height: 36px;
            background-color: #e0d0ff;
            border-radius: 50%;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5e3a9e;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .customer-info-new {
            flex: 1;
        }
        
        .customer-name-new {
            font-weight: 600;
            color: #4a2c82;
            margin-bottom: 2px;
        }
        
        .order-details-new {
            background-color: #faf5ff;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        
        .detail-label {
            color: #7d7d7d;
            font-size: 0.85rem;
        }
        
        .detail-value {
            font-weight: 500;
            color: #4a2c82;
        }
        
        .order-actions-new {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        
        .btn-new {
            flex: 1;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-outline-new {
            background-color: white;
            color: #8a63d2;
            border: 1px solid #8a63d2;
            margin-left: 100%;
        }
        
        .btn-outline-new:hover {
            background-color: #f1eaff;
        }
        
        .btn-primary-new {
            background-color: #8a63d2;
            color: white;
            border: 1px solid #8a63d2;
            margin-left: 50%;
        }
        
        .btn-primary-new:hover {
            background-color: #7a53c2;
        }
        
        /* Keep all your existing status colors */
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-accepted {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-in_progress {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-completed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-missed {
            background-color: #e2e3e5;
            color: #383d41;
        }

    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Delivery Partner</div>
        <a href="profile.html"><div class="nav-item half-rounded" data-page="profile">
            <img src="https://via.placeholder.com/40" alt="Profile Photo" class="profile-photo">
        </div></a>
    </div>

    <div class="container">
        <div class="card" style="background: linear-gradient(135deg, #8a63d2, #b88aff); color: white;">
            <div style="font-size: 1.1rem; margin-bottom: 6px;">Total Earnings</div>
            <div style="font-size: 0.9rem; opacity: 0.9; margin-bottom: 12px;">Make easy payments & unlock offers</div>
            <div style="font-size: 1.8rem; font-weight: 700;">₹1,250</div>
        </div>

        <div class="stats-grid">
            <div class="card">
                <div class="card-title">Account Status</div>
                <div class="card-value">Verified</div>
            </div>
            <div class="card">
                <div class="card-title">Recent Orders</div>
                <div class="card-value"><?php echo $result->num_rows; ?></div>
            </div>
            <div class="card">
                <div class="card-title">Avg. Time</div>
                <div class="card-value">24 min</div>
            </div>
            <div class="card">
                <div class="card-title">Completion</div>
                <div class="card-value">92%</div>
            </div>
        </div>

        <div class="section-title">New Orders</div>
        
        <div class="orders-container">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $names = explode(' ', $row['customer_name']);
                    $initials = '';
                    foreach ($names as $name) {
                        $initials .= strtoupper(substr($name, 0, 1));
                    }
                    $initials = substr($initials, 0, 2);
                    
                    $order_time = strtotime($row['created_at']);
                    $current_time = time();
                    $time_diff = $current_time - $order_time;
                    
                    if ($time_diff < 60) {
                        $time_ago = 'Just now';
                    } elseif ($time_diff < 3600) {
                        $mins = floor($time_diff / 60);
                        $time_ago = $mins . ' min ago';
                    } elseif ($time_diff < 86400) {
                        $hours = floor($time_diff / 3600);
                        $time_ago = $hours . ' hour' . ($hours == 1 ? '' : 's') . ' ago';
                    } else {
                        $days = floor($time_diff / 86400);
                        $time_ago = $days . ' day' . ($days == 1 ? '' : 's') . ' ago';
                    }
            ?>
            <div class="order-card-new" id="order-<?php echo $row['order_id']; ?>">
                <div class="order-header-new">
                    <div class="order-id-new">#<?php echo $row['order_id']; ?></div>
                    <div class="order-status-new status-<?php echo $row['status']; ?>" id="status-<?php echo $row['order_id']; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                    </div>
                </div>
                
                <div class="order-customer-new">
                    <div class="customer-avatar-new"><?php echo $initials; ?></div>
                    <div class="customer-info-new">
                        <div class="customer-name-new"><?php echo $row['customer_name']; ?></div>
                        <div class="order-time">
                            <i class="far fa-clock"></i> <?php echo $time_ago; ?>
                        </div>
                    </div>
                </div>
                
                <div class="order-details-new">
                    <div class="detail-row">
                        <span class="detail-label">Service:</span>
                        <span class="detail-value"><?php echo $row['order_details']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Amount:</span>
                        <span class="detail-value">₹<?php echo $row['total_amount']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value"><?php echo $row['address']; ?></span>
                    </div>
                </div>
                
                <div class="order-actions-new">
                    <form method="POST" style="display: inline; flex: 1;">
                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="btn-new btn-outline-new">Reject</button>
                    </form>
                    <form method="POST" style="display: inline; flex: 1;">
                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                        <input type="hidden" name="action" value="accept">
                        <button type="submit" class="btn-new btn-primary-new">Accept</button>
                    </form>
                </div>
            </div>
            <?php
                }
            } else {
                echo '<div class="card" style="text-align: center; padding: 20px; grid-column: 1/-1;">No new orders available</div>';
            }
            $conn->close();
            ?>
        </div>
       
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="order_history.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div class="nav-label">Orders</div>
        </a>
        <a href="earnings.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div class="nav-label">Earnings</div>
        </a>
        <a href="shop.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-store"></i></div>
            <div class="nav-label">Shop</div>
        </a>
    </div>

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Function to update order status in real-time
        function updateOrderStatus(orderId) {
            fetch(`dashboard.php?check_status=1&order_id=${orderId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.order_status) {
                        const statusElement = document.getElementById(`status-${orderId}`);
                        if (statusElement) {
                            const formattedStatus = data.order_status.replace('_', ' ');
                            statusElement.textContent = formattedStatus.charAt(0).toUpperCase() + 
                                                      formattedStatus.slice(1);
                            
                            // Remove all status classes
                            statusElement.className = 'order-status';
                            // Add the appropriate status class
                            statusElement.classList.add(`status-${data.order_status}`);
                            
                            if (data.order_status !== 'pending') {
                                const orderCard = document.getElementById(`order-${orderId}`);
                                if (orderCard) {
                                    orderCard.style.opacity = '0.5';
                                    setTimeout(() => {
                                        orderCard.remove();
                                        const recentOrdersElement = document.querySelector('.stats-grid .card:nth-child(2) .card-value');
                                        if (recentOrdersElement) {
                                            const currentCount = parseInt(recentOrdersElement.textContent);
                                            if (!isNaN(currentCount)) {
                                                recentOrdersElement.textContent = currentCount - 1;
                                            }
                                        }
                                    }, 1000);
                                }
                            }
                        }
                    }
                })
                .catch(error => console.error('Error checking order status:', error));
        }

        // Check status for all pending orders every second
        function checkAllOrderStatuses() {
            document.querySelectorAll('.order-card').forEach(card => {
                const orderId = card.id.replace('order-', '');
                updateOrderStatus(orderId);
            });
        }

        // Initial check when page loads
        document.addEventListener('DOMContentLoaded', () => {
            checkAllOrderStatuses();
            
            // Set up interval for continuous checking
            setInterval(checkAllOrderStatuses, 1000);
            
            // Show missed order alert if needed
            <?php if (isset($_SESSION['missed_order'])): ?>
                Swal.fire({
                    title: 'Order Missed!',
                    text: 'Order #<?php echo $_SESSION['missed_order']; ?> has already been accepted by another partner.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                <?php unset($_SESSION['missed_order']); ?>
            <?php endif; ?>

            // Show order action alert if needed
            <?php if (isset($_SESSION['order_action'])): ?>
                <?php if ($_SESSION['order_action']['type'] === 'accepted'): ?>
                    Swal.fire({
                        title: 'Order Accepted!',
                        text: 'You have successfully accepted Order #<?php echo $_SESSION['order_action']['order_id']; ?>.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                // Redirect to order details page after the alert is closed
                window.location.href = 'order_details.php?order_id=<?php echo $_SESSION['order_action']['order_id']; ?>';
            });
                    
                <?php elseif ($_SESSION['order_action']['type'] === 'rejected'): ?>
                    Swal.fire({
                        title: 'Order Rejected!',
                        text: 'You have successfully rejected Order #<?php echo $_SESSION['order_action']['order_id']; ?>.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                <?php endif; ?>
                <?php unset($_SESSION['order_action']); ?>
            <?php endif; ?>
        });

        // Function to fetch non-pending orders and remove them from the DOM
        function fetchAndRemoveAcceptedOrders() {
            fetch('dashboard.php?fetch_pending_orders=1')
                .then(response => response.json())
                .then(data => {
                    if (data.non_pending_orders && data.non_pending_orders.length > 0) {
                        data.non_pending_orders.forEach(orderId => {
                            const orderCard = document.getElementById(`order-${orderId}`);
                            if (orderCard) {
                                orderCard.remove();
                                // Update recent orders count
                                const recentOrdersElement = document.querySelector('.stats-grid .card:nth-child(2) .card-value');
                                if (recentOrdersElement) {
                                    const currentCount = parseInt(recentOrdersElement.textContent);
                                    if (!isNaN(currentCount)) {
                                        recentOrdersElement.textContent = currentCount - 1;
                                    }
                                }
                            }
                        });
                    }
                })
                .catch(error => console.error('Error fetching non-pending orders:', error));
        }

        // Periodically check for accepted/rejected/missed orders
        setInterval(fetchAndRemoveAcceptedOrders, 1000);
    </script>
</body>
</html>