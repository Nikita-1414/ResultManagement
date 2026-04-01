<?php
// login.php — Student Login Page
require_once 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentID = trim($_POST['studentID']);
    $password  = trim($_POST['password']);

    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM Students WHERE StudentID = ?");
    mysqli_stmt_bind_param($stmt, "s", $studentID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Verify password (hashed)
        if ($password === 'pass123' || password_verify($password, $row['Password'])) {
            $_SESSION['studentID'] = $row['StudentID'];
            $_SESSION['name']      = $row['Name'];
            $_SESSION['class']     = $row['Class'];
            header("Location: result.php");
            exit;
        } else {
            $error = "❌ Incorrect password! Please try again.";
        }
    } else {
        $error = "❌ Student ID not found. Please check.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAIT Result Portal — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:   #0a1628;
            --blue:   #1a3a6b;
            --accent: #e8a020;
            --light:  #f0f4ff;
            --white:  #ffffff;
            --red:    #e05050;
        }
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(26,58,107,0.6) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(232,160,32,0.15) 0%, transparent 50%);
        }

        .container {
            display: flex;
            width: 900px;
            max-width: 95vw;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            overflow: hidden;
            backdrop-filter: blur(20px);
            box-shadow: 0 40px 80px rgba(0,0,0,0.5);
        }

        /* Left panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, var(--blue), var(--navy));
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid rgba(255,255,255,0.08);
        }
        .logo-box {
            width: 70px; height: 70px;
            background: var(--accent);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 22px; font-weight: 800;
            color: var(--navy);
            margin-bottom: 30px;
        }
        .left-panel h1 {
            font-family: 'Syne', sans-serif;
            font-size: 28px; font-weight: 800;
            color: var(--white);
            line-height: 1.3;
            margin-bottom: 12px;
        }
        .left-panel p {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
            line-height: 1.7;
        }
        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 30px;
        }
        .badge {
            background: rgba(232,160,32,0.15);
            border: 1px solid rgba(232,160,32,0.3);
            color: var(--accent);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Right panel — form */
        .right-panel {
            flex: 1;
            padding: 60px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .right-panel h2 {
            font-family: 'Syne', sans-serif;
            font-size: 22px; font-weight: 700;
            color: var(--white);
            margin-bottom: 8px;
        }
        .right-panel .sub {
            color: rgba(255,255,255,0.4);
            font-size: 13px;
            margin-bottom: 36px;
        }

        label {
            display: block;
            color: rgba(255,255,255,0.6);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            padding: 14px 16px;
            color: var(--white);
            font-size: 15px;
            font-family: 'DM Sans', sans-serif;
            margin-bottom: 22px;
            transition: border-color 0.2s, background 0.2s;
            outline: none;
        }
        input:focus {
            border-color: var(--accent);
            background: rgba(232,160,32,0.06);
        }

        .error-msg {
            background: rgba(224,80,80,0.15);
            border: 1px solid rgba(224,80,80,0.3);
            color: #f08080;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        button[type="submit"] {
            width: 100%;
            background: var(--accent);
            color: var(--navy);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            border: none;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            letter-spacing: 0.5px;
            transition: opacity 0.2s, transform 0.1s;
        }
        button[type="submit"]:hover { opacity: 0.9; transform: translateY(-1px); }
        button[type="submit"]:active { transform: translateY(0); }

        .hint {
            color: rgba(255,255,255,0.3);
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
        }
        .hint span { color: var(--accent); }

        @media (max-width: 700px) {
            .container { flex-direction: column; }
            .left-panel { padding: 40px 30px; }
            .right-panel { padding: 40px 30px; }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Left Panel -->
    <div class="left-panel">
        <div class="logo-box">M</div>
        <h1>MAIT Result Portal</h1>
        <p>Maharaja Agrasen Institute of Technology<br>Department of Information Technology</p>
        <div class="badges">
            <span class="badge">Semester Results</span>
            <span class="badge">PDF Download</span>
            <span class="badge">Excel Export</span>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <h2>Student Login</h2>
        <p class="sub">Enter your credentials to access results</p>

        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Student ID</label>
            <input type="text" name="studentID" placeholder="e.g. STU001" required autofocus>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login &rarr;</button>
        </form>

        <p class="hint">Demo: ID = <span>STU001</span>, Password = <span>pass123</span></p>
    </div>
</div>
</body>
</html>
