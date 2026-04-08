<?php
header("Content-Type: application/json");
require_once "db_config.php";

$owner_id = $_GET["owner_id"] ?? "";

if (empty($owner_id)) {
    echo json_encode(["status" => "error", "message" => "Missing owner_id"]);
    exit();
}

try {
    $stmt = $conn->prepare("SELECT id, owner_id as shop_id, name, category, price, is_available, image_url FROM products WHERE owner_id = ?");
    $stmt->execute([$owner_id]);
    $products = $stmt->fetchAll();

    echo json_encode(["status" => "success", "products" => $products]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
