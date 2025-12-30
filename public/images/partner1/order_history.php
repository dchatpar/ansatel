<?php
session_start();
$partner_id = 'vansh1';

// Database connection
$conn = new mysqli("localhost", "u362391755_orders_db", "Partner@@@123", "u362391755_orders_db");

// Fetch all orders from partner's table
$orders = [];
if ($result = $conn->query("SELECT * FROM `$partner_id` ORDER BY created_at DESC")) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Orders History</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
     <!--<link rel="stylesheet" href="css/styles.css">-->
    <style>
        :root {
            --primary-color: #8a63d2;
            --delivery-color: #00b894;
            --pickup-color: #0984e3;
            --canceled-color: #d63031;
            --inprogress-color: #8a63d2;
            --text-dark: #2d3436;
            --text-medium: #636e72;
            --text-light: #b2bec3;
            --border-color: #dfe6e9;
            --bg-color: #f5f6fa;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            line-height: 1.5;
            padding: 0;
        }
        
        .container {
            max-width: 100%;
            padding: 16px;
            padding-bottom: 80px;
        }
        
        .header {
            background-color: #8a63d2;
            padding: 16px;
            position: sticky;
            color: white;
            top: 0;
            z-index: 10;
            /*box-shadow: 0 2px 4px rgba(0,0,0,0.05);*/
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 20px;
            font-weight: 600;
        }
        
        .filter-btn {
            background: none;
            border: none;
            color: var(--primary-color);
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .filter-btn i {
            font-size: 18px;
        }
        
        .filters {
            background-color: white;
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        .filter-section {
            margin-bottom: 16px;
        }
        
        .filter-section h2 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .filter-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .filter-chip {
            background-color: #f5f6fa;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 6px 12px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .filter-chip.active {
            background-color: #f0eeff;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .order-day {
            margin: 16px 0 8px 0;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-medium);
        }
        
        .order-card {
            background-color: white;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 8px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .order-time {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .order-type {
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
        }
        
        .order-type.delivery {
            color: var(--delivery-color);
        }
        
        .order-type.pickup {
            color: var(--pickup-color);
        }
        
        .order-type.canceled {
            color: var(--canceled-color);
        }
        
        .order-type.in_progress {
            color: var(--inprogress-color);
        }
        
        .customer-info {
            margin-bottom: 12px;
        }
        
        .customer-name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 4px;
        }
        
        .customer-address {
            font-size: 14px;
            color: var(--text-medium);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .order-details {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: var(--text-medium);
        }
        
        .detail-label {
            color: var(--text-light);
        }
        
        .action-btn {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .action-btn.in-progress {
            background-color: var(--inprogress-color);
            color: white;
        }
        
       
        .bottom-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: white;
    display: flex;
    justify-content: space-around;
    padding: 0px 0;
    z-index: 100;
    /*box-shadow: 0 -2px 10px rgba(0,0,0,0.1);*/
}
.nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    padding: 5px 10px;
    border-radius: 8px;
    transition: all 0.2s;
    text-decoration: none;
}
.nav-item.active {
    background-color: #f1eaff;
    width: 60px;
   height: 59px;
   
}
.nav-icon {
    font-size: 1.4rem;
    margin-bottom: 4px;
    color: #7d7d7d;
}
.nav-item.active .nav-icon {
    color: #8a63d2;
}
.nav-label {
    font-size: 0.7rem;
    color: #7d7d7d;
}
.nav-item.active .nav-label {
    color: #8a63d2;
    font-weight: 500;
   
   
}
        
        
        @media (min-width: 768px) {
            .container {
                max-width: 600px;
                margin: 0 auto;
                padding: 24px;
                padding-bottom: 80px;
            }
            
            .header {
                padding: 16px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Delivery History</h1>
        <button class="filter-btn">
            <i class="material-icons">filter_alt</i>
            Filters
        </button>
    </div>
    
    <div class="container">
        <div class="filters">
            <div class="filter-section">
                <h2>Delivery Type</h2>
                <div class="filter-options">
                    <div class="filter-chip active">
                        All Deliveries
                    </div>
                    <div class="filter-chip">
                        Pending
                    </div>
                    <div class="filter-chip">
                        Completed
                    </div>
                    <div class="filter-chip">
                        In Progress
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($orders)): ?>
            <?php 
            $current_date = '';
            foreach ($orders as $order): 
                $order_time = strtotime($order['created_at']);
                $date_display = date('j F, Y', $order_time);
                $time_display = date('g:i A', $order_time);
                
                // Show date header if new date
                if ($date_display != $current_date):
                    $current_date = $date_display;
            ?>
                <div class="order-day"><?= $current_date ?></div>
            <?php endif; ?>
            
            <div class="order-card">
                <div class="order-header">
                    <span class="order-time"><?= $time_display ?></span>
                    <span class="order-type <?= strtolower(str_replace(' ', '_', $order['status'])) ?>">
                        <?= ucfirst($order['status']) ?>
                    </span>
                </div>
                <div class="customer-info">
                    <div class="customer-name"><?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?></div>
                    <div class="customer-address">
                        <?= htmlspecialchars($order['address'] ?? 'Address not available') ?>
                    </div>
                </div>
                <div class="order-details">
                    <span class="detail-label">Order Details</span>
                    <span><?= htmlspecialchars($order['order_details'] ?? 'Delivery') ?></span>
                </div>
                <div class="order-details">
                    <span class="detail-label">Amount</span>
                    <span>₹<?= isset($order['total_amount']) ? number_format($order['total_amount'], 2) : '0.00' ?></span>
                </div>
                
                <?php if (strtolower($order['status']) === 'accepted'): ?>
                <button class="action-btn in-progress" onclick="window.location.href='order_details.php?order_id=<?= $order['order_id'] ?>'">
                    <i class="material-icons">directions_bike</i>
                    Order In Progress - Track Now
                </button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px;">
                <i class="material-icons" style="font-size: 48px; color: var(--text-light); margin-bottom: 16px;">assignment</i>
                <h3 style="color: var(--text-medium); margin-bottom: 16px;">No delivery orders found</h3>
                <button style="background-color: var(--primary-color); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 500;">
                    Refresh Orders
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="test1.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="order_history.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-box-open"></i></div>
            <div class="nav-label">Orders</div>
        </a>
        <a href="earnings.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-wallet"></i></div>
            <div class="nav-label">Earnings</div>
        </a>
        <a href="shop.php" class="nav-item">
            <div class="nav-icon"><i class="fas fa-store"></i></div>
            <div class="nav-label">Shop</div>
        </a>
    </div>

    <script>
        // Filter chip functionality
        document.querySelectorAll('.filter-chip').forEach(chip => {
            chip.addEventListener('click', () => {
                if (!chip.classList.contains('active')) {
                    document.querySelector('.filter-chip.active').classList.remove('active');
                    chip.classList.add('active');
                    
                    // Filter orders based on status
                    const filter = chip.textContent.toLowerCase().replace(' ', '_');
                    const orderCards = document.querySelectorAll('.order-card');
                    
                    orderCards.forEach(card => {
                        const status = card.querySelector('.order-type').textContent.toLowerCase().replace(' ', '_');
                        const shouldShow = 
                            filter === 'all_deliveries' || 
                            status.includes(filter);
                        
                        card.style.display = shouldShow ? 'block' : 'none';
                    });
                    
                    // Update date headers visibility
                    document.querySelectorAll('.order-day').forEach(header => {
                        const hasVisibleCards = Array.from(header.parentNode.children)
                            .some(el => el.classList.contains('order-card') && 
                                         el.style.display !== 'none' && 
                                         el.compareDocumentPosition(header) === Node.DOCUMENT_POSITION_FOLLOWING);
                        
                        header.style.display = hasVisibleCards ? 'block' : 'none';
                    });
                }
            });
        });
        
        // Filter button functionality
        document.querySelector('.filter-btn').addEventListener('click', () => {
            const filters = document.querySelector('.filters');
            filters.style.display = filters.style.display === 'none' ? 'block' : 'none';
        });
    </script>
</body>
</html>