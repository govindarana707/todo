<?php
declare(strict_types=1);

// --------------------- DATABASE CONFIG ---------------------
$servername = "localhost"; // Your MySQL server
$port = 3307;               // MySQL port
$username = "root";         // DB username
$password = "";             // DB password
$dbname   = "todo_app";   // Database name

// --------------------- CREATE CONNECTION ---------------------
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => "❌ Connection failed: " . $conn->connect_error
    ]);
    exit;
}
