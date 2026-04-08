<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$category = $_GET['category'] ?? null;

try {
    if ($category) {
        $stmt = $conn->prepare("SELECT * FROM crop_advice WHERE category = ? ORDER BY created_at DESC");
        $stmt->execute([$category]);
    } else {
        $stmt = $conn->query("SELECT * FROM crop_advice ORDER BY created_at DESC");
    }
    $advice = $stmt->fetchAll();

    echo json_encode(["status" => "success", "advice" => $advice]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
