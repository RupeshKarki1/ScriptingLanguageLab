<?php
$questions = [
    1 => 'PHP Variables and Data Types',
    2 => 'Area of a Circle',
    3 => 'Convert Minutes to Seconds',
    4 => 'Sum of Two Numbers',
    5 => 'Area of a Triangle',
    6 => 'Age in Days',
    7 => 'Football Team Points',
    8 => 'Equal String Length Check',
    9 => 'Divisible by 5',
    10 => 'Recursive String Length',
    11 => 'Area of Triangle or Parallelogram',
    12 => 'Index of a String in an Array',
    13 => 'Value at a Given Index',
    14 => 'Cars Needed to Seat People',
    15 => 'Sum or Triple the Sum',
    16 => 'Absolute Difference from 51',
    17 => 'Add "if" at the Front',
    18 => '4 Copies of First 2 Characters',
    19 => 'Add Last Character at Front and Back',
    20 => 'Add First 3 Characters at Front and Back',
    21 => 'Largest Among Three Integers',
    22 => 'Uppercase Last 3 Characters',
    23 => 'Display Array in HTML Table',
    24 => 'Student Mark Sheet Table',
    25 => 'Login Form Validation',
    26 => 'Session and Cookie Login',
    27 => 'Upload CV (PDF & DOCS)',
    28 => 'Upload Profile Image (PNG & JPEG)',
    29 => 'Validate and Register User',
    30 => 'MySQL CRUD · Records',
    31 => 'MySQL CRUD · Courses & Students',
    32 => 'Generate Student Mark Sheet',
    33 => 'Send Email Notification',
    34 => 'Simple Interest Calculator',
    35 => 'File Handling Operations',
    36 => 'Annual Income Tax Calculator (FY 2083/84)',
    37 => 'Server-side Form Validation',
];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 2 · PHP Practice Questions</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <a href="../index.html">← All Labs</a>
    <span class="crumb">Lab 2 · PHP</span>
    <nav><a href="../index.html">Home</a></nav>
  </header>

  <section class="hero" style="padding-top:34px;padding-bottom:8px;">
    <span class="eyebrow">Lab Set 02</span>
    <h1>PHP Practice Questions</h1>
    <p>37 solved PHP questions. Click any question to open its live page and output.</p>
  </section>

  <main class="page" style="padding-top:12px">
    <section class="card">
      <div class="q-grid">
        <?php foreach ($questions as $num => $title): ?>
          <a class="q-link" href="q<?= str_pad((string)$num, 2, '0', STR_PAD_LEFT) ?>.php">
            <span class="n"><?= str_pad((string)$num, 2, '0', STR_PAD_LEFT) ?></span>
            <span class="t"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="footer">Lab 2 · PHP · Scripting Language Lab</footer>
</body>
</html>
