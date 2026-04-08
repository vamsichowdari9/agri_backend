<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Missing user_id"]);
    exit();
}

$user_id = $data['user_id'];
$full_name = $data['full_name'] ?? null;
$state = $data['state'] ?? null;
$district = $data['district'] ?? null;
$village = $data['village'] ?? null;
$profile_pic_url = $data['profile_pic_url'] ?? null;

try {
    $updates = [];
    $params = [];

    if ($full_name !== null) {
        $updates[] = "full_name = ?";
        $params[] = $full_name;
    }
    if ($state !== null) {
        $updates[] = "state = ?";
        $params[] = $state;
    }
    if ($district !== null) {
        $updates[] = "district = ?";
        $params[] = $district;
    }
    if ($village !== null) {
        $updates[] = "village = ?";
        $params[] = $village;
    }
    if ($profile_pic_url !== null) {
        $updates[] = "profile_pic_url = ?";
        $params[] = $profile_pic_url;
    }

    if (empty($updates)) {
        echo json_encode(["status" => "error", "message" => "No fields provided to update"]);
        exit();
    }

    $params[] = $user_id;
    $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
