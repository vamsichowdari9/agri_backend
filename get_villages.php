<?php
header("Content-Type: application/json");
require_once 'db_config.php';

try {
    $stmt = $conn->query("SELECT DISTINCT village FROM shops ORDER BY village ASC");
    $villages = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode(["status" => "success", "villages" => $villages]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
