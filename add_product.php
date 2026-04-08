<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shop_id = $_POST['shop_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $is_available = $_POST['is_available'] ?? 1;
    $image_url = $_POST['image_url'] ?? null;

    if (empty($shop_id) || empty($name) || empty($category) || empty($price)) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit();
    }

    try {
        $sql = "INSERT INTO products (shop_id, name, category, price, is_available, image_url) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$shop_id, $name, $category, $price, $is_available, $image_url]);

        echo json_encode(["status" => "success", "message" => "Product added successfully", "product_id" => $conn->lastInsertId()]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
