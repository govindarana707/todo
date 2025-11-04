<?php
require 'config.php';
session_start();
$user_id = 1; // replace with $_SESSION['user_id'] after login
$action = $_GET['action'] ?? '';

header('Content-Type: application/json');

if($action == 'fetch') {
    $sql = "SELECT t.id, t.title, t.priority, t.due, t.started, t.completed, t.subject_id, s.name as subject 
            FROM tasks t 
            JOIN subjects s ON t.subject_id=s.id 
            WHERE t.user_id=$user_id 
            ORDER BY t.due ASC";
    $res = mysqli_query($conn, $sql);
    $tasks = [];
    while($row = mysqli_fetch_assoc($res)) $tasks[] = $row;
    echo json_encode($tasks);
}

if($action == 'add') {
    $data = json_decode(file_get_contents("php://input"), true);
    $title = mysqli_real_escape_string($conn, $data['title']);
    $priority = mysqli_real_escape_string($conn, $data['priority']);
    $subject_id = (int)$data['subject_id'];
    $due = mysqli_real_escape_string($conn, $data['due']);
    $sql = "INSERT INTO tasks(user_id, subject_id, title, priority, due) VALUES($user_id, $subject_id, '$title', '$priority', '$due')";
    mysqli_query($conn, $sql);
    echo json_encode(['status'=>true]);
}

if($action == 'update') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = (int)$data['id'];
    $title = mysqli_real_escape_string($conn, $data['title']);
    $priority = mysqli_real_escape_string($conn, $data['priority']);
    $due = mysqli_real_escape_string($conn, $data['due']);
    $started = $data['started'] ? 1 : 0;
    $completed = $data['completed'] ? 1 : 0;
    $sql = "UPDATE tasks SET title='$title', priority='$priority', due='$due', started=$started, completed=$completed WHERE id=$id AND user_id=$user_id";
    mysqli_query($conn, $sql);
    echo json_encode(['status'=>true]);
}

if($action == 'delete') {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM tasks WHERE id=$id AND user_id=$user_id";
    mysqli_query($conn, $sql);
    echo json_encode(['status'=>true]);
}
?>
