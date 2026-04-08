<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $scan_id = $data['scan_id'] ?? '';

    if (empty($scan_id)) {
        echo json_encode(["status" => "error", "message" => "Missing scan_id"]);
        exit();
    }

    try {
        $stmt = $conn->prepare("DELETE FROM scans WHERE id = ?");
        $stmt->execute([$scan_id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "Scan history entry deleted successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Scan not found"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
