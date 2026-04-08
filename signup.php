<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['phone_number'], $data['password'], $data['full_name'], $data['role'])) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit();
}

$phone = $data['phone_number'];
$pass = password_hash($data['password'], PASSWORD_DEFAULT);
$name = $data['full_name'];
$role = $data['role'];
$state = $data['state'] ?? null;
$district = $data['district'] ?? null;
$village = $data['village'] ?? null;

try {
    $stmt = $conn->prepare("INSERT INTO users (phone_number, password, full_name, role, state, district, village) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$phone, $pass, $name, $role, $state, $district, $village]);
    echo json_encode(["status" => "success", "message" => "User registered successfully"]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // Duplicate entry
        echo json_encode(["status" => "error", "message" => "Phone number already registered"]);
    } else {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>
