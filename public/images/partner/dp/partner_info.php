<?php
include 'db.php'; // Include your database connection file
session_start();

$success = "";
$error = "";

// Ensure the session is active and phone is set in the session
if (!isset($_SESSION['phone'])) {
    header("Location: login.php"); // Redirect to login if session is not set
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the phone from the session
    $phone = $_SESSION['phone'];

    // Get form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $dob = htmlspecialchars($_POST['dob']);
    $address1 = htmlspecialchars($_POST['address1']);
    $address2 = htmlspecialchars($_POST['address2']);
    $address3 = htmlspecialchars($_POST['address3']);
    $city = htmlspecialchars($_POST['city']);
    $state = htmlspecialchars($_POST['state']);
    $pincode = htmlspecialchars($_POST['pincode']);

    // Generate a random ID
    $randomId = 'fh' . rand(10, 99); // Generates IDs like fh12, fh34

    // Extract email username (part before @)
    $emailUsername = explode('@', $email)[0];
    $tableName = strtolower(preg_replace("/[^a-zA-Z0-9_]/", "", $emailUsername)); // Sanitize table name

    // Validate terms checkbox
    if (!isset($_POST['terms'])) {
        $error = "You must agree to the terms and conditions.";
    } else {
        // Check if the phone number already exists in the partner_details table
        $checkStmt = $conn->prepare("SELECT phone FROM partner_details WHERE phone = ?");
        $checkStmt->bind_param("s", $phone);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            // Phone number already exists
            $error = "This phone number is already registered!";
        } else {
            // Insert into partner_details table
            $sql = "INSERT INTO partner_details (partner_details_id, phone, name, email, dob, address1, address2, address3, city, state, pincode)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                $error = "SQL Prepare Error: " . $conn->error;
            } else {
                $stmt->bind_param("sssssssssss", $randomId, $phone, $name, $email, $dob, $address1, $address2, $address3, $city, $state, $pincode);
                if ($stmt->execute()) {
                    $success = "Partner details saved successfully!";

                  $createTableSQL = "
    CREATE TABLE IF NOT EXISTS `$tableName` (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id VARCHAR(50) NOT NULL,
        customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    customer_address TEXT NOT NULL,
    order_items TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    distance VARCHAR(50),
    status ENUM('pending', 'accepted', 'completed','rejected') DEFAULT 'pending',
   --  accepted_by INT DEFAULT NULL, -- Delivery partner -- 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
";

                    if ($conn_orders->query($createTableSQL) === TRUE) {
                        $success .= " Table '$tableName' created or already exists.";
                    } else {
                        $error .= " Failed to create table for $emailUsername: " . $conn_orders-->error;
                    }

                    header("Location: partner_docs.php"); // Redirect to the next step
                    exit();
                } else {
                    $error = "Execute Error: " . $stmt->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registration</title>
  <link rel="stylesheet" href="./CSS/register.css"/>
</head>
<body>
  <div class="scrollable-form">
    <div class="form-content">
      <div class="text-center">
        <h1>GLOWUP</h1>
        <p>Where Your Inner Beauty Shines Through.</p>
      </div>

      <h2>Create Account</h2>

      <!-- Display error or success messages -->
      <?php if (!empty($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <p style="color: green;"><?= htmlspecialchars($success) ?></p>
      <?php endif; ?>

      <form method="POST" action="">
        <div>
          <label for="fullName">Full Name</label>
          <input type="text" id="fullName" name="name" placeholder="Your Full Name" required />
        </div>

        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Your Email" required />
        </div>

        <div>
          <label for="dob">Date of Birth</label>
          <input type="date" id="dob" name="dob" required />
        </div>

        <div>
          <label for="address1">Address Line 1</label>
          <input type="text" id="address1" name="address1" placeholder="House number, street" required />
        </div>

        <div>
          <label for="address2">Address Line 2 (Optional)</label>
          <input type="text" id="address2" name="address2" placeholder="Apartment, suite, unit etc." />
        </div>

        <div>
          <label for="address3">Address Line 3 (Optional)</label>
          <input type="text" id="address3" name="address3" placeholder="Locality, landmark" />
        </div>

        <div class="grid">
          <div>
            <label for="city">City</label>
            <input type="text" id="city" name="city" placeholder="City" required />
          </div>
          <div>
            <label for="state">State</label>
            <input type="text" id="state" name="state" placeholder="State" required />
          </div>
          <div>
            <label for="pincode">Pincode</label>
            <input type="text" id="pincode" name="pincode" placeholder="Pincode" required />
          </div>
        </div>

        <div class="checkbox">
          <input type="checkbox" id="terms" name="terms" required />
          <label for="terms">I agree to the <a href="../HTML/terms.html">Terms and Conditions</a></label>
        </div>

        <button type="submit">Register</button>
      </form>

      <div class="signin">
        Already have an account? <a href="../HTML/doc.html">Sign in</a>
      </div>
    </div>
  </div>
</body>
</html>
