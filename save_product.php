<?php
header("Content-Type: application/json");
require_once "db_config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["owner_id"]) || !isset($data["name"])) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$owner_id = (int)$data["owner_id"];
$name = $data["name"];
$category = $data["category"] ?? "";
$price = $data["price"] ?? "";
$is_available = isset($data["is_available"]) ? (int)$data["is_available"] : 1;
$image_url = $data["image_url"] ?? "";

try {
    // Check if product exists for this owner
    $stmt = $conn->prepare("SELECT id FROM products WHERE owner_id = ? AND name = ?");
    $stmt->execute([$owner_id, $name]);
    $existing = $stmt->fetch();

    if ($existing) {
        // Update
        $stmt = $conn->prepare("UPDATE products SET category = ?, price = ?, is_available = ?, image_url = ? WHERE owner_id = ? AND name = ?");
        $stmt->execute([$category, $price, $is_available, $image_url, $owner_id, $name]);
        echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO products (owner_id, name, category, price, is_available, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$owner_id, $name, $category, $price, $is_available, $image_url]);
        echo json_encode(["status" => "success", "message" => "Product added successfully"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
