<?php
$host = "localhost";
$dbname_partner = "u362391755_partner"; // Existing partner database
$dbname_orders = "u362391755_orders_db"; // Orders database
$dbname_transactions = "u362391755_transactions"; // New transactions database
$username_partner = "u362391755_partner"; // Existing partner database
$username_orders = "u362391755_orders_db"; // Orders database
$username_transactions = "u362391755_transactions"; // 
$password = "Partner@@@123";

// Connection to partner database
$conn = new mysqli($host, $username_partner, $password, $dbname_partner);

// Connection to orders database
$conn_orders = new mysqli($host, $username_orders, $password, $dbname_orders);

// Connection to transactions database
$conn_transactions = new mysqli($host, $username_transactions, $password, $dbname_transactions);

if ($conn->connect_error) {
    die("Connection to partner database failed: " . $conn->connect_error);
}

if ($conn_orders->connect_error) {
    die("Connection to orders database failed: " . $conn_orders->connect_error);
}

if ($conn_transactions->connect_error) {
    die("Connection to transactions database failed: " . $conn_transactions->connect_error);
}
?>
