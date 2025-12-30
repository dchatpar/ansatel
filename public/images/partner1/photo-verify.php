<?php
session_start();
// if (!isset($_SESSION['userid'])) {
//     header("Location: login.php");
//     exit();
// }

// $partner_id = $_SESSION['userid'];
$partner_id = 'vansh1';
$order_id = $_GET['order_id'] ?? '';

// Database connection
$conn = new mysqli("localhost", "u362391755_orders_db", "Partner@@@123", "u362391755_orders_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle photo submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['photo_data'])) {
    $photo_data = $_POST['photo_data'];
    
    // Update partner's table with the photo and status
    $sql = "UPDATE `$partner_id` 
            SET status = 'in_progress', 
                verification_photo = ?,
                verification_time = NOW()
            WHERE order_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $photo_data, $order_id);
    
    if ($stmt->execute()) {
        $_SESSION['verification_success'] = true;
        header("Location: otp-completed.php?order_id=$order_id");
        exit();
    } else {
        $error = "Failed to save verification photo: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Verification</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary: #6c5ce7;
            --primary-light: #8a63d2;
            --primary-dark: #5a4ad1;
            --text: #333;
            --light-bg: #f5f5f7;
            --card-bg: #fff;
            --border: #e0e0e0;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--light-bg);
            margin: 0;
            padding-bottom: 60px;
            color: var(--text);
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: var(--primary);
            color: white;
        }
        
        .navbar-title {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .profile-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
        }
        
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .scan-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .scan-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .scan-instructions {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        
        .camera-container {
            width: 100%;
            height: 300px;
            background: #f9f9fb;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        #camera-view {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .capture-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: white;
            border: 4px solid var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            cursor: pointer;
            position: relative;
        }
        
        .capture-btn-inner {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
           position: absolute; /* <-- here */
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%); /* Center it */
            margin: 0;
        }
        
        .captured-image-container {
            display: none;
            margin-bottom: 20px;
        }
        
        #captured-image {
            width: 100%;
            height: 300px;
            
            border-radius: 8px;
            border: 2px solid var(--primary);
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }
        
        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            background: var(--primary);
            color: white;
            padding: 10px 0;
        }
        
        .nav-item {
            flex: 1;
            text-align: center;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.8rem;
        }
        
        .nav-item.active {
            color: white;
        }
        
        .nav-icon {
            font-size: 1.2rem;
            margin-bottom: 3px;
        }
        
        .nav-label {
            font-size: 0.7rem;
        }
        
        .error-message {
            color: #dc3545;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8d7da;
            border-radius: 5px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Scan Verification</div>
        <img src="https://via.placeholder.com/40" alt="Profile" class="profile-photo">
    </div>

    <div class="container">
        <div class="card">
            <div class="scan-icon">
                <i class="fas fa-camera"></i>
            </div>
            <h2 class="scan-title">Take Verification Photo</h2>
            <p class="scan-instructions">
                Please take a clear photo of yourself.
            </p>
            
            <?php if (isset($error)): ?>
                <div class="error-message" id="error-message" style="display: block;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="camera-container" id="camera-container">
                <video id="camera-view" autoplay playsinline></video>
                <canvas id="camera-canvas" style="display:none;"></canvas>
            </div>
            
            <div class="captured-image-container" id="captured-image-container">
                <img id="captured-image" alt="Captured photo">
            </div>
            
            <div class="capture-btn" id="capture-btn">
                <div class="capture-btn-inner"></div>
            </div>
            
            <form id="photo-form" method="POST" style="display: none;">
                <input type="hidden" name="photo_data" id="photo-data-input">
            </form>
            
            <div class="action-buttons">
                <button class="btn btn-outline" id="retake-btn" style="display:none;">
                    Retake
                </button>
                <button class="btn btn-primary" id="submit-btn" style="display:none;">
                    Submit Verification
                </button>
            </div>
        </div>
    </div>

    <div class="bottom-nav">
        <a href="dashboard.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="orders.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div class="nav-label">Orders</div>
        </a>
        <a href="earnings.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div class="nav-label">Earnings</div>
        </a>
        <a href="profile.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-user"></i></div>
            <div class="nav-label">Profile</div>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('camera-view');
            const canvas = document.getElementById('camera-canvas');
            const captureBtn = document.getElementById('capture-btn');
            const retakeBtn = document.getElementById('retake-btn');
            const submitBtn = document.getElementById('submit-btn');
            const capturedImage = document.getElementById('captured-image');
            const capturedImageContainer = document.getElementById('captured-image-container');
            const cameraContainer = document.getElementById('camera-container');
            const photoForm = document.getElementById('photo-form');
            const photoDataInput = document.getElementById('photo-data-input');
            const errorMessage = document.getElementById('error-message');
            
            let stream = null;
            let photoData = null;
            
            // Start camera
            async function startCamera() {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ 
                        video: { 
                            facingMode: 'user',
                            width: { ideal: 1280 },
                            height: { ideal: 720 }
                        },
                        audio: false 
                    });
                    video.srcObject = stream;
                    cameraContainer.style.display = 'flex'; // Show camera container
                } catch (err) {
                    console.error("Camera error: ", err);
                    showError("Could not access the camera. Please ensure you've granted camera permissions.");
                }
            }
            
            // Show error message
            function showError(message) {
                if (!errorMessage) return;
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
            }
            
            // Hide error message
            function hideError() {
                if (errorMessage) errorMessage.style.display = 'none';
            }
            
            // Capture photo
            captureBtn.addEventListener('click', function() {
                const context = canvas.getContext('2d');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                
                photoData = canvas.toDataURL('image/jpeg');
                capturedImage.src = photoData;
                
                // Switch UI to review mode
                cameraContainer.style.display = 'none'; // Hide camera container
                capturedImageContainer.style.display = 'block';
                retakeBtn.style.display = 'block';
                submitBtn.style.display = 'block';
                captureBtn.style.display = 'none';
                hideError();
                
                // Stop camera stream
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
            });
            
            // Retake photo
            retakeBtn.addEventListener('click', function() {
                capturedImageContainer.style.display = 'none';
                retakeBtn.style.display = 'none';
                submitBtn.style.display = 'none';
                captureBtn.style.display = 'block';
                hideError();
                startCamera();
            });
            
            // Submit photo
            submitBtn.addEventListener('click', function() {
                if (!photoData) {
                    showError("No photo captured. Please take a photo first.");
                    return;
                }
                
                // Set the photo data in the form and submit
                photoDataInput.value = photoData;
                photoForm.submit();
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            });
            
            // Initialize camera when page loads
            startCamera();
            
            // Clean up camera stream when leaving page
            window.addEventListener('beforeunload', function() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
            });
        });
    </script>
</body>
</html>