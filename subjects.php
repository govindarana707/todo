<?php
require 'config.php'; // Make sure this file has mysqli connection $conn

// Fetch subjects from database
$sql = "SELECT * FROM subjects ORDER BY name ASC";
$result = mysqli_query($conn, $sql);

$subjects = [];
if($result){
    while($row = mysqli_fetch_assoc($result)){
        $subjects[] = $row;
    }
}

// Send JSON response
header('Content-Type: application/json');
echo json_encode($subjects);
?>
