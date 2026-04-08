<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$query = $_GET['q'] ?? '';
$village = $_GET['village'] ?? '';

try {
    $sql = "SELECT s.*, u.full_name as owner_name FROM shops s JOIN users u ON s.owner_id = u.id";
    $params = [];

    if (!empty($query) || !empty($village)) {
        $sql .= " WHERE";
        $conditions = [];
        if (!empty($query)) {
            $conditions[] = " (s.name LIKE ? OR s.village LIKE ?)";
            $params[] = "%$query%";
            $params[] = "%$query%";
        }
        if (!empty($village) && $village != "Filter by Village") {
            $conditions[] = " s.village = ?";
            $params[] = $village;
        }
        $sql .= implode(" AND", $conditions);
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $shops = $stmt->fetchAll();

    echo json_encode(["status" => "success", "shops" => $shops]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
