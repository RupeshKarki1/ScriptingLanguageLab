<?php
require_once __DIR__ . '/common.php';

// Define PI as a constant
define('PI', 3.14159265358979);

$radius = isset($_POST['radius']) && $_POST['radius'] !== '' ? (float)$_POST['radius'] : 7.0;
$error = '';
$area = null;
$circumference = null;

if ($radius < 0) {
    $error = 'Radius cannot be negative. Please enter a non-negative value.';
} else {
    $area = PI * $radius * $radius;
    $circumference = 2 * PI * $radius;
}

page_start(2, 'Area of a Circle', <<<'HTML'
Calculate area of circle taking radius input and defining value of PI as constant value.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:560px">
  <div>
    <label for="radius">Radius (r)</label>
    <input type="number" step="any" min="0" id="radius" name="radius" value="<?= e($radius) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Calculate Area</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-3 mt-18">
    <?php stat_box('Constant PI', e(PI), 'mono brand'); ?>
    <?php stat_box('Radius', e($radius), 'mono'); ?>
    <?php stat_box('Area of Circle (πr²)', e(number_format($area, 2)), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("PI = " . PI . "\nRadius = {$radius}\nArea = PI × r² = " . PI . " × {$radius} × {$radius} = " . number_format($area, 2) . "\nCircumference = 2 × PI × r = " . number_format($circumference, 2)) ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(2, 'Area of a Circle');
