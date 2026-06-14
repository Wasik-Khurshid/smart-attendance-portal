<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') header("Location: index.php");

$student_id = $_SESSION['user_id'];

// View 1: Aggregate Data (Percentage)
$sql_agg = "SELECT subject_name, 
            COUNT(*) as total_classes, 
            SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count 
            FROM attendance 
            WHERE student_id='$student_id' 
            GROUP BY subject_name";
$agg_res = $conn->query($sql_agg);

// View 2: Detailed History (if requested)
$history = null;
$selected_sub = "";
if(isset($_GET['view_history'])){
    $selected_sub = urldecode($_GET['subject']);
    $sql_hist = "SELECT * FROM attendance WHERE student_id='$student_id' AND subject_name='$selected_sub' ORDER BY date DESC";
    $history = $conn->query($sql_hist);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <!-- Import Inter Font for that clean Tech look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        /* --- FUTURISTIC OVERRIDES --- */
        body {
            font-family: 'Inter', sans-serif !important;
        }

        /* 1. Glass Header Override */
        header {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05) !important;
            margin-bottom: 40px;
        }
        
        header h1 {
            font-weight: 800;
            letter-spacing: -1px;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        /* 2. Modern Card Design (Apple/Fluent Style) */
        .card {
            background: rgba(255, 255, 255, 0.75) !important; /* Lighter, milky glass */
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border-radius: 24px !important; /* Super rounded corners */
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1) !important;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            color: #1d1d1f; /* Apple Dark Grey */
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15) !important;
            background: rgba(255, 255, 255, 0.85) !important;
        }

        /* 3. Typography & Gradients */
        .stat-card h4 {
            font-size: 1.1rem;
            color: #86868b; /* Apple Light Grey */
            font-weight: 600;
            margin-bottom: 5px;
            letter-spacing: -0.02em;
        }

        .percentage {
            font-size: 3.5rem !important;
            font-weight: 800;
            letter-spacing: -2px;
            margin: 5px 0 15px 0 !important;
            background-clip: text;
            -webkit-background-clip: text;
            /* Default fallback */
            color: #333; 
        }

        /* Gradient Text for Percentages */
        .perc-green {
            background-image: linear-gradient(135deg, #28a745 0%, #00bc8c 100%);
            -webkit-text-fill-color: transparent;
        }
        .perc-red {
            background-image: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            -webkit-text-fill-color: transparent;
        }

        /* 4. Indicator Lines */
        .green-status { border-top: none; position: relative; overflow: hidden; }
        .red-status { border-top: none; position: relative; overflow: hidden; }

        /* Glowing indicator bar at bottom instead of top */
        .card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: #ccc;
        }
        .green-status::after { background: linear-gradient(90deg, #28a745, #00bc8c); }
        .red-status::after { background: linear-gradient(90deg, #ff416c, #ff4b2b); }

        /* 5. Buttons */
        .btn-report {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.4);
            color: white;
            padding: 10px 20px;
            border-radius: 50px; /* Pill shape */
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-report:hover {
            background: white;
            color: #002147;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
        }

        .view-history-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background: #f5f5f7;
            color: #1d1d1f;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.2s;
        }
        .view-history-btn:hover {
            background: #e8e8ed;
        }

        /* 6. Tables */
        table {
            border-radius: 16px !important;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
        }
        th {
            background: #f5f5f7 !important;
            color: #1d1d1f !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }
        td {
            border-bottom: 1px solid #e8e8ed !important;
            color: #424245;
        }

        /* 7. Dashboard Titles */
        .dashboard-title {
            color: white;
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 20px;
            letter-spacing: -1px;
            background: -webkit-linear-gradient(45deg, #ffffff, #a8dadc);
            background-clip: text; /* Standard property added for compatibility */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- NEW HEADER WITH REPORT BUTTON -->
    <header>
        <h1><img src="images/logo.png" alt="Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;"> Student Dashboard</h1>
        
        <div style="display: flex; align-items: center;">
            <a href="student_report.php" target="_blank" class="btn-report">
                <span style="font-size: 1.1em;">📄</span> Download Report
            </a>
            <a href="logout.php" style="margin-left: 15px; color: white; text-decoration: none; font-weight: 600; opacity: 0.9;">Logout</a>
        </div>
    </header>

    <div class="container">
        
        <h2 class="dashboard-title">My Overview</h2>
        
        <div class="grid-3">
            <?php 
            if($agg_res->num_rows > 0):
                while($row = $agg_res->fetch_assoc()): 
                    $perc = ($row['total_classes'] > 0) ? round(($row['present_count'] / $row['total_classes']) * 100) : 0;
                    $color_class = ($perc >= 75) ? 'green-status' : 'red-status';
                    $grad_class = ($perc >= 75) ? 'perc-green' : 'perc-red';
            ?>
            <div class="card stat-card <?php echo $color_class; ?>">
                <h4><?php echo $row['subject_name']; ?></h4>
                
                <div class="percentage <?php echo $grad_class; ?>">
                    <?php echo $perc; ?>%
                </div>
                
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">
                    Attended <b><?php echo $row['present_count']; ?></b> of <?php echo $row['total_classes']; ?> classes
                </p>
                
                <a href="student_dashboard.php?view_history=1&subject=<?php echo urlencode($row['subject_name']); ?>" class="view-history-btn">
                    View History &rarr;
                </a>
            </div>
            <?php endwhile; 
            else: echo "<div class='card' style='text-align:center; color:#666;'>No attendance records found yet.</div>";
            endif; ?>
        </div>

        <?php if($history): ?>
        <div class="card" style="margin-top:40px; animation: fadeInUp 0.5s ease-out; padding: 30px;">
            <h3 style="margin-top:0; font-weight: 700; color: #1d1d1f;">History: <?php echo $selected_sub; ?></h3>
            <table>
                <tr><th>Date</th><th>Status</th></tr>
                <?php while($h = $history->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date("F j, Y", strtotime($h['date'])); ?></td>
                    <td style="font-weight:bold;">
                        <?php if($h['status']=='Present'): ?>
                            <span style="background: #e6f9ed; color: #28a745; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem;">Present</span>
                        <?php else: ?>
                            <span style="background: #ffeef0; color: #ff416c; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem;">Absent</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>