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
$stmt = $conn->prepare("SELECT * FROM partner_details WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$partner = $result->fetch_assoc();

// If no partner is found, redirect to login
if (!$partner) {
    header("Location: login.php");
    exit();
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
    <link rel="stylesheet" href="./CSS/profile.css">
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
                    <h1>Profile</h1>
                </div>
            </header>

            <!-- Profile Info Section -->
            <section class="profile-section">
                <div class="profile-card">
                  <!-- Banner -->
                  <div class="profile-banner"></div>
              
                  <!-- Profile Info Container -->
                  <div class="profile-content">
                    <!-- Avatar -->
                    <img src="https://i.ibb.co/yYSzZVq/delivery-guy.png" alt="Profile Image" class="profile-avatar">
              
                    <!-- Name and Status -->
                    <h2 class="profile-name"><?= htmlspecialchars($partner['name']) ?></h2>
                    <span class="profile-status">
                      <i class="fas fa-check-circle"></i> Verified Delivery Partner
                    </span>
              
                    <!-- Profile Details Grid -->
                    <div class="profile-grid">
                      <div class="profile-info-box">
                        <strong><i class="fas fa-envelope"></i> Email:</strong><br> <?= htmlspecialchars($partner['email']) ?>
                      </div>
                      <div class="profile-info-box">
                        <strong><i class="fas fa-calendar-alt"></i> DOB:</strong><br> <?= htmlspecialchars($partner['dob']) ?>
                      </div>
                      <div class="profile-info-box">
                        <strong><i class="fas fa-city"></i> City:</strong><br> <?= htmlspecialchars($partner['city']) ?>
                      </div>
                      <div class="profile-info-box">
                        <strong><i class="fas fa-map-pin"></i> Pincode:</strong><br> <?= htmlspecialchars($partner['pincode']) ?>
                      </div>
                      <div class="profile-info-box">
                        <strong><i class="fas fa-flag"></i> State:</strong><br> <?= htmlspecialchars($partner['state']) ?>
                      </div>
                      <div class="profile-info-box">
                        <strong><i class="fas fa-user-check"></i> Status:</strong><br> Active
                      </div>
                    </div>
              
                    <!-- Edit Button -->
                    <button class="edit-profile-btn">
                      <i class="fas fa-edit"></i> Edit Profile
                    </button>
                  </div>
                </div>
              </section>
        </div>
    </div>
    <script src="./JS/profile.js"></script>
</body>
</html>
