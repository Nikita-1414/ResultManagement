<?php
// class_results.php — Download Excel for class results
// Uses PhpSpreadsheet
require_once 'db.php';

if (!isset($_SESSION['studentID'])) {
    header("Location: login.php"); exit;
}

$class    = $_SESSION['class'];
$semester = isset($_GET['semester']) ? intval($_GET['semester']) : 0;

// Download button clicked?
if (isset($_GET['download']) && $_GET['download'] === '1') {
    // Verify: composer require phpoffice/phpspreadsheet
    if (!file_exists('vendor/autoload.php')) {
        die("❌ PhpSpreadsheet not found. Run: composer require phpoffice/phpspreadsheet");
    }
    require 'vendor/autoload.php';

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Class Results');

    // Header row
    $headers = ['#','Student ID','Name','Semester','Class','Web Tech','DBMS','OS','Networks','AI & ML','Total','Percentage','Grade'];
    foreach ($headers as $col => $header) {
        $cell = chr(65 + $col) . '1';
        $sheet->setCellValue($cell, $header);
    }

    // Header styling
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF0a1628']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    ];
    $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

    // Data fetch
    $semFilter = $semester > 0 ? "AND Semester=$semester" : "";
    $q = mysqli_query($conn, "SELECT * FROM Results WHERE Class='$class' $semFilter ORDER BY Percentage DESC");
    $row = 2; $sr = 1;
    while ($r = mysqli_fetch_assoc($q)) {
        $data = [$sr++, $r['StudentID'],$r['Name'],$r['Semester'],$r['Class'],
                 $r['Subject1'],$r['Subject2'],$r['Subject3'],$r['Subject4'],$r['Subject5'],
                 $r['TotalMarks'],$r['Percentage'],$r['Grade']];
        foreach ($data as $col => $val) {
            $sheet->setCellValue(chr(65+$col).$row, $val);
        }
        // Alternate row colors
        if ($row % 2 === 0) {
            $sheet->getStyle('A'.$row.':M'.$row)->getFill()
                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F4FF');
        }
        $row++;
    }

    // Auto column width
    foreach (range('A','M') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Download headers
    $filename = "class_results_{$class}_sem{$semester}_" . date('Ymd') . ".xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

// Page rendering — results preview
$semFilter = $semester > 0 ? "AND Semester=$semester" : "";
$q       = mysqli_query($conn, "SELECT * FROM Results WHERE Class='$class' $semFilter ORDER BY Percentage DESC");
$results = [];
while ($r = mysqli_fetch_assoc($q)) $results[] = $r;

// Semesters list
$semQ = mysqli_query($conn, "SELECT DISTINCT Semester FROM Results WHERE Class='$class' ORDER BY Semester");
$sems = [];
while ($r = mysqli_fetch_assoc($semQ)) $sems[] = $r['Semester'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Class Results — MAIT Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0a1628; --blue:#1a3a6b; --accent:#e8a020; --green:#2ecc71; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:#f0f4ff; min-height:100vh; }
        nav {
            background:var(--navy); padding:0 40px; display:flex;
            align-items:center; justify-content:space-between; height:64px;
        }
        .nav-logo { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; color:white; }
        .nav-logo span { color:var(--accent); }
        nav a { color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;
                padding:8px 14px; border-radius:8px; transition:all 0.2s; }
        nav a:hover { color:white; background:rgba(255,255,255,0.08); }
        nav .logout { background:rgba(232,160,32,0.15); color:var(--accent); border:1px solid rgba(232,160,32,0.3); }

        main { max-width:1000px; margin:40px auto; padding:0 20px; }
        .top-bar { display:flex; justify-content:space-between; align-items:flex-start;
                   flex-wrap:wrap; gap:16px; margin-bottom:28px; }
        h1 { font-family:'Syne',sans-serif; font-size:24px; font-weight:800; color:var(--navy); }
        .sub { color:#7a8aaa; font-size:14px; margin-top:4px; }

        .sem-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:24px; }
        .sem-btn { padding:8px 18px; border-radius:8px; border:1px solid #d4dff0;
                   background:white; color:var(--navy); font-size:14px; text-decoration:none;
                   transition:all 0.2s; cursor:pointer; }
        .sem-btn:hover, .sem-btn.active { background:var(--navy); color:white; border-color:var(--navy); }

        .result-table-card { background:white; border-radius:16px; overflow:hidden;
                             box-shadow:0 4px 24px rgba(10,22,40,0.08); margin-bottom:24px; }
        .card-head { background:#f7f9ff; padding:18px 28px; border-bottom:1px solid #e8edf8;
                     font-family:'Syne',sans-serif; font-weight:700; color:var(--navy); font-size:15px;
                     display:flex; justify-content:space-between; align-items:center; }
        table { width:100%; border-collapse:collapse; }
        th { text-align:left; padding:12px 20px; background:#f7f9ff; font-size:12px;
             font-weight:600; color:#7a8aaa; text-transform:uppercase; letter-spacing:0.8px; }
        td { padding:14px 20px; border-top:1px solid #eef1f8; font-size:14px; color:var(--navy); }
        tr:hover td { background:#fafbff; }
        .rank { font-family:'Syne',sans-serif; font-weight:700; color:#7a8aaa; }
        .rank-1 { color:gold; } .rank-2 { color:silver; } .rank-3 { color:#cd7f32; }

        .grade { display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; }
        .g-ap { background:#d5f5e3; color:#1a7a45; }
        .g-a  { background:#d6eaf8; color:#1a5276; }
        .g-bp { background:#fef9e7; color:#7d6608; }
        .g-b  { background:#fdf2e9; color:#784212; }
        .g-c  { background:#fdedec; color:#922b21; }
        .g-f  { background:#f2f3f4; color:#7b7d7d; }

        .blurred-name {
            color: transparent;
            background: linear-gradient(90deg, #ddd 0%, #ddd 100%);
            background-clip: text;
            -webkit-background-clip: text;
            user-select: none;
            pointer-events: none;
            font-weight: 400 !important;
        }

        .btn { display:inline-flex; align-items:center; gap:8px; padding:11px 22px;
               border-radius:10px; font-family:'Syne',sans-serif; font-weight:600; font-size:14px;
               text-decoration:none; border:none; cursor:pointer; transition:all 0.2s; }
        .btn-gold { background:var(--accent); color:var(--navy); }
        .btn-gold:hover { opacity:0.9; transform:translateY(-1px); }
        .btn-navy { background:var(--navy); color:white; }
        .btn-navy:hover { background:var(--blue); transform:translateY(-1px); }
    </style>
</head>
<body>
<nav>
    <div class="nav-logo">MAIT <span>Portal</span></div>
    <div>
        <a href="result.php">📊 My Result</a>
        <a href="class_results.php">👥 Class</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</nav>

<main>
    <div class="top-bar">
        <div>
            <h1>👥 Class Results — <?= htmlspecialchars($class) ?></h1>
            <p class="sub">You can only view results for your class</p>
        </div>
        <a href="?semester=<?= $semester ?>&download=1" class="btn btn-gold">
            📥 Download Excel
        </a>
    </div>

    <div class="sem-bar">
        <a href="?" class="sem-btn <?= $semester==0?'active':'' ?>">All</a>
        <?php foreach ($sems as $s): ?>
        <a href="?semester=<?=$s?>" class="sem-btn <?= $semester==$s?'active':'' ?>">Sem <?=$s?></a>
        <?php endforeach; ?>
    </div>

    <div class="result-table-card">
        <div class="card-head">
            <span>📊 <?= count($results) ?> Records</span>
            <span style="color:#7a8aaa;font-size:13px;font-weight:400">Descending order by percentage</span>
        </div>
        <?php if ($results): ?>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Sem</th>
                    <th>Total</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $i => $r):
                    $rankClass = $i===0?'rank-1':($i===1?'rank-2':($i===2?'rank-3':''));
                    $g = $r['Grade'];
                    $gc = $g==='A+'?'g-ap':($g==='A'?'g-a':($g==='B+'?'g-bp':($g==='B'?'g-b':($g==='C'?'g-c':'g-f'))));
                    // Blur other students' names
                    $isMe = $r['StudentID'] === $_SESSION['studentID'];
                ?>
                <tr>
                    <td><span class="rank <?=$rankClass?>"><?= $i+1 ?></span></td>
                    <td><?= htmlspecialchars($r['StudentID']) ?></td>
                    <td class="<?= !$isMe ? 'blurred-name' : '' ?>" style="<?= $isMe ? 'font-weight:600' : '' ?>">
                        <?= htmlspecialchars($r['Name']) ?>
                    </td>
                    <td><?= $r['Semester'] ?></td>
                    <td><?= $r['TotalMarks'] ?>/500</td>
                    <td><strong><?= $r['Percentage'] ?>%</strong></td>
                    <td><span class="grade <?=$gc?>"><?= htmlspecialchars($g) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="padding:60px;text-align:center;color:#7a8aaa;">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <p>Class results are not available for this semester.</p>
        </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
