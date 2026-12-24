<?php
/**
 * Shared helpers for Lab 3 (PHP OOP, jQuery, AJAX & CMS) pages.
 */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function qnum(int $n): string
{
    return str_pad((string)$n, 2, '0', STR_PAD_LEFT);
}

function page_start(int $num, string $title, string $questionHtml, string $extraClass = ''): void
{
    $prev = $num > 1 ? sprintf('q%02d.php', $num - 1) : null;
    $next = $num < 19 ? sprintf('q%02d.php', $num + 1) : null;
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Q<?= $num ?> · <?= e($title) ?> · Lab 3</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <a href="index.php">← Lab 3</a>
    <span class="crumb">Question <?= qnum($num) ?> · Lab 3</span>
    <nav>
      <?php if ($prev): ?><a href="<?= $prev ?>">← Prev</a><?php endif; ?>
      <?php if ($next): ?><a href="<?= $next ?>">Next →</a><?php endif; ?>
    </nav>
  </header>

  <main class="page <?= e($extraClass) ?>">
    <section class="card question-card">
      <span class="q-label">Question <?= qnum($num) ?> · Lab 3</span>
      <h1><?= e($title) ?></h1>
      <div class="question"><?= $questionHtml ?></div>
    </section>
<?php
}

function demo_start(string $heading = 'Live Demo'): void
{
    echo '<section class="card demo"><h2>' . e($heading) . '</h2>';
}

function demo_end(): void
{
    echo '</section>';
}

function page_end(int $num, string $title): void
{
    ?>
  </main>
  <footer class="footer">Lab 3 · PHP OOP, jQuery &amp; AJAX · Question <?= qnum($num) ?> · <?= e($title) ?></footer>
</body>
</html>
<?php
}

function stat_box(string $label, string $value, string $class = ''): void
{
    echo '<div class="stat"><div class="k">' . e($label) . '</div><div class="v ' . e($class) . '">' . $value . '</div></div>';
}
