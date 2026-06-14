<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BGSBU Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Specific style for the discrete Admin button */
        .admin-corner-btn {
            position: fixed;
            bottom: 60px; /* Moved up slightly to clear footer */
            right: 20px;
            background: rgba(255, 255, 255, 0.8); /* Semi-transparent white */
            backdrop-filter: blur(5px);
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            color: #002147; /* Navy Blue */
            font-size: 0.9rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            opacity: 0.6; /* Fade it out slightly */
            z-index: 1000;
            border: 1px solid rgba(255,255,255,0.5);
        }

        .admin-corner-btn:hover {
            opacity: 1; /* Full visibility on hover */
            background: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        /* Top News Ticker */
        .news-ticker {
            background: rgba(0, 33, 71, 0.9);
            color: white;
            padding: 8px 0;
            font-size: 0.9rem;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            display: flex;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .marquee {
            width: 100%;
            overflow: hidden;
            white-space: nowrap;
        }
        .marquee span {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 20s linear infinite;
        }
        @keyframes marquee {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-100%, 0); }
        }

        /* Footer Style */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            color: #f1f1f1;
            text-align: center;
            padding: 10px 0;
            font-size: 0.85rem;
            z-index: 900;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    
    <!-- Top News Ticker -->
    <div class="news-ticker">
        <div class="marquee">
            <span>📢 <strong>Latest Updates:</strong> 2nd Sessional Exams scheduled for next week. | Attendance compilation for current month is in process. | Please contact Admin for login issues.</span>
        </div>
    </div>

    <div class="container hero-section">
        <!-- Make sure you have logo.png in 'images' folder -->
        <img src="images/logo.png" alt="BGSBU Logo" class="hero-logo">
        
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Baba Ghulam Shah Badshah University</h1>
        <h2 style="font-weight: 300; opacity: 0.9;">Department of Engineering</h2>
        <p style="margin-bottom: 40px; font-size: 1.2rem;">Student Attendance & Management Portal</p>

        <div class="landing-grid">
            <!-- Admin Button Removed from here -->
            
            <a href="login_prof.php" class="role-btn">
                <span>👨‍🏫</span>
                <br>Login as Professor
            </a>
            <a href="login_student.php" class="role-btn">
                <span>🎓</span>
                <br>Login as Student
            </a>
        </div>
    </div>

    <!-- Discrete Admin Link in Bottom Right Corner -->
    <a href="login_admin.php" class="admin-corner-btn">
        <span>🛡️</span> Admin Login
    </a>

    <!-- Footer -->
    <footer>
        &copy; <?php echo date("Y"); ?> BGSBU Department of Engineering. All Rights Reserved. | Designed By WASIK,SAMEER,SAKIB.
    </footer>

</body>
</html>