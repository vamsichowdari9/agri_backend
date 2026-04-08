<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$plant_name = $_GET['plant_name'] ?? null;

try {
    if ($plant_name) {
        $stmt = $conn->prepare("SELECT * FROM disease_info WHERE plant_name = ?");
        $stmt->execute([$plant_name]);
    } else {
        $stmt = $conn->query("SELECT * FROM disease_info");
    }
    $diseases = $stmt->fetchAll();

    echo json_encode(["status" => "success", "diseases" => $diseases]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
