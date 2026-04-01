<?php
// result.php — Student Results Page
require_once 'db.php';

// Login check — if user is not logged in, redirect to login page
if (!isset($_SESSION['studentID'])) {
    header("Location: login.php");
    exit;
}

$studentID = $_SESSION['studentID'];
$name      = $_SESSION['name'];
$class     = $_SESSION['class'];

// Semester filter
$semester = isset($_GET['semester']) ? intval($_GET['semester']) : 0;

// All semesters for this student
$semQuery  = mysqli_query($conn, "SELECT DISTINCT Semester FROM Results WHERE StudentID='$studentID' ORDER BY Semester");
$semesters = [];
while ($row = mysqli_fetch_assoc($semQuery)) {
    $semesters[] = $row['Semester'];
}

// Fetch results
if ($semester > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM Results WHERE StudentID=? AND Semester=?");
    mysqli_stmt_bind_param($stmt, "si", $studentID, $semester);
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM Results WHERE StudentID=? ORDER BY Semester DESC LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $studentID);
}
mysqli_stmt_execute($stmt);
$res    = mysqli_stmt_get_result($stmt);
$result = mysqli_fetch_assoc($res);

$subjects = ['Web Technologies', 'DBMS', 'Operating Systems', 'Computer Networks', 'AI & ML'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Result — MAIT Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:   #0a1628;
            --blue:   #1a3a6b;
            --accent: #e8a020;
            --green:  #2ecc71;
            --red:    #e74c3c;
            --light:  #e8edf8;
            --white:  #ffffff;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f0f4ff;
            min-height: 100vh;
        }

        /* Top Nav */
        nav {
            background: var(--navy);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky; top: 0; z-index: 100;
        }
        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: 18px;
            color: var(--white);
        }
        .nav-logo span { color: var(--accent); }
        .nav-links { display: flex; gap: 12px; align-items: center; }
        .nav-links a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 13px;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-links a:hover { color: white; background: rgba(255,255,255,0.08); }
        .nav-links .logout {
            background: rgba(232,160,32,0.15);
            color: var(--accent);
            border: 1px solid rgba(232,160,32,0.3);
        }

        main { max-width: 900px; margin: 40px auto; padding: 0 20px; }

        /* Header card */
        .header-card {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-radius: 16px;
            padding: 32px 36px;
            color: white;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .header-card h2 {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
        }
        .header-card p { color: rgba(255,255,255,0.5); font-size: 14px; margin-top: 4px; }
        .sem-badge {
            background: var(--accent);
            color: var(--navy);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
        }

        /* Semester selector */
        .sem-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .sem-btn {
            padding: 9px 20px;
            border-radius: 8px;
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            cursor: pointer;
            background: white;
            color: var(--navy);
            font-weight: 500;
            border: 1px solid #d4dff0;
            text-decoration: none;
            transition: all 0.2s;
        }
        .sem-btn:hover, .sem-btn.active {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        /* Result card */
        .result-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(10,22,40,0.08);
            margin-bottom: 24px;
        }
        .card-head {
            background: #f7f9ff;
            padding: 20px 28px;
            border-bottom: 1px solid #e8edf8;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            color: var(--navy);
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 14px 28px;
            background: #f7f9ff;
            font-size: 12px;
            font-weight: 600;
            color: #7a8aaa;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        td {
            padding: 16px 28px;
            border-top: 1px solid #eef1f8;
            font-size: 15px;
            color: var(--navy);
        }
        tr:hover td { background: #fafbff; }

        .marks-bar {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .bar-bg {
            flex: 1;
            height: 6px;
            background: #e8edf8;
            border-radius: 3px;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--blue), var(--accent));
        }

        /* Summary row */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 2px 12px rgba(10,22,40,0.06);
        }
        .summary-card .value {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--navy);
        }
        .summary-card .label {
            font-size: 12px;
            color: #7a8aaa;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 4px;
        }
        .grade-a  { color: var(--green) !important; }
        .grade-b  { color: #3498db !important; }
        .grade-c  { color: var(--accent) !important; }
        .grade-f  { color: var(--red)   !important; }

        /* Download buttons */
        .actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary { background: var(--navy); color: white; }
        .btn-primary:hover { background: var(--blue); transform: translateY(-1px); }
        .btn-secondary { background: white; color: var(--navy); border: 1px solid #d4dff0; }
        .btn-secondary:hover { background: #f0f4ff; transform: translateY(-1px); }
        .btn-gold { background: var(--accent); color: var(--navy); }
        .btn-gold:hover { opacity: 0.9; transform: translateY(-1px); }

        @media (max-width:600px) {
            .summary-grid { grid-template-columns: 1fr 1fr; }
            nav { padding: 0 16px; }
            main { margin: 20px auto; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-logo">MAIT <span>Portal</span></div>
    <div class="nav-links">
        <a href="result.php">📊 My Result</a>
        <a href="class_results.php">👥 Class Results</a>
        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
        <a href="upload.php">📤 Upload</a>
        <?php endif; ?>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</nav>

<main>
    <!-- Header -->
    <div class="header-card">
        <div>
            <h2>👋 Welcome, <?= htmlspecialchars($name) ?></h2>
            <p>Student ID: <?= htmlspecialchars($studentID) ?> &nbsp;|&nbsp; Class: <?= htmlspecialchars($class) ?></p>
        </div>
        <?php if ($result): ?>
        <div class="sem-badge">Semester <?= $result['Semester'] ?></div>
        <?php endif; ?>
    </div>

    <!-- Semester selector -->
    <div class="sem-bar">
        <?php foreach ($semesters as $sem): ?>
        <a href="?semester=<?= $sem ?>"
           class="sem-btn <?= ($result && $result['Semester'] == $sem) ? 'active' : '' ?>">
            Sem <?= $sem ?>
        </a>
        <?php endforeach; ?>
    </div>

    <?php if ($result): ?>

    <!-- Summary -->
    <div class="summary-grid">
        <div class="summary-card">
            <div class="value"><?= $result['TotalMarks'] ?><small style="font-size:16px">/500</small></div>
            <div class="label">Total Marks</div>
        </div>
        <div class="summary-card">
            <div class="value"><?= $result['Percentage'] ?>%</div>
            <div class="label">Percentage</div>
        </div>
        <div class="summary-card">
            <?php
            $g = $result['Grade'];
            $gc = str_starts_with($g,'A') ? 'grade-a' : (str_starts_with($g,'B') ? 'grade-b' : (str_starts_with($g,'C') ? 'grade-c' : 'grade-f'));
            ?>
            <div class="value <?= $gc ?>"><?= htmlspecialchars($g) ?></div>
            <div class="label">Grade</div>
        </div>
    </div>

    <!-- Subject wise marks -->
    <div class="result-card">
        <div class="card-head">📚 Subject-wise Marks</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Marks (out of 100)</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subjectKeys = ['Subject1','Subject2','Subject3','Subject4','Subject5'];
                foreach ($subjectKeys as $i => $key):
                    $marks = $result[$key];
                    $pct   = $marks;
                ?>
                <tr>
                    <td style="color:#aaa"><?= $i+1 ?></td>
                    <td><?= $subjects[$i] ?></td>
                    <td><strong><?= $marks ?></strong></td>
                    <td>
                        <div class="marks-bar">
                            <div class="bar-bg">
                                <div class="bar-fill" style="width:<?= $pct ?>%"></div>
                            </div>
                            <span style="font-size:12px;color:#aaa;width:35px"><?= $pct ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Download buttons -->
    <div class="actions">
        <a href="download_result.php?semester=<?= $result['Semester'] ?>" class="btn btn-primary">
            ⬇️ Download My Result (PDF)
        </a>
        <a href="class_results.php" class="btn btn-gold">
            📥 Download Class Results (Excel)
        </a>
    </div>

    <?php else: ?>
    <div style="background:white;border-radius:16px;padding:60px;text-align:center;color:#7a8aaa;">
        <div style="font-size:48px;margin-bottom:16px;">📭</div>
        <h3 style="font-family:'Syne',sans-serif;color:#0a1628;margin-bottom:8px;">No Results Found</h3>
        <p>No results are available for this semester yet.</p>
    </div>
    <?php endif; ?>
</main>

</body>
</html>
