<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "User ID required"]);
    exit();
}

try {
    $stmt = $conn->prepare("SELECT * FROM scans WHERE user_id = ? ORDER BY scan_date DESC");
    $stmt->execute([$user_id]);
    $history = $stmt->fetchAll();

    echo json_encode(["status" => "success", "history" => $history]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
