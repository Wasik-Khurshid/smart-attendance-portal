<?php
session_start();
require 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$user' AND role='professor'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($pass, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = 'professor';
            header("Location: prof_dashboard.php");
            exit;
        }
    }
    $error = "Invalid Credentials";
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Prof Login</title></head>
<body>
    <div class="container" style="max-width:400px;">
        <div class="card">
            <h3 class="text-center">Professor Login</h3>
            <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
            <form method="post">
                <label>Username</label>
                <input type="text" name="username" required>
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>