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

try {
    $stmt = $conn->prepare("DELETE FROM products WHERE owner_id = ? AND name = ?");
    $stmt->execute([$owner_id, $name]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => "success", "message" => "Product deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Product not found"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
