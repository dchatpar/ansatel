<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? null;
    $phone = $_SESSION['phone'] ?? null;

    if (!$order_id || !$phone) {
        echo json_encode(['success' => false, 'message' => 'Missing order ID or unauthorized access.']);
        exit();
    }

    // Fetch partner details using phone
    $stmt = $conn->prepare("SELECT * FROM partner_details WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $partner = $result->fetch_assoc();
        $partner_details_id = $partner['partner_details_id'];
        $email = $partner['email'];

        // Generate dynamic table name from email username
        $emailUsername = explode('@', $email)[0];
        $tableName = strtolower(preg_replace("/[^a-zA-Z0-9_]/", "", $emailUsername));

        // Switch to orders_db
        $conn_orders->select_db("orders_db");

        $status = "Rejected";

        // Check if order already exists
        $checkStmt = $conn_orders->prepare("SELECT id FROM `$tableName` WHERE order_id = ?");
        $checkStmt->bind_param("s", $order_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult && $checkResult->num_rows > 0) {
            // Update existing order status
            $updateStmt = $conn_orders->prepare("UPDATE `$tableName` SET status = ? WHERE order_id = ?");
            $updateStmt->bind_param("ss", $status, $order_id);

            if ($updateStmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Order rejected successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update order status.']);
            }
        } else {
            // Insert new rejected order
            $insertStmt = $conn_orders->prepare("INSERT INTO `$tableName` (order_id, status) VALUES (?, ?)");
            $insertStmt->bind_param("ss", $order_id, $status);

            if ($insertStmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Order rejected and recorded.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to store rejected order.']);
            }
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Partner not found.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
