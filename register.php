<?php
require 'config.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users(username, password) VALUES(?,?)");
    if($stmt->execute([$username, $password])){
        header("Location: login.php");
    } else {
        echo "Error registering user!";
    }
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required/>
    <input type="password" name="password" placeholder="Password" required/>
    <button type="submit">Register</button>
</form>
