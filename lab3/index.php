<?php
$questions = [
    1 => 'Car Class, Encapsulation, Inheritance & Interface',
    2 => 'Bicycle Class',
    3 => 'Student and PartTimeStudent Classes',
    4 => 'Product Class with Constructor Validation',
    5 => 'HasInfo Interface, Address, Phone & User',
    6 => 'User, AdminUser & Customer Classes',
    7 => 'Shape Interface · Circle & Square',
    8 => 'jQuery Effects',
    9 => 'jQuery Registration Form Validation',
    10 => 'AJAX Login with jQuery & PHP',
    11 => 'AJAX · Display bca.txt Content (XMLHttpRequest)',
    12 => 'AJAX · Movies API Table',
    13 => 'AJAX Username Availability (XMLHttpRequest)',
    14 => 'AJAX Country & City Dropdown (XMLHttpRequest)',
    15 => 'AJAX · Display bca.txt Content (jQuery AJAX)',
    16 => 'CMS Report · WordPress & Joomla Installation',
    17 => 'CMS Report · Create Post and Page',
    18 => 'CMS Report · Create and Manage Menus',
    19 => 'Blog Website Using WordPress',
];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 3 · PHP OOP, jQuery, AJAX & CMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <a href="../index.html">← All Labs</a>
    <span class="crumb">Lab 3 · PHP OOP, jQuery, AJAX &amp; CMS</span>
    <nav><a href="../index.html">Home</a></nav>
  </header>

  <section class="hero" style="padding-top:34px;padding-bottom:8px;">
    <span class="eyebrow">Lab Set 03</span>
    <h1>PHP OOP, jQuery, AJAX &amp; CMS</h1>
    <p>19 solved questions. Click any question to open its live page and output.</p>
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
    <section class="card">
      <h2 class="section-title" style="margin-bottom:6px">Question 19 · Blog Website</h2>
      <p class="muted" style="margin:0 0 10px">The WordPress blog is available at <span class="mono">http://localhost:8000/lab3/wordpress/</span>.</p>
      <a class="btn primary" href="wordpress/" target="_blank">Open BCA Tech Blog (WordPress) →</a>
    </section>
  </main>

  <footer class="footer">Lab 3 · PHP OOP, jQuery, AJAX &amp; CMS · Scripting Language Lab</footer>
</body>
</html>
