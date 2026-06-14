<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db.php';

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$msg = "";
$msg_color = "black";

// --- HANDLER 1: Add New User ---
if(isset($_POST['add_user'])){
    $fname = mysqli_real_escape_string($conn, $_POST['full_name']);
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $sem = mysqli_real_escape_string($conn, $_POST['semester']);

    $check = $conn->query("SELECT * FROM users WHERE username='$uname'");
    if($check->num_rows > 0){
        $msg = "Error: Username '$uname' already exists!";
        $msg_color = "#d62828"; // Red
    } else {
        $sql = "INSERT INTO users (full_name, username, password, role, branch, semester) 
                VALUES ('$fname', '$uname', '$pass', '$role', '$branch', '$sem')";
        if($conn->query($sql)) {
            $msg = "User '$uname' created successfully!";
            $msg_color = "#28a745"; // Green
        } else {
            $msg = "Database Error: " . $conn->error;
            $msg_color = "#d62828";
        }
    }
}

// --- HANDLER 2: Assign Subject ---
if(isset($_POST['assign_subject'])){
    $prof_id = $_POST['prof_id'];
    $sub_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $branch = mysqli_real_escape_string($conn, $_POST['sub_branch']);
    $sem = mysqli_real_escape_string($conn, $_POST['sub_sem']);

    $sql = "INSERT INTO subjects (prof_id, subject_name, branch, semester) 
            VALUES ('$prof_id', '$sub_name', '$branch', '$sem')";
    if($conn->query($sql)) {
        $msg = "Subject Assigned Successfully!";
        $msg_color = "#28a745";
    } else {
        $msg = "Error: " . $conn->error;
        $msg_color = "#d62828";
    }
}

// --- HANDLER 3: Reset Password ---
if(isset($_POST['reset_password'])){
    $target_user_id = $_POST['target_user_id'];
    $new_pass_plain = $_POST['new_pass'];
    
    if(!empty($target_user_id) && !empty($new_pass_plain)){
        $new_pass_hash = password_hash($new_pass_plain, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password='$new_pass_hash' WHERE id='$target_user_id'";
        
        if($conn->query($sql)){
            $msg = "Password changed successfully!";
            $msg_color = "#28a745";
        } else {
            $msg = "Update Failed: " . $conn->error;
            $msg_color = "#d62828";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .alert-box { padding: 15px; margin-bottom: 20px; border-radius: 5px; color: white; font-weight: bold; text-align: center; }
    </style>
</head>
<body>
    <header>
        <h1><img src="images/logo.png" alt="Logo"> Admin Dashboard</h1>
        <a href="logout.php">Logout</a>
    </header>

    <div class="container">
        
        <?php if($msg): ?>
            <div class="alert-box" style="background-color: <?php echo $msg_color; ?>;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>
        
        <div class="grid-3-admin">
            
            <div class="card">
                <h3>1. Add New User</h3>
                <form method="post">
                    <input type="text" name="full_name" placeholder="Full Name" required>
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <select name="role" required>
                        <option value="student">Student</option>
                        <option value="professor">Professor</option>
                    </select>
                    <input type="text" name="branch" placeholder="Branch (e.g. CSE)">
                    <input type="text" name="semester" placeholder="Semester (e.g. 5th)">
                    <button type="submit" name="add_user">Create User</button>
                </form>
            </div>

            <div class="card">
                <h3>2. Assign Subject</h3>
                <form method="post">
                    <label>Select Professor</label>
                    <select name="prof_id" required>
                        <option value="">-- Select Professor --</option>
                        <?php 
                        $prof_sql = "SELECT * FROM users WHERE role='professor' ORDER BY full_name ASC";
                        $prof_res = $conn->query($prof_sql);
                        if($prof_res->num_rows > 0){
                            while($p = $prof_res->fetch_assoc()){
                                echo "<option value='".$p['id']."'>".$p['full_name']."</option>";
                            }
                        }
                        ?>
                    </select>
                    <input type="text" name="subject_name" placeholder="Subject (e.g. DBMS)" required>
                    <input type="text" name="sub_branch" placeholder="Branch (e.g. CSE)" required>
                    <input type="text" name="sub_sem" placeholder="Semester (e.g. 5th)" required>
                    <button type="submit" name="assign_subject">Assign Subject</button>
                </form>
            </div>

            <div class="card" style="border-top: 5px solid #d62828;">
                <h3>3. Reset Password</h3>
                <form method="post">
                    <label>Select User</label>
                    <select name="target_user_id" required>
                        <option value="">-- Choose User --</option>
                        <?php 
                        $user_sql = "SELECT * FROM users WHERE role != 'admin' ORDER BY role, full_name ASC";
                        $user_res = $conn->query($user_sql);
                        if($user_res->num_rows > 0){
                            while($u = $user_res->fetch_assoc()){
                                $display = ucfirst($u['role']) . ": " . $u['full_name'] . " (" . $u['username'] . ")";
                                echo "<option value='".$u['id']."'>$display</option>";
                            }
                        }
                        ?>
                    </select>
                    <input type="text" name="new_pass" placeholder="Enter New Password" required>
                    <button type="submit" name="reset_password" style="background-color: #d62828;">Update Password</button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>