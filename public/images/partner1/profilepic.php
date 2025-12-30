<?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_user = 'u362391755_partner';
$db_pass =  'Partner@@@123';
$db_name ='u362391755_partner';

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    die("You must be logged in to upload a profile picture.");
}

$partner_id = $_SESSION['userid'];
$upload_dir = 'profilepic/';
$message = '';

// Process image upload if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_data'])) {
    // Create upload directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Get image data
    $image_data = $_POST['image_data'];
    $image_data = str_replace('data:image/png;base64,', '', $image_data);
    $image_data = str_replace(' ', '+', $image_data);
    $data = base64_decode($image_data);

    // Generate unique filename
    $filename = 'profile_' . $partner_id . '_' . time() . '.png';
    $file_path = $upload_dir . $filename;

    // Save the file
    if (file_put_contents($file_path, $data)) {
        // Update database
        try {
            $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("UPDATE partner_details SET profile_pic = :filename WHERE partnerid = :partnerid");
            $xx="profilepic/".$filename;
            $stmt->bindParam(':filename', $xx);
            $stmt->bindParam(':partnerid', $partner_id);
            $stmt->execute();
$servername = "localhost";
  $username = "u362391755_orders_db";
$password =  'Partner@@@123';
$database = "u362391755_orders_db"; // <-- change to your DB name

$servername = "localhost";
  $username = "u362391755_transactions";
$password =  'Partner@@@123';
$database = "u362391755_transactions"; // <-- change to your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
$conn2 = new mysqli($servername, $username2, $password2, $database2);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
elseif ($conn2->connect_error) {
    die("Connection failed: " . $conn2->connect_error);
}

// SQL to create table
$sql = "CREATE TABLE IF NOT EXISTS $partner_id (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_contact VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    order_details TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
     service_date date NOT NULL,
    service_time time NOT NULL,
     payment_mode enum('cash','online') DEFAULT 'cash',
     payment_status enum('pending','paid') DEFAULT 'pending',
    status ENUM('pending', 'accepted', 'in_progress', 'completed', 'cancelled','missed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL
)";

$sql2 = "CREATE TABLE IF NOT EXISTS $partner_id (
    id INT AUTO_INCREMENT PRIMARY KEY,
      balance DECIMAL(10,2) DEFAULT 0.00,
    earned DECIMAL(10,2) DEFAULT 0.00,
    withdrawn DECIMAL(10,2) DEFAULT 0.00,
    pending DECIMAL(10,2) DEFAULT 0.00,
    
    bank_acc VARCHAR(100),
    bank_ifsc VARCHAR(20),
    bank_name VARCHAR(255),
    
    
    txn_type ENUM('credit','debit'),
    txn_amount DECIMAL(10,2) DEFAULT 0.00,
    txn_note TEXT,
    txn_status ENUM('completed','pending','failed') DEFAULT 'completed',
    txn_time TIMESTAMP NULL DEFAULT NULL,
    
    withdraw_amount DECIMAL(10,2) DEFAULT 0.00,
    withdraw_status ENUM('requested','approved','rejected','completed'),
    withdraw_time TIMESTAMP NULL DEFAULT NULL,
    
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'orders' created successfully!";
} 
elseif ($conn2->query($sql2) === TRUE) {
    echo "Table 'orders' created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
$conn2->close();
            $message = "Profile picture updated successfully!";
            header("Location: user.php");
        } catch(PDOException $e) {
            $message = "Database error: " . $e->getMessage();
            // Optionally delete the file if DB update failed
            unlink($file_path);
        }
    } else {
        $message = "Failed to save image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Picture Upload</title>
    <style>
        :root {
            --primary-color: #6a0dad;
            --primary-light: #9c27b0;
            --primary-dark: #4a148c;
            --secondary-color: #f3e5f5;
            --text-color: #ffffff;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--secondary-color);
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .purple-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            color: var(--primary-dark);
            margin-bottom: 30px;
        }

        .camera-container {
            margin: 20px auto;
            width: 100%;
            max-width: 500px;
            position: relative;
        }

        #video, #canvas {
            width: 100%;
            border-radius: 8px;
            border: 3px solid var(--primary-light);
        }

        #canvas {
            display: none;
        }

        .controls {
            margin: 20px 0;
        }

        button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            margin: 0 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: var(--primary-dark);
        }

        #upload-btn {
            display: none;
            background-color: #4CAF50;
        }

        #upload-btn:hover {
            background-color: #388E3C;
        }

        .message {
            margin: 20px 0;
            padding: 10px;
            border-radius: 5px;
            color: white;
            background-color: <?php echo !empty($message) ? '#4CAF50' : 'transparent'; ?>;
        }

        @media (max-width: 600px) {
            .purple-container {
                padding: 15px;
            }

            button {
                padding: 10px 15px;
                margin: 5px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="purple-container">
        <h1>Update Your Profile Picture</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="camera-container">
            <video id="video" width="400" height="300" autoplay></video>
            <canvas id="canvas" width="400" height="300"></canvas>
        </div>
        
        <div class="controls">
            <button id="capture-btn">Capture Photo</button>
            <button id="retake-btn" style="display:none;">Retake</button>
            <button id="upload-btn">Upload Photo</button>
        </div>

        <form id="upload-form" method="post" style="display:none;">
            <input type="hidden" name="image_data" id="image-data">
        </form>

        <script>
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const captureBtn = document.getElementById('capture-btn');
            const retakeBtn = document.getElementById('retake-btn');
            const uploadBtn = document.getElementById('upload-btn');
            const uploadForm = document.getElementById('upload-form');
            const imageData = document.getElementById('image-data');

            // Access camera
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true })
                    .then(stream => {
                        video.srcObject = stream;
                    })
                    .catch(error => {
                        alert("Error accessing camera: " + error.message);
                    });
            }

            // Capture photo
            captureBtn.addEventListener('click', () => {
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                video.style.display = 'none';
                canvas.style.display = 'block';
                captureBtn.style.display = 'none';
                retakeBtn.style.display = 'inline-block';
                uploadBtn.style.display = 'inline-block';
            });

            // Retake photo
            retakeBtn.addEventListener('click', () => {
                video.style.display = 'block';
                canvas.style.display = 'none';
                captureBtn.style.display = 'inline-block';
                retakeBtn.style.display = 'none';
                uploadBtn.style.display = 'none';
            });

            // Upload photo
            uploadBtn.addEventListener('click', () => {
                const image = canvas.toDataURL('image/png');
                imageData.value = image;
                uploadForm.submit();
            });
        </script>
    </div>
</body>
</html>