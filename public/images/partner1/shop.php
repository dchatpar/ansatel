<?php
session_start();

// Database configurations
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'u362391755_p_shop');
define('DB_PASSWORD', 'Partner@@@123');
define('DB_NAME', 'u362391755_p_shop');
define('TRANSACTIONS_DB', 'u362391755_transactions');
define('TRANSACTIONS_USERNAME', 'u362391755_transactions');

// Partner ID - would normally come from session
$partner_id = 'vansh1'; // In production, get this from authenticated session

// Create connections
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
$transactions_conn = new mysqli(DB_SERVER, TRANSACTIONS_USERNAME, DB_PASSWORD, TRANSACTIONS_DB);

// Check connections
if ($conn->connect_error || $transactions_conn->connect_error) {
    die("Connection failed: " . ($conn->connect_error ?: $transactions_conn->connect_error));
}

// Initialize variables
$products = [];
$categories = [];
$filter = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$chat_messages = [];
$user_message = '';
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$order_message = '';
$partner_balance = 0;

// Get partner's current balance
$balance_sql = "SELECT balance FROM vansh1 ORDER BY id DESC LIMIT 1";
$balance_result = $transactions_conn->query($balance_sql);
if ($balance_result->num_rows > 0) {
    $balance_row = $balance_result->fetch_assoc();
    $partner_balance = $balance_row['balance'];
}

// Bot responses
$bot_responses = [
    'hello' => 'Hello! How can I help you today?',
    'hi' => 'Hi there! What can I do for you?',
    'products' => 'We offer various beauty products. You can filter them by category using the menu.',
    'price' => 'Product prices vary. Please check individual product pages for details.',
    'delivery' => 'We offer standard delivery within 3-5 business days.',
    'payment' => 'We accept all major credit cards, PayPal, and cash on delivery.',
    'default' => "I'm sorry, I didn't understand that. Could you please ask about our products, prices, delivery, or payment methods?"
];

// Process add to cart action - FIXED to prevent duplicate adds on refresh
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']) ?: 1;
    
    // Check if this is a fresh submission (not a page refresh)
    if (!isset($_SESSION['last_added_product']) || $_SESSION['last_added_product'] != $product_id) {
        // Get product details
        $sql = "SELECT * FROM products WHERE id = $product_id";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            
            // Add to cart or update quantity
            if (isset($cart[$product_id])) {
                $cart[$product_id]['quantity'] += $quantity;
            } else {
                $cart[$product_id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image_url'],
                    'quantity' => $quantity
                ];
            }
            
            $_SESSION['cart'] = $cart;
            $_SESSION['last_added_product'] = $product_id; // Store last added product
            $order_message = "Added {$product['name']} to cart!";
        }
    }
}

// Process checkout action with balance deduction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!empty($cart)) {
        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Check if partner has sufficient balance
        if ($partner_balance >= $total) {
            // Start transaction
            $conn->begin_transaction();
            $transactions_conn->begin_transaction();
            
            try {
                // Create order record
                $order_date = date('Y-m-d H:i:s');
                $sql = "INSERT INTO orders (partner_id, order_date, total_amount, status) 
                        VALUES ('$partner_id', '$order_date', $total, 'pending')";
                
                if ($conn->query($sql)) {
                    $order_id = $conn->insert_id;
                    
                    // Add order items
                    foreach ($cart as $item) {
                        $product_id = $item['id'];
                        $quantity = $item['quantity'];
                        $price = $item['price'];
                        
                        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
                                VALUES ($order_id, $product_id, $quantity, $price)";
                        $conn->query($sql);
                    }
                    
                    // Deduct from partner's balance
                    $new_balance = $partner_balance - $total;
                    $txn_note = "Purchase for order #$order_id";
                    
                    $sql = "INSERT INTO vansh1 (balance, txn_type, txn_amount, txn_note, txn_status, txn_time)
                            VALUES (?, 'debit', ?, ?, 'completed', NOW())";
                    $stmt = $transactions_conn->prepare($sql);
                    $stmt->bind_param("dds", $new_balance, $total, $txn_note);
                    
                    if ($stmt->execute()) {
                        // Commit both transactions
                        $conn->commit();
                        $transactions_conn->commit();
                        
                        // Clear cart
                        $_SESSION['cart'] = [];
                        $cart = [];
                        unset($_SESSION['last_added_product']);
                        
                        // Update local balance
                        $partner_balance = $new_balance;
                        
                        $order_message = "Order #$order_id placed successfully! Total: ₹" . number_format($total, 2);
                    } else {
                        throw new Exception("Error updating balance: " . $transactions_conn->error);
                    }
                } else {
                    throw new Exception("Error creating order: " . $conn->error);
                }
            } catch (Exception $e) {
                // Rollback both transactions on error
                $conn->rollback();
                $transactions_conn->rollback();
                $order_message = "Error processing order: " . $e->getMessage();
            }
        } else {
            $order_message = "Insufficient balance for this purchase. Your balance: ₹" . number_format($partner_balance, 2);
        }
    }
}

