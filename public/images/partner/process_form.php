<?php
session_start();

// Verify the map token
if (!isset($_POST['map_token']) || $_POST['map_token'] !== $_SESSION['map_token']) {
    die('Invalid form submission');
}

// Process form data
$name = htmlspecialchars($_POST['name']);
$contact = htmlspecialchars($_POST['contact']);
$address1 = htmlspecialchars($_POST['address1']);
$address2 = htmlspecialchars($_POST['address2']);
$address3 = htmlspecialchars($_POST['address3']);
$latitude = floatval($_POST['latitude']);
$longitude = floatval($_POST['longitude']);

// Validate required fields
if (empty($name) || empty($contact) || empty($address1)) {
    die('Please fill in all required fields');
}

// Here you would typically save to database or process the data
// For demonstration, we'll just display it
echo "<h1>Form Submitted Successfully</h1>";
echo "<p><strong>Name:</strong> {$name}</p>";
echo "<p><strong>Contact:</strong> {$contact}</p>";
echo "<p><strong>Address 1:</strong> {$address1}</p>";
echo "<p><strong>Address 2:</strong> {$address2}</p>";
echo "<p><strong>Address 3:</strong> {$address3}</p>";
echo "<p><strong>Coordinates:</strong> {$latitude}, {$longitude}</p>";

// Clear the token after successful submission
unset($_SESSION['map_token']);
?>