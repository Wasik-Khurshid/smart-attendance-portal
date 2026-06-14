<?php
require 'db.php';

// 1. Create the real hash for "admin123"
$new_password = "admin123";
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// 2. Check if admin exists
$check_sql = "SELECT * FROM users WHERE username='admin'";
$result = $conn->query($check_sql);

if ($result->num_rows > 0) {
    // 3. Update existing admin
    $sql = "UPDATE users SET password='$hashed_password' WHERE username='admin'";
    if ($conn->query($sql) === TRUE) {
        echo "<h1>Success!</h1>";
        echo "<p>Admin password has been reset to: <b>admin123</b></p>";
        echo "<p>The encrypted hash is: $hashed_password</p>";
        echo "<a href='login_admin.php'>Click here to Login</a>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    // 4. Create admin if not exists
    $sql = "INSERT INTO users (username, password, role, full_name) 
            VALUES ('admin', '$hashed_password', 'admin', 'System Admin')";
    if ($conn->query($sql) === TRUE) {
        echo "<h1>Success!</h1>";
        echo "<p>Admin user created with password: <b>admin123</b></p>";
        echo "<a href='login_admin.php'>Click here to Login</a>";
    } else {
        echo "Error creating admin: " . $conn->error;
    }
}
?>