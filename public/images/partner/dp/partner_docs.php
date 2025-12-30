<?php
include 'db.php';
session_start();

$success = "";
$error = "";

// Ensure the phone number is set in the session
if (!isset($_SESSION['phone'])) {
    die("<p style='color:red;'>Error: Phone number is not set in the session. Please go back and complete the OTP verification.</p>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_SESSION['phone'];

    // File uploads
    $AADHAR_IMG = $_FILES['aadhaarImg'];
    $PAN_IMG = $_FILES['panImg'];
    $DLF_IMG = $_FILES['dlfImg'];
    $DLB_IMG = $_FILES['dlbImg'];

    // Validate and move uploaded files
    $uploadDir = "uploads/";
    $AADHAR_IMG_Path = $uploadDir . basename($AADHAR_IMG['name']);
    $PAN_IMG_Path = $uploadDir . basename($PAN_IMG['name']);
    $DLF_IMG_Path = $uploadDir . basename($DLF_IMG['name']);
    $DLB_IMG_Path = $uploadDir . basename($DLB_IMG['name']);

    if (move_uploaded_file($AADHAR_IMG['tmp_name'], $AADHAR_IMG_Path) &&
        move_uploaded_file($PAN_IMG['tmp_name'], $PAN_IMG_Path) &&
        move_uploaded_file($DLF_IMG['tmp_name'], $DLF_IMG_Path) &&
        move_uploaded_file($DLB_IMG['tmp_name'], $DLB_IMG_Path)) {
        
        // Update data in the database
        $stmt = $conn->prepare("UPDATE partner_details 
                                SET AADHAR = ?, PAN = ?, DLF = ?, DLB = ?
                                WHERE phone = ?");
        if (!$stmt) {
            $error = "SQL Prepare Error: " . $conn->error;
        } else {
            $stmt->bind_param("sssss", $AADHAR_IMG_Path, $PAN_IMG_Path, $DLF_IMG_Path, $DLB_IMG_Path, $phone);
            if ($stmt->execute()) {
                $success = "KYC details updated successfully!";
                // Redirect to the next step or show a success message
                header("Location: dashboard.php"); // Redirect to the dashboard or another page
                exit();
            } else {
                $error = "Execute Error: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        $error = "Error uploading files. Please try again.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Document Upload</title>
  <link rel="stylesheet" href="./CSS/doc.css">
</head>
<body>
  <div class="container">
    <h1>GLOWUP</h1>
    <p>Your Journey to a Verified Future.</p>
    <p class="small-text">Please upload the necessary documents to complete your verification process. Ensure that the images are clear and all information is easily readable.</p>

    <h2>Verification Documents</h2>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="aadharPhoto">Aadhar Card Photo</label>
        <input type="file" id="aadharPhoto" name="aadhaarImg" accept="image/*" required />
      </div>

      <div class="form-group">
        <label for="panPhoto">PAN Card Photo</label>
        <input type="file" id="panPhoto" name="panImg" accept="image/*" required />
      </div>

      <div class="form-group">
        <label>Driving License Photo</label>

        <label for="drivingLicenseFront">Front</label>
        <input type="file" id="drivingLicenseFront" name="dlfImg" accept="image/*" required />

        <label for="drivingLicenseBack">Back</label>
        <input type="file" id="drivingLicenseBack" name="dlbImg" accept="image/*" required />
      </div>

      <button type="submit" class="btn">Upload Documents</button>
    </form>
  </div>
</body>
</html>
