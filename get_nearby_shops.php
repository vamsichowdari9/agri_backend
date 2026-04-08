<?php
header("Content-Type: application/json");
require_once 'db_config.php';

// get_nearby_shops.php
// Returns registered vendors from the database based on location filters.

$state = $_GET['state'] ?? null;
$district = $_GET['district'] ?? null;
$village = $_GET['village'] ?? null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

try {
    // Select vendors from the users table
    $sql = "SELECT id, full_name as name, district as location, phone_number as phone, village, district, state FROM users WHERE role = 'Vendor'";
    $params = [];

    if ($state) {
        $sql .= " AND state = ?";
        $params[] = $state;
    }
    if ($district) {
        $sql .= " AND district = ?";
        $params[] = $district;
    }
    if ($village) {
        $sql .= " AND village LIKE ?";
        $params[] = "%$village%";
    }

    $sql .= " ORDER BY id DESC LIMIT $limit";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $vendors = $stmt->fetchAll();

    // Map database fields to the Shop model expected by the frontend
    $shops = array_map(function($v) {
        return [
            "id" => "vendor_" . $v['id'],
            "name" => $v['name'],
            "location" => $v['location'],
            "phone" => $v['phone'],
            "productsAvailable" => "Registered Vendor",
            "village" => $v['village'] ?? "",
            "district" => $v['district'] ?? "",
            "state" => $v['state'] ?? "",
            "ownerName" => $v['name'],
            "address" => ($v['village'] ? $v['village'] . ", " : "") . $v['district'],
            "imageUri" => null, // We could add profile pic logic here later
            "products" => [],
            "isActive" => true
        ];
    }, $vendors);

    echo json_encode(["status" => "success", "shops" => $shops]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