// Process remove from cart action
if (isset($_GET['remove_from_cart'])) {
    $product_id = intval($_GET['remove_from_cart']);
    if (isset($cart[$product_id])) {
        unset($cart[$product_id]);
        $_SESSION['cart'] = $cart;
    }
}

// Process chat message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['chat_message'])) {
    $user_message = strtolower(trim($_POST['chat_message']));
    
    if (!empty($user_message)) {
        $_SESSION['chat_messages'][] = ['sender' => 'user', 'message' => $user_message];
        
        $response = $bot_responses['default'];
        foreach ($bot_responses as $key => $value) {
            if (strpos($user_message, $key) !== false) {
                $response = $value;
                break;
            }
        }
        
        $_SESSION['chat_messages'][] = ['sender' => 'bot', 'message' => $response];
    }
    
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Get all product categories
$category_sql = "SELECT DISTINCT category FROM products";
$category_result = $conn->query($category_sql);
if ($category_result->num_rows > 0) {
    while($row = $category_result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

// Get products based on filter and search
$product_sql = "SELECT * FROM products WHERE 1=1";
if (!empty($filter)) {
    $product_sql .= " AND category = '" . $conn->real_escape_string($filter) . "'";
}
if (!empty($search)) {
    $product_sql .= " AND (name LIKE '%" . $conn->real_escape_string($search) . "%' OR description LIKE '%" . $conn->real_escape_string($search) . "%')";
}
$product_sql .= " ORDER BY name";
$product_result = $conn->query($product_sql);
if ($product_result->num_rows > 0) {
    while($row = $product_result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Get chat history from session
if (isset($_SESSION['chat_messages'])) {
    $chat_messages = $_SESSION['chat_messages'];
}

$conn->close();
$transactions_conn->close();
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Beauty Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!--<link rel="stylesheet" href="css/styles.css">-->
    <style>
        :root {
            --primary-color: #8a63d2;
            --secondary-color: #ff8e8e;
            --accent-color: #ffb3b3;
            --dark-color: #333;
            --light-color: #fff9f9;
            --text-color: #444;
            --border-radius: 12px;
            --box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        /* Navbar */
        .navbar {
            background-color: var(--light-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            margin: 0 10px;
            transition: var(--transition);
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color);
        }
        
        /* Main Content */
        .container {
            /*padding-top: 1px;*/
            /*padding-bottom: 1px;*/
        }
        
        /* Search and Filter */
        .search-box {
            position: relative;
            outline: none;
        }
        
        .search-box input {
            padding-left: 40px;
            /*border-radius: var(--border-radius);*/
            border: 1px solid;
            outline-color: #8a63d2;
            height: 50px;
        }
        
         .form-control:focus {
          outline: none;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 15px;
            outline: none;
            color: var(--primary-color);
        }
        
        .category-filter {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--box-shadow);
        }
        
        .filter-btn {
            border: 1px solid #eee;
            border-radius: 8px;
            margin: 5px;
            transition: var(--transition);
        }
        
        .filter-btn:hover, .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        /* Product Cards */
        .product-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .product-img-container {
            position: relative;
            overflow: hidden;
            height: 220px;
        }
        
        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .product-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        .product-desc {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }
        
        .product-price {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.2rem;
        }
        
        .add-to-cart-btn {
            background: var(--primary-color);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .add-to-cart-btn:hover {
            background: var(--secondary-color);
            transform: scale(1.1);
        }
        
        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            /*box-shadow: -5px 0 15px rgba(0,0,0,0.1);*/
            transition: right 0.3s ease-out;
            z-index: 1050;
            padding: 25px;
            overflow-y: auto;
        }
        
        .cart-sidebar.open {
            right: 0;
        }
        
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }
        
        .cart-overlay.open {
            opacity: 1;
            visibility: visible;
        }
        
        .cart-item {
            display: flex;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }
        
        .cart-item-details {
            flex-grow: 1;
        }
        
        .cart-item-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .cart-item-price {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .remove-item-btn {
            color: #ff6b6b;
            background: none;
            border: none;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .cart-summary {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .total-row {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 20px 0;
        }
        
        .checkout-btn {
            width: 100%;
            background: var(--primary-color);
            border: none;
            padding: 12px;
            border-radius: var(--border-radius);
            color: white;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .checkout-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        /* Chat Support */
        .chat-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 350px;
            z-index: 1000;
        }
        
        .chat-toggle {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: var(--transition);
            z-index: 1001;
        }
        
        .chat-toggle:hover {
            background: var(--secondary-color);
            transform: scale(1.1);
        }
        
        .chat-box {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            display: none;
            flex-direction: column;
            height: 450px;
            overflow: hidden;
        }
        
        .chat-header {
            background: var(--primary-color);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }
        
        .close-chat-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        .chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f9f9f9;
        }
        
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 18px;
            max-width: 80%;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .user-message {
            background: var(--primary-color);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 5px;
        }
        
        .bot-message {
            background: white;
            color: var(--text-color);
            margin-right: auto;
            border-bottom-left-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .chat-input {
            display: flex;
            padding: 15px;
            background: white;
            border-top: 1px solid #eee;
        }
        
        .chat-input input {
            flex-grow: 1;
            border: 1px solid #eee;
            border-radius: 20px;
            padding: 10px 15px;
            outline: none;
        }
        
        .chat-input button {
            background: var(--primary-color);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 10px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .chat-input button:hover {
            background: var(--secondary-color);
        }
        
        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .cart-sidebar {
                width:80%;
                right: -90%;
            }
            
            .chat-container {
                width: 300px;
                right: 15px;
                bottom: 15px;
            }
            
            .product-img-container {
                height: 180px;
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .product-card {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        /* Delay animations for grid effect */
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }
        .product-card:nth-child(5) { animation-delay: 0.5s; }
        .product-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-spa me-2"></i>Partner Beauty
            </a>
            <button id="cartToggle" class="btn nav-link position-relative">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <!--<?php echo count($cart); ?>-->
                            </span>
            </button>
            
            <div class="d-flex align-items-center">
                <div class="me-3" style="font-weight: 500; color: #5e3a9e;">
                    Balance: ₹<?php echo number_format($partner_balance, 2); ?>
                </div>
               
               
            </div>
           
        </div>
    </nav>

    <div class="container mb-5">
        <?php if ($order_message): ?>
            <div class="alert alert-<?php echo strpos($order_message, 'successfully') !== false ? 'success' : 'danger'; ?> alert-dismissible fade show">
                <?php echo $order_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Search and Filter -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <form method="GET">
                        <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="category-filter">
                    <div class="d-flex flex-wrap align-items-center">
                        <span class="me-2 fw-500">Filter by:</span>
                        <a href="?" class="btn btn-sm filter-btn me-2 mb-2 <?php echo empty($filter) ? 'active' : ''; ?>">All</a>
                        <?php foreach ($categories as $category): ?>
                            <a href="?category=<?php echo urlencode($category); ?>" class="btn btn-sm filter-btn me-2 mb-2 <?php echo $filter === $category ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row">
            <?php if (empty($products)): ?>
                <div class="col-12 empty-state">
                    <i class="fas fa-box-open"></i>
                    <h4 class="mb-3">No products found</h4>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <a href="?" class="btn btn-outline-primary">Reset Filters</a>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="<?php echo htmlspecialchars($product['image_url'] ?: 'https://via.placeholder.com/300'); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-img">
                                <span class="product-badge"><?php echo htmlspecialchars($product['category']); ?></span>
                            </div>
                            <div class="product-body">
                                <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="product-footer">
                                    <span class="product-price">₹<?php echo number_format($product['price'], 2); ?></span>
                                    <form method="POST">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <div class="input-group" style="width: 140px;">
                                            <input type="number" name="quantity" class="form-control" value="1" min="1">
                                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div id="cartOverlay" class="cart-overlay"></div>
    <div id="cartSidebar" class="cart-sidebar">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-shopping-cart me-2"></i>Your Cart</h4>
            <button id="closeCart" class="close-chat-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <?php if (empty($cart)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-basket"></i>
                <h5 class="mb-3">Your cart is empty</h5>
                <button id="closeCartBtn" class="btn btn-primary">Continue Shopping</button>
            </div>
        <?php else: ?>
            <div class="cart-items mb-4">
                <?php 
                $subtotal = 0;
                foreach ($cart as $item): 
                    $item_total = $item['price'] * $item['quantity'];
                    $subtotal += $item_total;
                ?>
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image'] ?: 'https://via.placeholder.com/100'); ?>" 
                             class="cart-item-img" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="cart-item-details">
                            <h6 class="cart-item-title"><?php echo htmlspecialchars($item['name']); ?></h6>
                            <p class="cart-item-price">₹<?php echo number_format($item['price'], 2); ?> × <?php echo $item['quantity']; ?></p>
                            <p class="mb-0"><strong>₹<?php echo number_format($item_total, 2); ?></strong></p>
                        </div>
                        <a href="?remove_from_cart=<?php echo $item['id']; ?>" class="remove-item-btn">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>₹<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>FREE</span>
                </div>
                <div class="summary-row total-row">
                    <span>Total:</span>
                    <span>₹<?php echo number_format($subtotal, 2); ?></span>
                </div>
                
                <form method="POST" class="mt-4">
                    <button type="submit" name="checkout" class="checkout-btn">
                        <i class="fas fa-credit-card me-2"></i> Proceed to Checkout
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    
    
      <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
            <div class="nav-label">Dashboard</div>
        </a>
        <a href="order_history.php" class="nav-item">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cart toggle functionality
        const cartToggle = document.getElementById('cartToggle');
        const cartSidebar = document.getElementById('cartSidebar');
        const cartOverlay = document.getElementById('cartOverlay');
        const closeCart = document.getElementById('closeCart');
        const closeCartBtn = document.getElementById('closeCartBtn');
        
        cartToggle.addEventListener('click', () => {
            cartSidebar.classList.add('open');
            cartOverlay.classList.add('open');
        });
        
        closeCart.addEventListener('click', () => {
            cartSidebar.classList.remove('open');
            cartOverlay.classList.remove('open');
        });
        
        if (closeCartBtn) {
            closeCartBtn.addEventListener('click', () => {
                cartSidebar.classList.remove('open');
                cartOverlay.classList.remove('open');
            });
        }
        
        cartOverlay.addEventListener('click', () => {
            cartSidebar.classList.remove('open');
            cartOverlay.classList.remove('open');
        });
        
        // Chat toggle functionality
        const chatToggle = document.getElementById('chatToggle');
        const chatBox = document.getElementById('chatBox');
        const closeChat = document.getElementById('closeChat');
        const chatMessages = document.querySelector('.chat-messages');
        
        chatToggle.addEventListener('click', () => {
            chatBox.style.display = chatBox.style.display === 'flex' ? 'none' : 'flex';
            if (chatBox.style.display === 'flex') {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });
        
        closeChat.addEventListener('click', () => {
            chatBox.style.display = 'none';
        });
        
        // Auto-scroll to bottom of chat
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
        // Additional script to prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
        
        
        // Additional script to prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
        
        // Clear the last added product marker when leaving the page
        window.addEventListener('beforeunload', function() {
            <?php unset($_SESSION['last_added_product']); ?>
        });
        
        // Clear the last added product marker when leaving the page
        window.addEventListener('beforeunload', function() {
            <?php unset($_SESSION['last_added_product']); ?>
        });
        // Add animation to elements when they come into view
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.product-card');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if (elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        };
        
        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll(); // Run once on page load
    </script>
</body>
</html>