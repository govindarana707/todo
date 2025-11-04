<?php
require 'config.php'; // $conn = mysqli_connect(...);

session_start();
// For demo, using user_id = 1. Replace with $_SESSION['user_id'] after login
$user_id = 1;

$action = $_GET['action'] ?? '';
header('Content-Type: application/json');

if($action == 'fetch'){
    $sql = "SELECT t.id, t.title, t.priority, t.due, t.started, t.completed, s.name as subject, s.id as subject_id
            FROM tasks t
            JOIN subjects s ON t.subject_id = s.id
            WHERE t.user_id = ?
            ORDER BY t.due ASC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tasks = [];
    while($row = mysqli_fetch_assoc($result)){
        $tasks[] = $row;
    }
    echo json_encode($tasks);
}

if($action == 'add'){
    $data = json_decode(file_get_contents("php://input"), true);
    $sql = "INSERT INTO tasks(user_id, subject_id, title, priority, due) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iisss", $user_id, $data['subject_id'], $data['title'], $data['priority'], $data['due']);
    mysqli_stmt_execute($stmt);
    echo json_encode(['status'=>true]);
}

if($action == 'update'){
    $data = json_decode(file_get_contents("php://input"), true);
    $sql = "UPDATE tasks SET title=?, priority=?, due=?, started=?, completed=?, subject_id=? WHERE id=? AND user_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssiiii", $data['title'], $data['priority'], $data['due'], $data['started'], $data['completed'], $data['subject_id'], $data['id'], $user_id);
    mysqli_stmt_execute($stmt);
    echo json_encode(['status'=>true]);
}

if($action == 'delete'){
    $id = $_GET['id'];
    $sql = "DELETE FROM tasks WHERE id=? AND user_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    mysqli_stmt_execute($stmt);
    echo json_encode(['status'=>true]);
}

// Fetch subjects
if($action == 'subjects'){
    $result = mysqli_query($conn, "SELECT * FROM subjects ORDER BY name ASC");
    $subjects = [];
    while($row = mysqli_fetch_assoc($result)){
        $subjects[] = $row;
    }
    echo json_encode($subjects);
}
?>
