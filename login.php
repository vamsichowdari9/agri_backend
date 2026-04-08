<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['phone_number'], $data['password'])) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit();
}

$phone = $data['phone_number'];
$pass = $data['password'];

try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE phone_number = ?");
    $stmt->execute([$phone]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        unset($user['password']); // Don't send password back
        echo json_encode(["status" => "success", "user" => $user]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid phone number or password"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
