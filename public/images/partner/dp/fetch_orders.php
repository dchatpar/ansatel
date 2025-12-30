<?php
include 'db.php';
session_start();

// Fetch pending orders
$query = "SELECT * FROM orders WHERE status = 'pending'";
$result = $conn->query($query);

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Return orders as JSON
header('Content-Type: application/json');
echo json_encode($orders);
?>