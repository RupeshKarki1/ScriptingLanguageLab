<?php
require_once __DIR__ . '/common.php';

function differenceFrom51(int $n): int
{
    $difference = abs($n - 51);
    return $n > 51 ? $difference * 3 : $difference;
}

$n = $_POST['n'] ?? '60';
$error = '';
$result = null;

if (!is_numeric($n)) {
    $error = 'Please enter a valid integer.';
} else {
    $n = (int)$n;
    $result = differenceFrom51($n);
}

$difference = is_numeric($n) ? abs((int)$n - 51) : 0;

page_start(16, 'Absolute Difference from 51', <<<'HTML'
Write a PHP program to get the absolute difference between <span class="mono">n</span> and 51. If <span class="mono">n</span> is greater than 51 return triple the absolute difference.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:560px">
  <div>
    <label for="n">Enter integer n</label>
    <input type="number" step="1" id="n" name="n" value="<?= e($n) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Calculate</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-3 mt-18">
    <?php stat_box('n', e($n), 'mono'); ?>
    <?php stat_box('|n − 51|', e($difference), 'mono'); ?>
    <?php stat_box('Final Result', e($result), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("n = {$n}\n|{$n} - 51| = {$difference}\n" . ($n > 51 ? "Since n > 51: triple the difference = {$difference} × 3 = {$result}" : "Since n <= 51: result = {$result}")) ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(16, 'Absolute Difference from 51');
