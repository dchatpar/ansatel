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

    // Step 0: Check if order is already accepted
    $conn_orders->select_db("u362391755_orders_db");

    $checkAccept = $conn_orders->prepare("SELECT id FROM accepted_orders WHERE order_id = ?");
    $checkAccept->bind_param("s", $order_id);
    $checkAccept->execute();
    $acceptResult = $checkAccept->get_result();

    if ($acceptResult && $acceptResult->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Order already accepted or timed out.']);
        exit();
    }

    // Step 1: Get partner details
    $stmt = $conn->prepare("SELECT partner_details_id, email FROM partner_details WHERE phone = ?");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit();
    }

    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $partner = $result->fetch_assoc();
        $partner_details_id = $partner['partner_details_id'];
        $email = $partner['email'];

        $emailUsername = explode('@', $email)[0];
        $tableName = strtolower(preg_replace("/[^a-zA-Z0-9_]/", "", $emailUsername));

        $status = 'accepted';

        // Step 2: Update partner-specific table
        $checkStmt = $conn_orders->prepare("SELECT id FROM `$tableName` WHERE order_id = ?");
        $checkStmt->bind_param("s", $order_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult && $checkResult->num_rows > 0) {
            $updateStmt = $conn_orders->prepare("UPDATE `$tableName` SET status = ? WHERE order_id = ?");
            $updateStmt->bind_param("ss", $status, $order_id);
            $updateSuccess = $updateStmt->execute();
        } else {
            $insertStmt = $conn_orders->prepare("INSERT INTO `$tableName` (order_id, status) VALUES (?, ?)");
            $insertStmt->bind_param("ss", $order_id, $status);
            $updateSuccess = $insertStmt->execute();
        }

        // Step 3: Insert into accepted_orders (now safe since already checked)
        if ($updateSuccess) {
            $insertAccept = $conn_orders->prepare("INSERT INTO accepted_orders (order_id, accepted_by) VALUES (?, ?)");
            $insertAccept->bind_param("si", $order_id, $partner_details_id);
            $insertAccept->execute();

            echo json_encode(['success' => true, 'message' => 'Order accepted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update partner table.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Partner not found.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
