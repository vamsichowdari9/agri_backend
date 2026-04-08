<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$owner_id = $_GET['owner_id'] ?? '';

if (empty($owner_id)) {
    echo json_encode(["status" => "error", "message" => "Missing owner_id"]);
    exit();
}

try {
    $sql = "SELECT * FROM shops WHERE owner_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$owner_id]);
    $shop = $stmt->fetch();

    if ($shop) {
        echo json_encode(["status" => "success", "shop" => $shop]);
    } else {
        echo json_encode(["status" => "error", "message" => "Shop not found for this owner"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
