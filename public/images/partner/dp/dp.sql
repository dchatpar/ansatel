CREATE TABLE onboard (
    onboard_id INT AUTO_INCREMENT PRIMARY KEY,
  
    phone VARCHAR(15) NOT NULL,
    otp VARCHAR(6),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
);





CREATE TABLE partner_details (
    partner_details_id INT AUTO_INCREMENT PRIMARY KEY,
 
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    dob DATE,
    address1 VARCHAR(255),
    address2 VARCHAR(255),
    address3 VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    AADHAR VARCHAR(255) COMMENT 'AADHAR Card',
    PAN VARCHAR(255) COMMENT 'PAN Card',
    DLF VARCHAR(255) COMMENT 'Driving License Front (DLF)',
    DLB VARCHAR(255) COMMENT 'Driving License Back (DLB)',
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
);


CREATE TABLE orders (
    
    order_id VARCHAR(50) NOT NULL primary key,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    customer_address TEXT NOT NULL,
    order_items TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'accepted', 'completed') DEFAULT 'pending',
    accepted_by INT DEFAULT NULL, -- Delivery partner ID
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
);
-- <?= htmlspecialchars($_SESSION['phone']) ?>




