<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') header("Location: index.php");

$prof_id = $_SESSION['user_id'];
$msg = "";

// Handle Attendance Submission
if(isset($_POST['submit_attendance'])){
    $subject_name = $_POST['subject_name'];
    $date = $_POST['date'];
    
    if(isset($_POST['students'])){
        $students = $_POST['students']; // Array of student IDs
        foreach($students as $sid => $status){
            $sql = "INSERT INTO attendance (student_id, subject_name, date, status) VALUES ('$sid', '$subject_name', '$date', '$status')";
            $conn->query($sql);
        }
        $msg = "Attendance Saved Successfully for $date!";
    } else {
        $msg = "No students selected.";
    }
}

// Fetch Assigned Subjects
$subjects = $conn->query("SELECT * FROM subjects WHERE prof_id='$prof_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><img src="images/logo.png" alt="Logo"> Professor Dashboard</h1>
        <a href="logout.php">Logout</a>
    </header>

    <div class="container">
        <?php if($msg) echo "<div class='card' style='background:#d4edda; color:#155724; text-align:center;'>$msg</div>"; ?>

        <div class="grid-2">
            <div class="card">
                <h3>Your Assigned Classes</h3>
                <table>
                    <tr><th>Subject</th><th>Class</th><th>Action</th></tr>
                    <?php while($sub = $subjects->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $sub['subject_name']; ?></td>
                        <td><?php echo $sub['branch'] . " - " . $sub['semester']; ?></td>
                        <td>
                            <a href="prof_dashboard.php?take_attendance=1&sub=<?php echo urlencode($sub['subject_name']); ?>&branch=<?php echo urlencode($sub['branch']); ?>&sem=<?php echo urlencode($sub['semester']); ?>" style="text-decoration:underline; color:blue;">
                                Select
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <?php if(isset($_GET['take_attendance'])): 
                $curr_sub = urldecode($_GET['sub']);
                $curr_branch = urldecode($_GET['branch']);
                $curr_sem = urldecode($_GET['sem']);
                
                // Fetch students based on Branch & Sem
                $stu_sql = "SELECT * FROM users WHERE role='student' AND branch='$curr_branch' AND semester='$curr_sem'";
                $student_list = $conn->query($stu_sql);
            ?>
            <div class="card">
                <h3>Mark Attendance: <?php echo $curr_sub; ?></h3>
                <form method="post">
                    <input type="hidden" name="subject_name" value="<?php echo $curr_sub; ?>">
                    <label>Date:</label>
                    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    
                    <table>
                        <tr><th>Student Name</th><th>Status</th></tr>
                        <?php 
                        if($student_list->num_rows > 0):
                            while($stu = $student_list->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $stu['full_name']; ?></td>
                            <td>
                                <label><input type="radio" name="students[<?php echo $stu['id']; ?>]" value="Present" checked> P</label>
                                <label><input type="radio" name="students[<?php echo $stu['id']; ?>]" value="Absent"> A</label>
                            </td>
                        </tr>
                        <?php endwhile; 
                        else: echo "<tr><td colspan='2'>No students found for this branch/sem.</td></tr>";
                        endif; ?>
                    </table>
                    <button type="submit" name="submit_attendance" style="margin-top:15px;">Save Attendance</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>