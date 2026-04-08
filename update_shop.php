<?php
header("Content-Type: application/json");
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!$data || !isset($data['shop_id'])) {
        echo json_encode(["status" => "error", "message" => "Missing shop_id"]);
        exit();
    }

    $shop_id = $data['shop_id'];
    $name = $data['name'] ?? null;
    $village = $data['village'] ?? null;
    $address = $data['address'] ?? null;
    $phone = $data['phone'] ?? null;
    $image_url = $data['image_url'] ?? null;

    try {
        $updates = [];
        $params = [];

        if ($name !== null) { $updates[] = "name = ?"; $params[] = $name; }
        if ($village !== null) { $updates[] = "village = ?"; $params[] = $village; }
        if ($address !== null) { $updates[] = "address = ?"; $params[] = $address; }
        if ($phone !== null) { $updates[] = "phone = ?"; $params[] = $phone; }
        if ($image_url !== null) { $updates[] = "image_url = ?"; $params[] = $image_url; }

        if (empty($updates)) {
            echo json_encode(["status" => "error", "message" => "No fields to update"]);
            exit();
        }

        $params[] = $shop_id;
        $sql = "UPDATE shops SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        echo json_encode(["status" => "success", "message" => "Shop updated successfully"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
