<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $owner_id = $_POST['owner_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $village = $_POST['village'] ?? '';
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $image_url = $_POST['image_url'] ?? null;

    if (empty($owner_id) || empty($name) || empty($village) || empty($address) || empty($phone)) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit();
    }

    try {
        $sql = "INSERT INTO shops (owner_id, name, village, address, phone, image_url) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$owner_id, $name, $village, $address, $phone, $image_url]);

        echo json_encode(["status" => "success", "message" => "Shop registered successfully", "shop_id" => $conn->lastInsertId()]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
