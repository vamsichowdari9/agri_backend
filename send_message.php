<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $sender_id = $data['sender_id'] ?? '';
    $receiver_id = $data['receiver_id'] ?? '';
    $message = $data['message'] ?? '';

    if (empty($sender_id) || empty($receiver_id) || empty($message)) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit();
    }

    try {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$sender_id, $receiver_id, $message]);

        echo json_encode(["status" => "success", "message" => "Message sent"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
