<?php
// upload.php — Admin PDF Upload Page
// Admin uploads PDF files containing student results
require_once 'db.php';

// Admin check (simple — use role-based access in production)
if (!isset($_SESSION['studentID'])) {
    header("Location: login.php"); exit;
}

$message = "";
$msgType = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf'])) {
    $file    = $_FILES['pdf'];
    $allowed = ['application/pdf'];

    // Validation
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "❌ File upload error. Try again.";
        $msgType = "error";
    } elseif (!in_array($file['type'], $allowed)) {
        $message = "❌ Only PDF files are allowed!";
        $msgType = "error";
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $message = "❌ File size should not exceed 5MB.";
        $msgType = "error";
    } else {
        // Save file
        $uploadDir  = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $filename   = uniqid('result_') . '.pdf';
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            // ---- PDF Parsing (Smalot/PdfParser) ----
            // First run: composer require smalot/pdfparser
            if (file_exists('vendor/autoload.php')) {
                require 'vendor/autoload.php';
                $parser = new \Smalot\PdfParser\Parser();
                $pdf    = $parser->parseFile($uploadPath);
                $text   = $pdf->getText();

                // ---- Text Parsing Logic ----
                // Expected format: StudentID|Name|Semester|Class|S1|S2|S3|S4|S5
                // (Modify based on your PDF format)
                $lines   = explode("\n", $text);
                $inserted = 0;

                foreach ($lines as $line) {
                    $line = trim($line);
                    if (empty($line) || str_starts_with($line, '#')) continue;

                    $parts = array_map('trim', explode('|', $line));
                    if (count($parts) < 9) continue;

                    [$sid, $sname, $sem, $class, $s1, $s2, $s3, $s4, $s5] = $parts;
                    $total = $s1 + $s2 + $s3 + $s4 + $s5;
                    $pct   = round($total / 5, 2);
                    $grade = $pct >= 90 ? 'A+' : ($pct >= 80 ? 'A' : ($pct >= 70 ? 'B+' : ($pct >= 60 ? 'B' : ($pct >= 50 ? 'C' : 'F'))));

                    $stmt = mysqli_prepare($conn,
                        "INSERT INTO Results (StudentID,Name,Semester,Class,Subject1,Subject2,Subject3,Subject4,Subject5,TotalMarks,Percentage,Grade)
                         VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
                         ON DUPLICATE KEY UPDATE TotalMarks=VALUES(TotalMarks)"
                    );
                    mysqli_stmt_bind_param($stmt, "ssissiiiidss",
                        $sid, $sname, $sem, $class, $s1, $s2, $s3, $s4, $s5, $total, $pct, $grade
                    );
                    if (mysqli_stmt_execute($stmt)) $inserted++;
                }

                $message = "✅ PDF processed! $inserted records saved to database.";
                $msgType = "success";
            } else {
                // Composer not installed — manual demo mode
                $message = "⚠️ PDF saved! (Install parser library: <code>composer require smalot/pdfparser</code>)";
                $msgType = "warning";
            }
        } else {
            $message = "❌ File could not be saved. Check permissions.";
            $msgType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Results — MAIT Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0a1628; --blue:#1a3a6b; --accent:#e8a020; --green:#2ecc71; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:#f0f4ff; min-height:100vh; }
        nav {
            background: var(--navy); padding: 0 40px;
            display: flex; align-items: center; justify-content: space-between; height: 64px;
        }
        .nav-logo { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; color:white; }
        .nav-logo span { color:var(--accent); }
        nav a { color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px; padding:8px 14px;
                border-radius:8px; transition:all 0.2s; }
        nav a:hover { color:white; background:rgba(255,255,255,0.08); }

        main { max-width: 700px; margin: 50px auto; padding: 0 20px; }
        h1 { font-family:'Syne',sans-serif; font-size:26px; font-weight:800; color:var(--navy); margin-bottom:8px; }
        .sub { color:#7a8aaa; font-size:14px; margin-bottom:32px; }

        .upload-card {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 24px rgba(10,22,40,0.08);
        }

        .drop-zone {
            border: 2px dashed #c8d5e8;
            border-radius: 12px;
            padding: 60px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 24px;
            position: relative;
        }
        .drop-zone:hover, .drop-zone.dragover {
            border-color: var(--accent);
            background: rgba(232,160,32,0.04);
        }
        .drop-zone input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .drop-icon { font-size: 48px; margin-bottom: 12px; }
        .drop-zone h3 { font-family:'Syne',sans-serif; color:var(--navy); margin-bottom:6px; }
        .drop-zone p { color:#7a8aaa; font-size:13px; }
        #filename { color:var(--accent); font-weight:600; margin-top:8px; font-size:14px; }

        .semester-select {
            margin-bottom: 24px;
        }
        label { display:block; color:#7a8aaa; font-size:12px; font-weight:600; text-transform:uppercase;
                letter-spacing:0.8px; margin-bottom:8px; }
        select {
            width:100%; padding:12px 16px; border:1px solid #d4dff0; border-radius:10px;
            font-family:'DM Sans',sans-serif; font-size:15px; color:var(--navy); outline:none;
            background:white; transition:border-color 0.2s;
        }
        select:focus { border-color:var(--accent); }

        .submit-btn {
            width:100%; padding:15px; background:var(--navy); color:white;
            border:none; border-radius:10px; font-family:'Syne',sans-serif;
            font-size:15px; font-weight:700; cursor:pointer; transition:all 0.2s;
        }
        .submit-btn:hover { background:var(--blue); transform:translateY(-1px); }

        .msg { padding:14px 18px; border-radius:10px; margin-bottom:24px; font-size:14px; }
        .msg.success { background:#d5f5e3; color:#1a7a45; border:1px solid #a9dfbf; }
        .msg.error   { background:#fde8e8; color:#c0392b; border:1px solid #f5b7b1; }
        .msg.warning { background:#fef9e7; color:#7d6608; border:1px solid #f9e79f; }

        .format-hint {
            background:#f7f9ff; border-radius:10px; padding:16px 20px; margin-top:20px;
        }
        .format-hint h4 { font-family:'Syne',sans-serif; color:var(--navy); margin-bottom:8px; font-size:13px; }
        .format-hint code { font-size:12px; color:#5a6aaa; line-height:1.8; display:block; }
    </style>
</head>
<body>
<nav>
    <div class="nav-logo">MAIT <span>Admin</span></div>
    <div>
        <a href="result.php">📊 Results</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<main>
    <h1>📤 Upload Result PDF</h1>
    <p class="sub">Admin panel — Extract result data from PDF and store in database</p>

    <?php if ($message): ?>
    <div class="msg <?= $msgType ?>"><?= $message ?></div>
    <?php endif; ?>

    <div class="upload-card">
        <form method="POST" enctype="multipart/form-data">
            <div class="drop-zone" id="dropZone">
                <input type="file" name="pdf" id="pdfInput" accept=".pdf">
                <div class="drop-icon">📄</div>
                <h3>Drop PDF file here</h3>
                <p>or click to select</p>
                <div id="filename"></div>
            </div>

            <div class="semester-select">
                <label>Semester</label>
                <select name="semester">
                    <?php for ($i=1;$i<=8;$i++): ?>
                    <option value="<?=$i?>">Semester <?=$i?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <button type="submit" class="submit-btn">⚡ Upload and Parse</button>
        </form>

        <div class="format-hint">
            <h4>📋 Expected PDF Format (pipe-separated)</h4>
            <code>
                StudentID | Name | Semester | Class | Sub1 | Sub2 | Sub3 | Sub4 | Sub5<br>
                STU001 | Rahul Sharma | 6 | 6AIML-A | 85 | 79 | 91 | 88 | 84
            </code>
        </div>
    </div>
</main>

<script>
// Display file name
document.getElementById('pdfInput').addEventListener('change', function() {
    const name = this.files[0]?.name || '';
    document.getElementById('filename').textContent = name ? '✅ ' + name : '';
});

// Drag and drop
const dz = document.getElementById('dropZone');
dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });
dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
dz.addEventListener('drop', e => {
    e.preventDefault(); dz.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) {
        const input = document.getElementById('pdfInput');
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        document.getElementById('filename').textContent = '✅ ' + file.name;
    }
});
</script>
</body>
</html>
