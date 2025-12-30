<?php
session_start();
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['phone'])) {
      // Set the phone number in the session
      $_SESSION['phone'] = $_POST['phone'];
      // Redirect to the OTP verification page
      header("Location: otp.php");
      
  }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zomato Style Login</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="./CSS/index.css">
  </head>
  <body>
    <img src="./IMAGES/image.jpg" class="header-img" alt="Zomato Header" />

    <!-- Main content starts below image -->
     <form action="otp.php" method="post">
    <div class="main-container">
      <h2>Glow Up with Confidence ✨</h2>

      <div class="input-group">
        <select>
          <option value="+91">+91</option>
        </select>
        <input type="tel" placeholder="Enter your phone number" name="phone" minlength="10" required maxlength="10" />
      </div>

      <button class="btn">Continue</button>

      <div class="policy">
        By continuing, you agree to our <a href="#">Terms of Service</a> &
        <a href="#">Privacy Policy</a>.
      </div>
    </div>
    </form>
  </body>
</html>
