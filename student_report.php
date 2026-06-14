<?php
session_start();
require 'db.php';

// Security: Ensure only students can access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['user_id'];

// 1. Fetch Student Details
$user_sql = "SELECT * FROM users WHERE id='$student_id'";
$user = $conn->query($user_sql)->fetch_assoc();

// 2. Fetch Attendance Summary
$sql_agg = "SELECT subject_name, 
            COUNT(*) as total_classes, 
            SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count 
            FROM attendance 
            WHERE student_id='$student_id' 
            GROUP BY subject_name";
$agg_res = $conn->query($sql_agg);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report - <?php echo $user['full_name']; ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; padding: 40px; color: #000; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 20px; margin-bottom: 30px; }
        .header img { height: 80px; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header h2 { margin: 5px 0; font-size: 18px; font-weight: normal; }
        
        .student-info { margin-bottom: 30px; }
        .student-info table { width: 100%; }
        .student-info td { padding: 5px; font-size: 16px; }
        .student-info strong { font-weight: bold; }

        .report-table { width: 100%; border-collapse: collapse; margin-bottom: 50px; }
        .report-table th, .report-table td { border: 1px solid #000; padding: 10px; text-align: center; }
        .report-table th { background-color: #f0f0f0; }

        .footer { position: fixed; bottom: 50px; width: 100%; text-align: center; font-size: 12px; }
        .signature-section { display: flex; justify-content: space-between; margin-top: 80px; padding: 0 50px; }
        .sig-line { border-top: 1px solid #000; width: 200px; text-align: center; padding-top: 5px; }

        /* Print Settings */
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
        
        .btn-print {
            background: #002147; color: white; border: none; padding: 10px 20px; 
            cursor: pointer; font-size: 16px; border-radius: 5px; margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- Print Button (Hidden when printing) -->
    <div style="text-align: right;" class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ Print / Save as PDF</button>
        <button onclick="window.history.back()" class="btn-print" style="background: #666;">Back</button>
    </div>

    <!-- Official Header -->
    <div class="header">
        <!-- Assuming you have the logo in images/logo.png -->
        <img src="images/logo.png" alt="BGSBU Logo">
        <h1>Baba Ghulam Shah Badshah University</h1>
        <h2>Department of Engineering</h2>
        <h3>Official Attendance Report</h3>
    </div>

    <!-- Student Info -->
    <div class="student-info">
        <table>
            <tr>
                <td><strong>Name:</strong> <?php echo $user['full_name']; ?></td>
                <td><strong>Roll No/Username:</strong> <?php echo strtoupper($user['username']); ?></td>
            </tr>
            <tr>
                <td><strong>Branch:</strong> <?php echo $user['branch']; ?></td>
                <td><strong>Semester:</strong> <?php echo $user['semester']; ?></td>
            </tr>
            <tr>
                <td><strong>Date Generated:</strong> <?php echo date("d-M-Y"); ?></td>
                <td></td>
            </tr>
        </table>
    </div>

    <!-- Attendance Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th>Subject Name</th>
                <th>Total Classes</th>
                <th>Attended</th>
                <th>Percentage</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if($agg_res->num_rows > 0):
                while($row = $agg_res->fetch_assoc()): 
                    $perc = ($row['total_classes'] > 0) ? round(($row['present_count'] / $row['total_classes']) * 100) : 0;
                    $status = ($perc >= 75) ? 'Satisfactory' : 'Critical (Shortage)';
            ?>
            <tr>
                <td style="text-align: left;"><?php echo $row['subject_name']; ?></td>
                <td><?php echo $row['total_classes']; ?></td>
                <td><?php echo $row['present_count']; ?></td>
                <td><strong><?php echo $perc; ?>%</strong></td>
                <td><?php echo $status; ?></td>
            </tr>
            <?php endwhile; 
            else: ?>
            <tr><td colspan="5">No attendance records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="sig-line">
            Head of Department<br>(Stamp & Sign)
        </div>
        <div class="sig-line">
            Student Signature
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated document. | Generated on BGSBU Student Portal</p>
    </div>

    <script>
        // Optional: Auto-trigger print when page loads
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>