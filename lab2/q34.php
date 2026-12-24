<?php
require_once __DIR__ . '/common.php';

$principal = $_POST['principal'] ?? '50000';
$rate = $_POST['rate'] ?? '10';
$time = $_POST['time'] ?? '3';
$error = '';
$interest = null;
$totalAmount = null;

if (!is_numeric($principal) || !is_numeric($rate) || !is_numeric($time) ||
    (float)$principal < 0 || (float)$rate < 0 || (float)$time < 0) {
    $error = 'Principal, rate and time must be non-negative numbers.';
} else {
    $p = (float)$principal;
    $r = (float)$rate;
    $t = (float)$time;
    $interest = ($p * $r * $t) / 100;
    $totalAmount = $p + $interest;
}

page_start(34, 'Simple Interest Calculator', <<<'HTML'
Write PHP script to calculate simple interest using form.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:820px">
  <div>
    <label for="principal">Principal Amount (P)</label>
    <input type="number" step="any" min="0" id="principal" name="principal" value="<?= e($principal) ?>">
  </div>
  <div>
    <label for="rate">Rate of Interest (R % per year)</label>
    <input type="number" step="any" min="0" id="rate" name="rate" value="<?= e($rate) ?>">
  </div>
  <div>
    <label for="time">Time (T years)</label>
    <input type="number" step="any" min="0" id="time" name="time" value="<?= e($time) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Calculate Simple Interest</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-3 mt-18">
    <?php stat_box('Simple Interest (SI)', 'Rs. ' . number_format($interest, 2), 'brand'); ?>
    <?php stat_box('Total Amount (P + SI)', 'Rs. ' . number_format($totalAmount, 2), 'green'); ?>
    <?php stat_box('Formula', 'SI = (P × R × T) / 100', 'mono'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("Principal (P) = Rs. {$principal}\nRate (R) = {$rate}% per year\nTime (T) = {$time} years\nSimple Interest = (P × R × T) / 100 = ({$principal} × {$rate} × {$time}) / 100 = Rs. " . number_format($interest, 2) . "\nTotal Amount = P + SI = Rs. " . number_format($totalAmount, 2)) ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(34, 'Simple Interest Calculator');
