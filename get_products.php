<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$shop_id = $_GET['shop_id'] ?? '';

if (empty($shop_id)) {
    echo json_encode(["status" => "error", "message" => "Missing shop_id"]);
    exit();
}

try {
    $sql = "SELECT * FROM products WHERE shop_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$shop_id]);
    $products = $stmt->fetchAll();

    echo json_encode(["status" => "success", "products" => $products]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
