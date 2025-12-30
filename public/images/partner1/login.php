<?php

// Set session to expire in 30 days
$cookieLifetime = 30 * 24 * 60 * 60;  // 30 days

// Set session cookie parameters: lifetime, path, domain, secure, httponly
session_set_cookie_params([
    'lifetime' => $cookieLifetime, // Set cookie to expire in 30 days
    'path' => '/', // Available across entire site
    'domain' => '', // Use default domain
    'secure' => true, // Set true for HTTPS
    'httponly' => true // Prevent JavaScript access
]);

// Start the session
session_start();

// Check if the session is already active
if (isset($_SESSION["userid"])) {
     header("Location: user.php");
}
if(isset($_SESSION["phone"])){
     header("Location: final1.php");
}
if(isset($_POST["phone"])){
    $_SESSION["phone"]=$_POST["phone"];
     header("Location: final1.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Partner Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            height: 100vh;
            background-color: #8a63d2;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        
        .login-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 1;
        }
        
        .delivery-hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .delivery-hero img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            max-height: 300px;
        }
        
        .login-content {
            padding: 0 25px 25px;
        }
        
        .app-name {
            font-size: 24px;
            font-weight: bold;
            color: white;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .login-title {
            font-size: 20px;
            color: white;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 500;
        }
        
        .login-form {
            background-color: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .phone-input-container {
            display: flex;
            align-items: center;
            background: #f5f0ff;
            border-radius: 12px;
            padding: 5px 15px;
            margin-bottom: 25px;
        }
        
        .country-code {
            color: #4a2c82;
            font-weight: 500;
            margin-right: 10px;
        }
        
        .phone-input {
            flex: 1;
            height: 50px;
            border: none;
            background: transparent;
            font-size: 16px;
            color: #4a2c82;
            font-weight: 500;
        }
        
        .phone-input:focus {
            outline: none;
        }
        
        .phone-input::placeholder {
            color: #b399e6;
        }
        
        .login-button {
            width: 100%;
            height: 50px;
            background: #8a63d2;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(138, 99, 210, 0.4);
            transition: all 0.3s;
        }
        
        .login-button:hover {
            background: #7a53c2;
            transform: translateY(-2px);
        }
        
        .footer {
            padding: 15px;
            text-align: center;
            color: rgba(255,255,255,0.7);
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper" style="background-image: url('https://img.freepik.com/premium-vector/expedition-19_224764-479.jpg'); background-size: contain; background-repeat: no-repeat;">
        <div class="delivery-hero">
            
        </div>
        <form action="" method="post" accept-charset="utf-8">
            
     
        <div class="login-content">
            <!-- <h1 class="app-name">Delivery Partner</h1> -->
            <h2 class="login-title">Login with Mobile Number</h2>
            
            <div class="login-form">
                <div class="phone-input-container">
                    <span class="country-code">+91</span>
                    <input type="tel" class="phone-input" placeholder="Enter 10 digit number" maxlength="10" name="phone">
                </div>
                
                <button class="login-button">Send Verification Code</button>
            </div>
        </div>
           </form>
    </div>
    
    <div class="footer">
        © 2023 Delivery Partner App
    </div>


</body>
</html>