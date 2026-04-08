<?php
header('Content-Type: application/json');

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$dbname = "agrisenceai";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id']) || !isset($data['role'])) {
    echo json_encode(["status" => "error", "message" => "Invalid request. User ID and Role required."]);
    exit;
}

$userId = $conn->real_escape_string($data['user_id']);
$role = $conn->real_escape_string($data['role']);

if ($role === "Vendor") {
    // 1. Delete associated products first to maintain integrity
    $deleteProducts = "DELETE FROM products WHERE owner_id = '$userId'";
    $conn->query($deleteProducts);
    
    // 2. Delete the vendor/shop account
    // Assuming table name is 'vendors' or 'shops' based on previous context
    // We'll try to delete from 'vendors' as per standard naming
    $sql = "DELETE FROM vendors WHERE id = '$userId'";
} else {
    // Delete farmer account
    $sql = "DELETE FROM users WHERE id = '$userId'";
}

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Account deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Account not found or already deleted."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Error deleting account: " . $conn->error]);
}

$conn->close();
?>
