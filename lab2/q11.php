<?php
require_once __DIR__ . '/common.php';

function shapeArea(float $base, float $height, string $shape): ?float
{
    if ($shape === 'triangle') {
        return 0.5 * $base * $height;
    }
    if ($shape === 'parallelogram') {
        return $base * $height;
    }
    return null;
}

$base = $_POST['base'] ?? '10';
$height = $_POST['height'] ?? '6';
$shape = $_POST['shape'] ?? 'triangle';
$error = '';
$area = null;

if (!is_numeric($base) || !is_numeric($height) || (float)$base < 0 || (float)$height < 0) {
    $error = 'Base and height must be non-negative numbers.';
} else {
    $area = shapeArea((float)$base, (float)$height, $shape);
    if ($area === null) {
        $error = 'Shape must be either "triangle" or "parallelogram".';
    }
}

page_start(11, 'Area of Triangle or Parallelogram', <<<'HTML'
Write a function that accepts base (decimal), height (decimal) and shape ("triangle", "parallelogram") as input and calculates the area of that shape.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:760px">
  <div>
    <label for="shape">Shape</label>
    <select id="shape" name="shape">
      <option value="triangle" <?= $shape === 'triangle' ? 'selected' : '' ?>>Triangle</option>
      <option value="parallelogram" <?= $shape === 'parallelogram' ? 'selected' : '' ?>>Parallelogram</option>
    </select>
  </div>
  <div>
    <label for="base">Base</label>
    <input type="number" step="any" min="0" id="base" name="base" value="<?= e($base) ?>">
  </div>
  <div>
    <label for="height">Height</label>
    <input type="number" step="any" min="0" id="height" name="height" value="<?= e($height) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Calculate Area</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-4 mt-18">
    <?php stat_box('Shape', ucfirst($shape), 'brand'); ?>
    <?php stat_box('Base', e($base), 'mono'); ?>
    <?php stat_box('Height', e($height), 'mono'); ?>
    <?php stat_box('Area', e($area), 'green'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("shapeArea({$base}, {$height}, \"{$shape}\")\nRule: " . ($shape === 'triangle' ? 'Area = ½ × base × height' : 'Area = base × height') . "\nArea = {$area}") ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(11, 'Area of Triangle or Parallelogram');
