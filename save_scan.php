<?php
header("Content-Type: application/json");
require_once 'db_config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['user_id'], $data['plant_name'], $data['disease_name'], $data['confidence'], $data['image_url'])) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit();
}

$image_url_payload = $data['image_url'];

// Handle Base64 Image Upload
if (preg_match('/^data:image\/(\w+);base64,/', $image_url_payload, $type)) {
    $data_base64 = substr($image_url_payload, strpos($image_url_payload, ',') + 1);
    $type = strtolower($type[1]); // jpg, png, etc.
    
    if (!in_array($type, [ 'jpg', 'jpeg', 'png', 'gif' ])) {
        echo json_encode(["status" => "error", "message" => "Invalid image type"]);
        exit();
    }
    
    $decoded_image = base64_decode($data_base64);
    if ($decoded_image === false) {
        echo json_encode(["status" => "error", "message" => "Base64 decode failed"]);
        exit();
    }
    
    // Directory mapping natively inside PHP to bypass system shell access constraints
    $upload_dir = 'uploads/scans/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_name = uniqid('scan_') . '.' . $type;
    $file_path = $upload_dir . $file_name;
    
    file_put_contents($file_path, $decoded_image);
    
    $image_url_payload = $file_path;
}

try {
    $stmt = $conn->prepare("INSERT INTO scans (user_id, plant_name, disease_name, confidence, description, cure, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['user_id'],
        $data['plant_name'],
        $data['disease_name'],
        $data['confidence'],
        $data['description'] ?? null,
        $data['cure'] ?? null,
        $image_url_payload
    ]);
    echo json_encode(["status" => "success", "message" => "Scan saved successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
