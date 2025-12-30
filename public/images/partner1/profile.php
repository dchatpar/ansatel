<?php
// Database connection
$servername = "localhost";
$username = "u362391755_partner"; // Change to your database username
$password = "Partner@@@123"; // Change to your database password
$dbname = "u362391755_partner";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get partner details (using partnerid 'vansh1' as example)
$partner_id = 'vansh1'; // You would typically get this from session
$partner = array();

$sql = "SELECT * FROM partner_details WHERE partnerid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $partner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $partner = $result->fetch_assoc();
}

$conn->close();

// Calculate rating (random for demo)
$rating = number_format(4.3 + (mt_rand(0, 20) / 100), 1);

// Calculate total earned (using current_balance from database)
$total_earned = isset($partner['current_balance']) ? $partner['current_balance'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Partner - Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .profile-header {
            text-align: center;
            padding: 20px 0;
        }
        
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #8a63d2;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 15px;
            font-weight: bold;
        }
        
        .profile-name {
            font-size: 1.4rem;
            font-weight: 600;
            color: #5e3a9e;
            margin-bottom: 5px;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            display: block;
        }
        
        .btn-primary {
            background-color: #5e3a9e;
            color: white;
            border: none;
        }
        
        .btn-outline {
            background-color: white;
            color: #5e3a9e;
            border: 1px solid #5e3a9e;
        }
        
        .chat-support {
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .chat-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .chat-header i {
            color: #5e3a9e;
            font-size: 1.2rem;
            margin-right: 10px;
        }
        
        .chat-messages {
            height: 200px;
            overflow-y: auto;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        
        .chat-input {
            display: flex;
            gap: 10px;
        }
        
        .chat-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .chat-input button {
            background-color: #5e3a9e;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 0 15px;
            cursor: pointer;
        }
        
        .message {
            margin-bottom: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            max-width: 70%;
        }
        
        .message.received {
            background-color: #f5f5f5;
            margin-right: auto;
        }
        
        .message.sent {
            background-color: #8a63d2;
            color: white;
            margin-left: auto;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="menu-toggle"></div>
        <div class="navbar-title">Delivery Partner</div>
        <div class="nav-item half-rounded" data-page="profile">
            <img src="<?php echo isset($partner['profile_pic']) ? $partner['profile_pic'] : 'https://via.placeholder.com/40'; ?>" alt="Profile Photo" class="profile-photo">
        </div>
    </div>

    <div class="container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php 
                $initials = '';
                if (isset($partner['name'])) {
                    $names = explode(' ', $partner['name']);
                    foreach ($names as $n) {
                        $initials .= strtoupper(substr($n, 0, 1));
                        if (strlen($initials) >= 2) break;
                    }
                }
                echo $initials ?: 'DP';
                ?>
            </div>
            <div class="profile-name"><?php echo isset($partner['name']) ? htmlspecialchars($partner['name']) : 'Delivery Partner'; ?></div>
            <div style="color: #8a63d2; font-size: 0.9rem; margin-bottom: 16px;">
                <?php echo isset($partner['status']) && $partner['status'] === 'Accepted' ? 'Verified Delivery Executive' : 'Delivery Executive'; ?>
            </div>
            <div style="display: flex; justify-content: space-around; margin-bottom: 20px;">
                <div style="text-align: center;">
                    <div style="font-weight: 600; color: #8a63d2; font-size: 1.2rem;"><?php echo $rating; ?></div>
                    <div style="font-size: 0.8rem; color: #7d7d7d;">Rating</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-weight: 600; color: #8a63d2; font-size: 1.2rem;"><?php echo isset($partner['total_order']) ? $partner['total_order'] : '0'; ?></div>
                    <div style="font-size: 0.8rem; color: #7d7d7d;">Deliveries</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-weight: 600; color: #8a63d2; font-size: 1.2rem;">₹<?php echo number_format($total_earned, 2); ?></div>
                    <div style="font-size: 0.8rem; color: #7d7d7d;">Total Earned</div>
                </div>
            </div>
        </div>
        
        <div class="section-title">Account Information</div>
        <div class="card">
            <div class="profile-info-item">
                <div style="color: #7d7d7d;">Full Name</div>
                <div style="font-weight: 500; color: #5e3a9e;"><?php echo isset($partner['name']) ? htmlspecialchars($partner['name']) : 'Not provided'; ?></div>
            </div>
            <div class="profile-info-item">
                <div style="color: #7d7d7d;">Phone</div>
                <div style="font-weight: 500; color: #5e3a9e;">+91 <?php echo isset($partner['phone']) ? htmlspecialchars($partner['phone']) : 'Not provided'; ?></div>
            </div>
            <div class="profile-info-item">
                <div style="color: #7d7d7d;">Email</div>
                <div style="font-weight: 500; color: #5e3a9e;"><?php echo isset($partner['email']) ? htmlspecialchars($partner['email']) : 'Not provided'; ?></div>
            </div>
            <div class="profile-info-item" style="border-bottom: none;">
                <div style="color: #7d7d7d;">Account Status</div>
                <div style="font-weight: 500; color: #5e3a9e;"><?php echo isset($partner['status']) ? htmlspecialchars($partner['status']) : 'Pending'; ?></div>
            </div>
        </div>
        
        <button class="btn btn-primary" style="margin-top: 3px;">Edit Profile</button>
        <button class="btn btn-outline" style="margin-top: 12px;">Logout</button>
        
        <!-- Chat Support Section -->
        <div class="section-title">Support</div>
        <div class="chat-support">
            <div class="chat-header">
                <i class="fas fa-headset"></i>
                <h3>Chat with Support</h3>
            </div>
            <div class="chat-messages">
                <div class="message received">
                    Hello! How can we help you today?
                </div>
                <div class="message sent">
                    I have a question about my earnings
                </div>
            </div>
            <div class="chat-input">
                <input type="text" placeholder="Type your message...">
                <button><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="dashboard.html" class="nav-item">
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

    <script>
        // Simple chat functionality
        document.querySelector('.chat-input button').addEventListener('click', function() {
            const input = document.querySelector('.chat-input input');
            const message = input.value.trim();
            
            if (message) {
                const chatMessages = document.querySelector('.chat-messages');
                const newMessage = document.createElement('div');
                newMessage.className = 'message sent';
                newMessage.textContent = message;
                chatMessages.appendChild(newMessage);
                input.value = '';
                
                // Scroll to bottom
                chatMessages.scrollTop = chatMessages.scrollHeight;
                
                // Simulate reply after 1 second
                setTimeout(function() {
                    const reply = document.createElement('div');
                    reply.className = 'message received';
                    reply.textContent = 'Thanks for your message. Our support team will get back to you soon.';
                    chatMessages.appendChild(reply);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 1000);
            }
        });
        
        // Also send message when pressing Enter
        document.querySelector('.chat-input input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('.chat-input button').click();
            }
        });
    </script>
</body>
</html>