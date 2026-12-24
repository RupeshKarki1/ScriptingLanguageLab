<?php
require_once __DIR__ . '/common.php';

function sumWithTriple(int $a, int $b): int
{
    $sum = $a + $b;
    return $a === $b ? $sum * 3 : $sum;
}

$a = $_POST['a'] ?? '5';
$b = $_POST['b'] ?? '5';
$error = '';
$result = null;

if (!is_numeric($a) || !is_numeric($b)) {
    $error = 'Please enter valid integers.';
} else {
    $a = (int)$a;
    $b = (int)$b;
    $result = sumWithTriple($a, $b);
}

page_start(15, 'Sum or Triple the Sum', <<<'HTML'
Write a PHP program to compute the sum of the two given integer values. If the two values are the same, then return triple their sum.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:700px">
  <div>
    <label for="a">First integer</label>
    <input type="number" step="1" id="a" name="a" value="<?= e($a) ?>">
  </div>
  <div>
    <label for="b">Second integer</label>
    <input type="number" step="1" id="b" name="b" value="<?= e($b) ?>">
  </div>
  <div class="full">
    <button type="submit" class="btn primary">Calculate</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-3 mt-18">
    <?php stat_box('First Value', e($a), 'mono'); ?>
    <?php stat_box('Second Value', e($b), 'mono'); ?>
    <?php stat_box('Result', e($result), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?php if ($a === $b): ?><?= e("Both values are same: sum = {$a} + {$b} = " . ($a + $b) . "\nTriple the sum = (" . ($a + $b) . ") × 3 = {$result}") ?><?php else: ?><?= e("Values are different: sum = {$a} + {$b} = {$result}") ?><?php endif; ?></pre>
  </div>
  <div class="note">Examples: (5, 5) → 30 &nbsp;·&nbsp; (4, 7) → 11</div>
<?php endif; ?>
<?php
demo_end();
page_end(15, 'Sum or Triple the Sum');
