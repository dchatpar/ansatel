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
$stmt = $conn->prepare("SELECT partner_details_id, email FROM partner_details WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$partner = $result->fetch_assoc();

if (!$partner) {
    header("Location: login.php");
    exit();
}

// Extract email and generate partner table name safely
$email = $partner['email'];
$emailUsername = explode('@', $email)[0];
$partner_table = strtolower(preg_replace("/[^a-zA-Z0-9_]/", "", $emailUsername));

// Fetch all pending service requests from the partner's table
$service_requests_query = "SELECT * FROM `$partner_table` WHERE status = 'pending'";
$service_requests_stmt = $conn_orders->prepare($service_requests_query);
$service_requests_stmt->execute();
$service_requests_result = $service_requests_stmt->get_result();

// Fetch all accepted order_ids
$accepted_orders_query = "SELECT order_id FROM accepted_orders";
$accepted_orders_result = $conn_orders->query($accepted_orders_query);

$accepted_order_ids = [];
while ($row = $accepted_orders_result->fetch_assoc()) {
    $accepted_order_ids[] = $row['order_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowUp - Service Provider Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./CSS/desboard.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- SweetAlert CSS and JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .btn-timedout {
            background-color: #ccc;
            color: #666;
            cursor: not-allowed;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
        }
    </style>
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
                    <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <form id="logout-form" action="" method="POST" style="display: none;">
                        <input type="hidden" name="logout" value="1">
                    </form>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
                        session_start();
                        session_unset();
                        session_destroy();
                        header('Location: login.php');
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
                    <h1>Dashboard</h1>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="card">
                    <div class="card-icon bg-blue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="card-info">
                        <h3>Today's Appointments</h3>
                        <p>4</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-green">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="card-info">
                        <h3>Today's Earnings</h3>
                        <p>₹1,800</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-orange">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="card-info">
                        <h3>Your Rating</h3>
                        <p>4.8/5</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-purple">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-info">
                        <h3>Avg. Service Time</h3>
                        <p>45 mins</p>
                    </div>
                </div>
            </div>

            <!-- New Service Requests -->
            <div class="section new-request" id="new-request-section">
                <div class="section-header">
                    <h2>New Service Requests</h2>
                </div>
                <?php if ($service_requests_result->num_rows > 0): ?>
                    <?php while ($request = $service_requests_result->fetch_assoc()): ?>
                        <div class="request-card" data-order-id="<?= $request['order_id'] ?>">
                            <div class="request-info">
                                <h3><?= htmlspecialchars($request['order_items']) ?></h3>
                                <p><i class="fas fa-user"></i> <?= htmlspecialchars($request['customer_name']) ?></p>
                                <p><i class="fas fa-clock"></i> <?= date('d M Y, h:i A', strtotime($request['created_at'])) ?></p>
                                <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($request['distance']) ?> away - <?= htmlspecialchars($request['customer_address']) ?></p>
                                <p><i class="fas fa-rupee-sign"></i> ₹<?= htmlspecialchars($request['total_amount']) ?></p>
                            </div>
                            <div class="request-actions">
                                <?php if (in_array($request['order_id'], $accepted_order_ids)): ?>
                                    <button class="btn-timedout" disabled>Timed Out</button>
                                <?php else: ?>
                                    <button class="btn btn-reject" onclick="rejectOrder('<?= $request['order_id'] ?>')">Reject</button>
                                    <button class="btn btn-accept" onclick="acceptOrder('<?= $request['order_id'] ?>')">Accept</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No new service requests available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

<script src="./JS/desboard.js"></script>
<script>
    function acceptOrder(orderId) {
        fetch('accept_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `order_id=${orderId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message using SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });

                // Update the UI in real-time
                const orderCard = document.querySelector(`[data-order-id="${orderId}"]`);
                if (orderCard) {
                    const actions = orderCard.querySelector('.request-actions');
                    actions.innerHTML = '<button class="btn-timedout" disabled>Accepted</button>';
                }
            } else {
                // Show error message using SweetAlert
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An unexpected error occurred.',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }

    function rejectOrder(orderId) {
        fetch('reject_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `order_id=${orderId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message using SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });

                // Update the UI in real-time
                const orderCard = document.querySelector(`[data-order-id="${orderId}"]`);
                if (orderCard) {
                    orderCard.remove(); // Remove the rejected order from the UI
                }
            } else {
                // Show error message using SweetAlert
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An unexpected error occurred.',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }
</script>
</body>
</html>
