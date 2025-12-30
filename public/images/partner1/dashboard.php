<?php
session_start();
if(isset($_SESSION["userid"])){

}else {
    header("Location: main.html");
    exit();
}
?>
<?php
 // Start session to access $_SESSION

// Database credentials

    $host = 'localhost';
    $db = 'u362391755_partner';
    $user = 'u362391755_partner';
    $pass = 'Partner@@@123';
// Connect to database
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_SESSION["userid"])) {
    $userid = $conn->real_escape_string($_SESSION["userid"]);

    // Query to fetch a single row for the partnerid
    $sql = "SELECT * FROM partner_details WHERE partnerid = '$userid' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Store single row as associative variable
        $partnerDetailsData = $result->fetch_assoc();

        // Example access: echo $partnerDetailsData['name'];
       
    } else {
        echo "No record found for partnerid: $userid";
    }
} else {
    echo "User session ID not set.";
}

$conn->close();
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
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="navbar">
        <div class="menu-toggle"></div>
        <div class="navbar-title">Hello  <?php echo $partnerDetailsData['name']; ?></div>
        <a href="profile.html">
        <div class="nav-item rounded" data-page="profile">
            <img src="<?php echo $partnerDetailsData['profile_pic']; ?>" alt="Profile Photo" class="profile-photo" style="height:50px;width:50px">
        </div>
        </a>
    </div>

    <div class="container">
        <div class="card" style="background: linear-gradient(135deg, #8a63d2, #b88aff); color: white;">
            <div style="font-size: 1.1rem; margin-bottom: 6px;">Total Earnings</div>
        
            <div style="font-size: 1.8rem; font-weight: 700;">₹<?php echo $partnerDetailsData['todays_earning']; ?></div>
        </div>

        <div class="stats-grid">
            <div class="card">
                <div class="card-title">Account Status</div>
                <div class="card-value"><?php echo $partnerDetailsData['status']; ?></div>
            </div>
            <div class="card">
                <div class="card-title">Recent Orders</div>
                <div class="card-value"><?php echo $partnerDetailsData['total_order']; ?></div>
            </div>
            <div class="card">
                <div class="card-title">Service Time</div>
                <div class="card-value"><?php echo $partnerDetailsData['service_time']; ?> H</div>
            </div>
            <div class="card">
                <div class="card-title">Online time</div>
                <div class="card-value"><?php echo $partnerDetailsData['online_time']; ?> H</div>
            </div>
        </div>

        <div class="section-title">New Orders</div>
        <div class="card order-card">
            <div class="order-header">
                <div class="order-id">#ORD-7854</div>
                <div class="order-status">Pending</div>
            </div>
            <div class="order-customer">
                <div class="order-customer-avatar">RK</div>
                <div class="order-customer-name">Rahul Kumar</div>
            </div>
            <div class="order-item">
                <div class="order-item-icon">🛒</div>
                <div class="order-details">Grocery delivery · 2.5 km · ₹120</div>
            </div>
            <div class="order-time">
                <div class="order-time-icon">⏱️</div>
                <div>10 minutes ago</div>
            </div>
            <div class="order-actions">
                <button class="btn btn-outline">Reject</button>
                <button class="btn btn-primary">Accept</button>
            </div>
        </div>
        <div class="card order-card">
            <div class="order-header">
                <div class="order-id">#ORD-7853</div>
                <div class="order-status">Pending</div>
            </div>
            <div class="order-customer">
                <div class="order-customer-avatar">PS</div>
                <div class="order-customer-name">Priya Sharma</div>
            </div>
            <div class="order-item">
                <div class="order-item-icon">📱</div>
                <div class="order-details">Electronics · 4.1 km · ₹210</div>
            </div>
            <div class="order-time">
                <div class="order-time-icon">⏱️</div>
                <div>25 minutes ago</div>
            </div>
            <div class="order-actions">
                <button class="btn btn-outline">Reject</button>
                <button class="btn btn-primary">Accept</button>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="dashboard.html" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="orders.html" class="nav-item">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div class="nav-label">Orders</div>
        </a>
        <a href="earnings.html" class="nav-item">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div class="nav-label">Earnings</div>
        </a>
        <a href="shop.html" class="nav-item">
            <div class="nav-icon"><i class="fas fa-store"></i></div>
            <div class="nav-label">Shop</div>
        </a>
    </div>
</body>
</html>