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
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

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

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['otp'])) {
    $entered_otp = implode('', $_POST['otp']); // Combine OTP digits
    
    // Dummy OTP verification - using '1234' as the test OTP
    if ($entered_otp === '1234') {
        // Update status in partner's table
        $update_sql = "UPDATE `$partner_id` SET status = 'inprogress' WHERE order_id = '$order_id'";
          $update_sql = "UPDATE orders_main SET order_status = 'inprogress' WHERE order_id = '$order_id'";
        if ($conn->query($update_sql)) {
            $_SESSION['otp_success'] = true;
            header("Location: scan.html?order_id=$order_id");
            exit();
        } else {
            $error = "Failed to update order status.";
        }
    } else {
        $error = "Invalid OTP. Please try again (use 1234 for testing).";
    }
}

$conn->close();

// Generate initials from customer name
$names = explode(' ', $order['customer_name'] ?? 'Customer');
$initials = '';
foreach ($names as $name) {
    $initials .= strtoupper(substr($name, 0, 1));
}
$initials = substr($initials, 0, 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Customer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .service-otp-card {
            text-align: center;
            padding: 24px;
        }
        
        .otp-instructions {
            margin-bottom: 24px;
        }
        
        .otp-icon {
            font-size: 48px;
            color: #8a63d2;
            margin-bottom: 12px;
        }
        
        .otp-instructions h3 {
            margin-bottom: 8px;
            color: #4a2c82;
        }
        
        .otp-instructions p {
            color: #7d7d7d;
            margin-bottom: 0;
        }
        
        .customer-reminder {
            display: flex;
            align-items: center;
            background-color: #f9f5ff;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        
        .customer-avatar {
            width: 40px;
            height: 40px;
            background-color: #8a63d2;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-weight: bold;
        }
        
        .customer-name {
            font-weight: 600;
            color: #4a2c82;
        }
        
        .service-name {
            font-size: 0.9rem;
            color: #7d7d7d;
        }
        
        .otp-input-container {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            border: 2px solid #e0d0ff;
            border-radius: 8px;
            outline: none;
            transition: all 0.3s;
        }
        
        .otp-input:focus {
            border-color: #8a63d2;
            box-shadow: 0 0 0 3px rgba(138, 99, 210, 0.2);
        }
        
        .otp-resend {
            margin-bottom: 20px;
            color: #7d7d7d;
        }
        
        .otp-resend a {
            color: #8a63d2;
            text-decoration: none;
            font-weight: 500;
        }
        
        .error-message {
            color: #dc3545;
            margin-bottom: 16px;
        }
        
        .test-note {
            background-color: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Verify Customer</div>
        <div class="nav-item half-rounded">
            <img src="https://via.placeholder.com/40" alt="Profile Photo" class="profile-photo">
        </div>
    </div>

    <div class="container">
        <form method="POST" class="card service-otp-card">
            <div class="otp-instructions">
                <i class="fas fa-mobile-alt otp-icon"></i>
                <h3>Enter Customer OTP</h3>
                <p>Ask the customer for the 4-digit OTP sent to their mobile</p>
                
                <!-- Test mode notification -->
                <div class="test-note">
                    <i class="fas fa-info-circle"></i> TEST MODE: Use <strong>1234</strong> as the OTP
                </div>
            </div>
            
            <div class="customer-reminder">
                <div class="customer-avatar"><?php echo $initials; ?></div>
                <div>
                    <div class="customer-name"><?php echo htmlspecialchars($order['customer_name'] ?? 'Customer'); ?></div>
                    <div class="service-name"><?php echo htmlspecialchars($order['order_details'] ?? 'Service'); ?></div>
                </div>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="otp-input-container">
                <input type="text" name="otp[]" maxlength="1" class="otp-input" required>
                <input type="text" name="otp[]" maxlength="1" class="otp-input" required>
                <input type="text" name="otp[]" maxlength="1" class="otp-input" required>
                <input type="text" name="otp[]" maxlength="1" class="otp-input" required>
            </div>
            
            <div class="otp-resend">
                Didn't receive OTP? <a href="#" onclick="alert('In test mode, use 1234 as the OTP'); return false;">Resend OTP</a>
            </div>
            
            <button type="submit" class="btn btn-primary">
                Verify & Start Service
            </button>
        </form>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="dashboard.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="orders.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div class="nav-label">Orders</div>
        </a>
        <a href="earnings.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div class="nav-label">Earnings</div>
        </a>
        <a href="profile.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-user"></i></div>
            <div class="nav-label">Profile</div>
        </a>
    </div>

    <script>
        // Auto-focus and auto-tab between OTP inputs
        const otpInputs = document.querySelectorAll('.otp-input');
        
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length === 1) {
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                }
            });
            
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value.length === 0) {
                    if (index > 0) {
                        otpInputs[index - 1].focus();
                    }
                }
            });
        });
        
        // Focus first OTP input on page load
        otpInputs[0].focus();
        
        // Auto-submit form when all OTP digits are entered
        otpInputs[otpInputs.length - 1].addEventListener('input', (e) => {
            if (e.target.value.length === 1) {
                // Check if all fields are filled
                let allFilled = true;
                otpInputs.forEach(input => {
                    if (input.value.length === 0) allFilled = false;
                });
                
                if (allFilled) {
                    document.querySelector('form').submit();
                }
            }
        });
    </script>
</body>
</html>