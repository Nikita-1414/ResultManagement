<?php
// download_result.php — Download student result as PDF
// (Simple HTML-to-PDF via browser print — no library needed)
require_once 'db.php';

if (!isset($_SESSION['studentID'])) {
    header("Location: login.php"); exit;
}

$studentID = $_SESSION['studentID'];
$semester  = isset($_GET['semester']) ? intval($_GET['semester']) : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM Results WHERE StudentID=? AND Semester=?");
mysqli_stmt_bind_param($stmt, "si", $studentID, $semester);
mysqli_stmt_execute($stmt);
$r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$r) { die("Result not found."); }

$subjects = ['Web Technologies','DBMS','Operating Systems','Computer Networks','AI & ML'];
$subKeys  = ['Subject1','Subject2','Subject3','Subject4','Subject5'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result — <?= htmlspecialchars($r['Name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:#fff; padding:40px; max-width:800px; margin:auto; }

        .header { text-align:center; border-bottom:3px solid #0a1628; padding-bottom:20px; margin-bottom:28px; }
        .header h1 { font-family:'Syne',sans-serif; font-size:22px; color:#0a1628; }
        .header p { color:#7a8aaa; font-size:13px; margin-top:4px; }
        .badge { display:inline-block; background:#0a1628; color:white; padding:6px 16px;
                 border-radius:20px; font-size:12px; font-weight:600; margin-top:10px; }

        .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:28px; }
        .info-item { background:#f7f9ff; padding:14px 18px; border-radius:10px; }
        .info-item .lbl { font-size:11px; color:#7a8aaa; text-transform:uppercase; letter-spacing:0.8px; }
        .info-item .val { font-size:16px; font-weight:600; color:#0a1628; margin-top:3px; }

        table { width:100%; border-collapse:collapse; margin-bottom:28px; }
        th { padding:10px 16px; background:#0a1628; color:white; font-size:12px; text-align:left; }
        td { padding:12px 16px; border-bottom:1px solid #eef1f8; font-size:14px; }
        tr:nth-child(even) td { background:#f7f9ff; }

        .summary-row { display:flex; gap:16px; margin-bottom:28px; }
        .sum-box { flex:1; text-align:center; background:#0a1628; color:white; border-radius:10px; padding:20px; }
        .sum-box .val { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; }
        .sum-box .lbl { font-size:11px; color:rgba(255,255,255,0.6); margin-top:4px; text-transform:uppercase; }
        .sum-box.accent { background:#e8a020; color:#0a1628; }

        .footer { text-align:center; font-size:11px; color:#aaa; margin-top:20px; border-top:1px solid #eef1f8; padding-top:16px; }

        .print-btn {
            position:fixed; bottom:30px; right:30px;
            background:#e8a020; color:#0a1628; padding:14px 28px;
            border:none; border-radius:30px; font-family:'Syne',sans-serif;
            font-weight:700; font-size:14px; cursor:pointer;
            box-shadow:0 8px 24px rgba(232,160,32,0.4);
        }

        @media print {
            .print-btn { display:none; }
            body { padding:20px; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Maharaja Agrasen Institute of Technology</h1>
    <p>Department of Information Technology — Result Card</p>
    <div class="badge">Semester <?= $r['Semester'] ?> Result</div>
</div>

<div class="info-grid">
    <div class="info-item"><div class="lbl">Student Name</div><div class="val"><?= htmlspecialchars($r['Name']) ?></div></div>
    <div class="info-item"><div class="lbl">Student ID</div><div class="val"><?= htmlspecialchars($r['StudentID']) ?></div></div>
    <div class="info-item"><div class="lbl">Class</div><div class="val"><?= htmlspecialchars($r['Class']) ?></div></div>
    <div class="info-item"><div class="lbl">Semester</div><div class="val"><?= $r['Semester'] ?></div></div>
</div>

<table>
    <thead><tr><th>#</th><th>Subject</th><th>Marks Obtained</th><th>Max Marks</th><th>Status</th></tr></thead>
    <tbody>
        <?php foreach ($subKeys as $i => $k): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= $subjects[$i] ?></td>
            <td><strong><?= $r[$k] ?></strong></td>
            <td>100</td>
            <td><?= $r[$k] >= 40 ? '✅ Pass' : '❌ Fail' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="summary-row">
    <div class="sum-box"><div class="val"><?= $r['TotalMarks'] ?>/500</div><div class="lbl">Total Marks</div></div>
    <div class="sum-box accent"><div class="val"><?= $r['Percentage'] ?>%</div><div class="lbl">Percentage</div></div>
    <div class="sum-box"><div class="val"><?= htmlspecialchars($r['Grade']) ?></div><div class="lbl">Grade</div></div>
</div>

<div class="footer">
    Generated on <?= date('d M Y, h:i A') ?> &nbsp;|&nbsp; MAIT Result Management System
</div>

<button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>

</body>
</html>
