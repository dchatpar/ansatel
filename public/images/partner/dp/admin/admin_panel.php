<?php
session_start();
include 'db.php';

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch metrics for the dashboard
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$pendingOrders = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'pending'")->fetch_assoc()['total'];
$completedOrders = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'completed'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <header>
    <div class="admin-header">
      <h1>Admin Panel</h1>
      <nav>
        <ul>
          <li><a href="admin_panel.php">Dashboard</a></li>
          <li><a href="manage_orders.php">Manage Orders</a></li>
          <li><a href="manage_partners.php">Manage Delivery Partners</a></li>
          <li><a href="manage_customers.php">Manage Customers</a></li>
          <li><a href="admin_logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="dashboard">
      <h2>Dashboard</h2>
      <div class="metrics">
        <div class="metric">
          <h3>Total Orders</h3>
          <p><?= $totalOrders ?></p>
        </div>
        <div class="metric">
          <h3>Pending Orders</h3>
          <p><?= $pendingOrders ?></p>
        </div>
        <div class="metric">
          <h3>Completed Orders</h3>
          <p><?= $completedOrders ?></p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <p>© 2023 Admin Panel. All rights reserved.</p>
  </footer>
</body>
</html>