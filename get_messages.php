<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$user1 = $_GET['user1_id'] ?? null;
$user2 = $_GET['user2_id'] ?? null;

if (!$user1 || !$user2) {
    echo json_encode(["status" => "error", "message" => "Both user IDs are required"]);
    exit();
}

try {
    // Get messages between two users
    $stmt = $conn->prepare("SELECT * FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY created_at ASC");
    $stmt->execute([$user1, $user2, $user2, $user1]);
    $messages = $stmt->fetchAll();

    echo json_encode(["status" => "success", "messages" => $messages]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
