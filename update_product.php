<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $price = $_POST['price'] ?? null;
    $is_available = $_POST['is_available'] ?? null;
    $name = $_POST['name'] ?? null;
    $category = $_POST['category'] ?? null;

    if (empty($product_id)) {
        echo json_encode(["status" => "error", "message" => "Missing product_id"]);
        exit();
    }

    try {
        $updates = [];
        $params = [];

        if ($price !== null) {
            $updates[] = "price = ?";
            $params[] = $price;
        }
        if ($is_available !== null) {
            $updates[] = "is_available = ?";
            $params[] = $is_available;
        }
        if ($name !== null) {
            $updates[] = "name = ?";
            $params[] = $name;
        }
        if ($category !== null) {
            $updates[] = "category = ?";
            $params[] = $category;
        }

        if (empty($updates)) {
            echo json_encode(["status" => "error", "message" => "No fields provided to update"]);
            exit();
        }

        $params[] = $product_id;
        $sql = "UPDATE products SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
