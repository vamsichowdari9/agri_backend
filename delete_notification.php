<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $notification_id = $data['notification_id'] ?? '';

    if (empty($notification_id)) {
        echo json_encode(["status" => "error", "message" => "Missing notification_id"]);
        exit();
    }

    try {
        $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ?");
        $stmt->execute([$notification_id]);

        echo json_encode(["status" => "success", "message" => "Notification deleted"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
