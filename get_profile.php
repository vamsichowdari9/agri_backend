<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$user_id = $_GET['user_id'] ?? '';
$phone_number = $_GET['phone_number'] ?? '';

if (empty($user_id) && empty($phone_number)) {
    echo json_encode(["status" => "error", "message" => "Missing user_id or phone_number"]);
    exit();
}

try {
    if (!empty($user_id)) {
        $stmt = $conn->prepare("SELECT id, phone_number, full_name, role, state, district, village, profile_pic_url, created_at FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $conn->prepare("SELECT id, phone_number, full_name, role, state, district, village, profile_pic_url, created_at FROM users WHERE phone_number = ?");
        $stmt->execute([$phone_number]);
    }
    
    $user = $stmt->fetch();

    if ($user) {
        echo json_encode(["status" => "success", "user" => $user]);
    } else {
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
