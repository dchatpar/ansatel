<?php
session_start();
include 'db.php';

$stage = 'phone';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['phone'])) {
        $phone = $_POST['phone'];
        $otp = rand(100000, 999999);
        $_SESSION['phone'] = $phone;

        // Check if the phone number already exists in the database
        $stmt = $conn->prepare("SELECT phone FROM onboard WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Phone number already exists, verify OTP later
            $stmt = $conn->prepare("UPDATE onboard SET otp = ? WHERE phone = ?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("ss", $otp, $phone);
            $stmt->execute();
        } else {
            // Phone number does not exist, insert it into the database
            $stmt = $conn->prepare("INSERT INTO onboard (phone, otp) VALUES (?, ?)");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("ss", $phone, $otp);
            $stmt->execute();
        }

        $stage = 'otp';
    } elseif (isset($_POST['otp'])) {
        $entered_otp = $_POST['otp'];
        $phone = $_SESSION['phone'];

        // Verify the entered OTP
        $stmt = $conn->prepare("SELECT otp FROM onboard WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $entered_otp === $user['otp']) {
            $_SESSION['phone'] = $phone; // Ensure the phone number is set in the session
            $_SESSION['login'] = "true";
            // Check if the phone number already exists in the partner_details table
            $checkStmt = $conn->prepare("SELECT phone FROM partner_details WHERE phone = ?");
            $checkStmt->bind_param("s", $phone);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {
                // Phone number exists in partner_details, redirect to dashboard

                if (isset($_SESSION['login'])) {
                  header("Location: dashboard.php");
                } else {
                  // If login session is not set, redirect to login page
                  header("Location: login.php");
                }
                
               
            } else {
                // Phone number does not exist in partner_details, redirect to partner_info
                header("Location: partner_info.php");
                exit();
            }
        } else {
            echo "<h3 style='color: red;'>Invalid OTP. Please try again.</h3>";
            $stage = 'otp';
        }
    } elseif (isset($_POST['o1'], $_POST['o2'], $_POST['o3'], $_POST['o4'], $_POST['o5'], $_POST['o6'])) {
        // Concatenate the OTP inputs into a single string
        $entered_otp = $_POST['o1'] . $_POST['o2'] . $_POST['o3'] . $_POST['o4'] . $_POST['o5'] . $_POST['o6'];
        $phone = $_SESSION['phone'];

        // Verify the entered OTP
        $stmt = $conn->prepare("SELECT otp FROM onboard WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $entered_otp === $user['otp']) {
            $_SESSION['phone'] = $phone; // Ensure the phone number is set in the session
            $_SESSION['login'] = "true";

            // Check if the phone number already exists in the partner_details table
            $checkStmt = $conn->prepare("SELECT phone FROM partner_details WHERE phone = ?");
            $checkStmt->bind_param("s", $phone);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {
                // Phone number exists in partner_details, redirect to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                // Phone number does not exist in partner_details, redirect to partner_info
                header("Location: partner_info.php");
                exit();
            }
        } else {
            echo "<h3 style='color: red;'>Invalid OTP. Please try again.</h3>";
            $stage = 'otp';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>OTP Verification</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      padding: 30px;
      width: 90%;
      max-width: 400px;
      text-align: center;
    }

    .title {
      font-size: 24px;
      font-weight: 600;
      color: #333;
      margin-bottom: 10px;
    }

    .description {
      font-size: 16px;
      color: #555;
      margin-bottom: 5px;
    }

    .phone-number {
      font-weight: bold;
      color: #007bff;
      margin-bottom: 20px;
    }

    .otp-container {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin: 20px 0;
    }

    .otp-input {
      width: 50px;
      height: 60px;
      font-size: 24px;
      text-align: center;
      border: 2px solid #ccc;
      border-radius: 8px;
      outline: none;
      transition: all 0.3s ease-in-out;
      background-color: #f9f9f9;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .otp-input:focus {
      border-color: #007bff;
      background-color: #fff;
      box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
    }

    .otp-input:invalid {
      border-color:rgb(20, 19, 19);
      background-color: #fff5f5;
    }

    .otp-input::-webkit-inner-spin-button,
    .otp-input::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .otp-input::placeholder {
      color: #ccc;
      font-size: 18px;
    }

    .submit-button {
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 12px 30px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .submit-button:hover {
      background-color: #0056b3;
    }

    .resend {
      margin-top: 15px;
      font-size: 14px;
      color: #555;
    }

    .resend a {
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    @media (max-width: 480px) {
      .otp-input {
        width: 40px;
        height: 50px;
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="title">OTP Verification</h1>
    <p class="description">We've sent a 6-digit verification code to:</p>
    <p class="phone-number"><?= htmlspecialchars($_SESSION['phone']) ?></p>

    <form method="POST">
      <div class="otp-container">
        <input type="text" inputmode="numeric" maxlength="1" class="otp-input" name="o1" required />
        <input type="text" inputmode="numeric" maxlength="1" class="otp-input" name="o2" required />
        <input type="text" inputmode="numeric" maxlength="1" class="otp-input" name="o3" required />
        <input type="text" inputmode="numeric" maxlength="1" class="otp-input" name="o4" required />
        <input type="text" inputmode="numeric" maxlength="1" class="otp-input"name="o5" required />
        <input type="text" inputmode="numeric" maxlength="1" class="otp-input" name="o6" required />
      </div>
      <button type="submit" class="submit-button">Submit</button>
      <div>
      <h4><?php echo $otp ; ?></h4>
    </div>
    </form>

    <p class="resend">Didn’t receive OTP? <span id="resend-timer">Resend SMS in 10s</span></p>
  </div>

  <script>
    // Auto-focus for OTP inputs
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, index) => {
      input.addEventListener('input', () => {
        if (input.value.length === 1 && index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
      });
      input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && index > 0 && input.value === '') {
          inputs[index - 1].focus();
        }
      });
    });

    // Resend timer
    let timer = 10;
    const timerElement = document.getElementById('resend-timer');
    const resendInterval = setInterval(() => {
      timer--;
      timerElement.textContent = `Resend SMS in ${timer}s`;
      if (timer <= 0) {
        clearInterval(resendInterval);
        timerElement.innerHTML = '<a href="resend_otp.php">Resend OTP</a>';
      }
    }, 1000);
  </script>
</body>
</html>
