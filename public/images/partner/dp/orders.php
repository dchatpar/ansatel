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

// Fetch order history from the dynamically created table
$orders_stmt = $conn_orders->prepare("
    SELECT * 
    FROM `$tableName` 
    ORDER BY created_at DESC
");
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GlowUp - Service Provider Dashboard</title>

  <!-- Font Awesome & Google Fonts -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
  <link rel="stylesheet" href="./CSS/orders.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
  .order-history {
  margin-top: 30px;
  background-color: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.order-history h2 {
  font-size: 20px;
  margin-bottom: 15px;
  color: #333;
}

.order-table table {
  width: 100%;
  border-collapse: collapse;
}

.order-table th,
.order-table td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

.order-table th {
  background-color: #f5f5f5;
  color: #555;
  font-weight: 600;
}

.order-table td .status {
  padding: 6px 10px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
}

.status.completed {
  background-color: #d4edda;
  color: #155724;
}

.status.pending {
  background-color: #fff3cd;
  color: #856404;
}

.status.upcoming {
  background-color: #e2e3e5;
  color: #6c757d;
}

</style>
</head>
<body>
  <div class="dashboard-container">
    
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="logo">
        <span>GlowUp</span>
      </div>
      <nav>
        <ul>
        <li class="active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="orders.php"
                    class="active"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                    <li><a href="loans.php"><i class="fas fa-piggy-bank"></i> Loans</a></li>
                    <li><a href="earnings.php"><i class="fas fa-wallet"></i> Earnings</a></li>
                    <li ><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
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
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      
      <!-- Header -->
      <header class="header">
        <div class="header-left">
          <h1>Orders</h1>
        </div>
      </header>

      <!-- Order History Section -->
      <section class="section order-history">
        <div class="section-header">
          <h2>Order History</h2>
        </div>

        <div class="order-table">
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Order Items</th>
                <th>Timing</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($orders_result->num_rows > 0): ?>
                <?php while ($order = $orders_result->fetch_assoc()): ?>
                  <?php
                  // Fetch order items dynamically based on order_id
                  $order_items_stmt = $conn_orders->prepare("SELECT order_items FROM `$tableName` WHERE order_id = ?");
                  $order_items_stmt->bind_param("s", $order['order_id']);
                  $order_items_stmt->execute();
                  $order_items_result = $order_items_stmt->get_result();
                  $order_items_row = $order_items_result->fetch_assoc();
                  $order_items = $order_items_row['order_items'] ?? 'N/A';
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($order['order_id']) ?></td>
                    <td><?= htmlspecialchars($order_items) ?></td>
                    <td><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></td>
                    <td><?= htmlspecialchars($order['status']) ?></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4">No orders found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <!-- JavaScript -->
  <script src="./JS/orders.js"></script>
</body>
</html>
