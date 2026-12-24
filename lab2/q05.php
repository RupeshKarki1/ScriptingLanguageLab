<?php
require_once __DIR__ . '/common.php';

function triangleArea(float $base, float $height): float
{
    return 0.5 * $base * $height;
}

$base = isset($_POST['base']) && $_POST['base'] !== '' ? (float)$_POST['base'] : 10;
$height = isset($_POST['height']) && $_POST['height'] !== '' ? (float)$_POST['height'] : 6;
$error = '';
$area = null;

if ($base < 0 || $height < 0) {
    $error = 'Base and height cannot be negative.';
} else {
    $area = triangleArea($base, $height);
}

page_start(5, 'Area of a Triangle', <<<'HTML'
Write a function that takes the base and height of a triangle and return its area.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:700px">
  <div>
    <label for="base">Base</label>
    <input type="number" step="any" min="0" id="base" name="base" value="<?= e($base) ?>">
  </div>
  <div>
    <label for="height">Height</label>
    <input type="number" step="any" min="0" id="height" name="height" value="<?= e($height) ?>">
  </div>
  <div class="full">
    <button type="submit" class="btn primary">Calculate Area</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-3 mt-18">
    <?php stat_box('Base', e($base), 'mono'); ?>
    <?php stat_box('Height', e($height), 'mono'); ?>
    <?php stat_box('Area of Triangle', e($area), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("triangleArea({$base}, {$height}) = ½ × base × height = 0.5 × {$base} × {$height} = {$area}") ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(5, 'Area of a Triangle');
