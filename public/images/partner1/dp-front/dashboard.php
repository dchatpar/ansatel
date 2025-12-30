<?php
// Start the session
session_start();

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
        echo json_encode(['status' => $row['order_status']]);
    } else {
        echo json_encode(['error' => 'Order not found']);
    }
    
    $conn->close();
    exit();
}

if (isset($_GET['fetch_pending_orders'])) {
    header('Content-Type: application/json');
    
    $sql = "SELECT order_id FROM orders_main WHERE order_status != 'pending'";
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
                header("Location: ".$_SERVER['PHP_SELF']);
                exit();
            }
            
            // Proceed with the action if order is still pending
            if ($action === 'accept') {
                $sql = "UPDATE orders_main SET order_status = 'accepted', partner_id='vanshmeh878' WHERE order_id = '$order_id'";
                $conn->query($sql);
                $_SESSION['order_action'] = ['type' => 'accepted', 'order_id' => $order_id];
            } elseif ($action === 'reject') {
                $sql = "UPDATE orders_main SET order_status = 'cancelled' WHERE order_id = '$order_id'";
                $conn->query($sql);
                $_SESSION['order_action'] = ['type' => 'rejected', 'order_id' => $order_id];
            }
        }
        
        // Refresh the page to show updated orders
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
}

// Fetch pending orders from database
$sql = "SELECT * FROM orders_main WHERE order_status = 'pending' ORDER BY created_at DESC";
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
                    $time_ago = $mins . ' minute' . ($mins == 1 ? '' : 's') . ' ago';
                } elseif ($time_diff < 86400) {
                    $hours = floor($time_diff / 3600);
                    $time_ago = $hours . ' hour' . ($hours == 1 ? '' : 's') . ' ago';
                } else {
                    $days = floor($time_diff / 86400);
                    $time_ago = $days . ' day' . ($days == 1 ? '' : 's') . ' ago';
                }
        ?>
        <div class="card order-card" id="order-<?php echo $row['order_id']; ?>">
            <div class="order-header">
                <div class="order-id">#<?php echo $row['order_id']; ?></div>
                <div class="order-status status-<?php echo $row['order_status']; ?>" id="status-<?php echo $row['order_id']; ?>">
                    <?php echo ucfirst(str_replace('_', ' ', $row['order_status'])); ?>
                </div>
            </div>
            <div class="order-customer">
                <div class="order-customer-avatar"><?php echo $initials; ?></div>
                <div class="order-customer-name"><?php echo $row['customer_name']; ?></div>
            </div>
            <div class="order-item">
                <div class="order-item-icon">🛒</div>
                <div class="order-details"><?php echo $row['order_details']; ?> · ₹<?php echo $row['total_amount']; ?></div>
            </div>
            <div class="order-time">
                <div class="order-time-icon">📍</div>
                <div><?php echo $row['address']; ?></div>
            </div>
            <div class="order-time">
                <div class="order-time-icon">⏱️</div>
                <div><?php echo $time_ago; ?></div>
            </div>
            <div class="order-actions">
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="btn btn-outline">Reject</button>
                </form>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                    <input type="hidden" name="action" value="accept">
                    <button type="submit" class="btn btn-primary">Accept</button>
                </form>
            </div>
        </div>
        <?php
            }
        } else {
            echo '<div class="card" style="text-align: center; padding: 20px;">No new orders available</div>';
        }
        $conn->close();
        ?>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="dashboard.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="orders.php" class="nav-item">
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
                    if (data.status) {
                        const statusElement = document.getElementById(`status-${orderId}`);
                        if (statusElement) {
                            const formattedStatus = data.status.replace('_', ' ');
                            statusElement.textContent = formattedStatus.charAt(0).toUpperCase() + 
                                                      formattedStatus.slice(1);
                            
                            statusElement.className = 'order-status';
                            statusElement.classList.add(`status-${data.status}`);
                            
                            if (data.status !== 'pending') {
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
            setInterval(checkAllOrderStatuses, 500);
            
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
        });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Check for missed order alert
        <?php if (isset($_SESSION['missed_order'])): ?>
            Swal.fire({
                title: 'Order Missed!',
                text: 'Order #<?php echo $_SESSION['missed_order']; ?> has already been accepted by another partner.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            <?php unset($_SESSION['missed_order']); ?>
        <?php endif; ?>

        // Check for order action alert (accepted/rejected)
        <?php if (isset($_SESSION['order_action'])): ?>
            <?php if ($_SESSION['order_action']['type'] === 'accepted'): ?>
                Swal.fire({
                    title: 'Order Accepted!',
                    text: 'You have successfully accepted Order #<?php echo $_SESSION['order_action']['order_id']; ?>.',
                    icon: 'success',
                    confirmButtonText: 'OK'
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
</script>
<script>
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
                        }
                    });
                }
            })
            .catch(error => console.error('Error fetching non-pending orders:', error));
    }

    // Periodically check for accepted/rejected orders
    setInterval(fetchAndRemoveAcceptedOrders, 1000);

    // Initial call to remove already accepted/rejected orders
    document.addEventListener('DOMContentLoaded', fetchAndRemoveAcceptedOrders);
</script>
</body>
</html>