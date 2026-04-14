<?php
header("Content-Type: application/json");

// Sample "database"
$users = [
    1 => ["name" => "Jayson", "email" => "Canlas@example.com", "age" => 23],
    2 => ["name" => "Amir", "email" => "Carumba@example.com", "age" => 30],
    3 => ["name" => "Christine", "email" => "Acla@example.com", "age" => 21]
];

// Get ID from request
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Check if user exists
if (array_key_exists($id, $users)) {
    echo json_encode($users[$id]);
} else {
    echo json_encode(["error" => "User not found"]);
}
?>