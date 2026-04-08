<?php
header("Content-Type: application/json");
require_once "db_config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data["phone_number"], $data["password"], $data["full_name"])) {
    echo json_encode(["status" => "error", "message" => "Invalid input: full_name, phone_number and password are required"]);
    exit();
}

$phone    = trim($data["phone_number"]);
$pass     = password_hash($data["password"], PASSWORD_DEFAULT);
$name     = trim($data["full_name"]);
$role     = "Farmer"; 
$state    = $data["state"] ?? null;
$district = $data["district"] ?? null;
$village  = $data["village"] ?? null;

try {
    $stmt = $conn->prepare("INSERT INTO users (phone_number, password, full_name, role, state, district, village) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$phone, $pass, $name, $role, $state, $district, $village]);
    $user_id = $conn->lastInsertId();
    
    echo json_encode([
        "status"  => "success",
        "message" => "Farmer registered successfully",
        "user_id" => (string)$user_id,
        "name"    => $name
    ]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(["status" => "error", "message" => "Phone number already registered. Please login."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
}
?>
