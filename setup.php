<?php
$servername = "localhost";
$username = "root";
$password = "";

// 1. Connect to MySQL Server
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 2. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS sms_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// 3. Select Database
$conn->select_db("sms_db");

// 4. Create Users Table
$users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL, 
    full_name VARCHAR(100) NOT NULL,
    branch VARCHAR(50),
    semester VARCHAR(20)
)";
$conn->query($users);

// 5. Create Subjects Table
$subjects = "CREATE TABLE IF NOT EXISTS subjects (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prof_id INT(6),
    subject_name VARCHAR(100) NOT NULL,
    branch VARCHAR(50),
    semester VARCHAR(20)
)";
$conn->query($subjects);

// 6. Create Attendance Table
$attendance = "CREATE TABLE IF NOT EXISTS attendance (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT(6),
    subject_name VARCHAR(100),
    date DATE,
    status VARCHAR(10)
)";
$conn->query($attendance);

// 7. Create Default Admin (admin/admin123)
$pass = password_hash("admin123", PASSWORD_DEFAULT);
$check = "SELECT * FROM users WHERE username='admin'";
$res = $conn->query($check);
if($res->num_rows == 0){
    $sql_admin = "INSERT INTO users (username, password, role, full_name) VALUES ('admin', '$pass', 'admin', 'System Admin')";
    $conn->query($sql_admin);
    echo "Default Admin User Created (User: admin, Pass: admin123)<br>";
}

echo "<h3>Setup Complete! <a href='index.php'>Go to Home</a></h3>";
$conn->close();
?>