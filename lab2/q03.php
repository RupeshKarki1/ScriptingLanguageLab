<?php
require_once __DIR__ . '/common.php';

function minutesToSeconds(int $minutes): int
{
    return $minutes * 60;
}

$minutes = isset($_POST['minutes']) && $_POST['minutes'] !== '' ? (int)$_POST['minutes'] : 5;
$error = '';
$seconds = null;

if ($minutes < 0) {
    $error = 'Minutes cannot be negative.';
} else {
    $seconds = minutesToSeconds($minutes);
}

page_start(3, 'Convert Minutes to Seconds', <<<'HTML'
Write a function that takes an integer minutes and converts it to seconds.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:560px">
  <div>
    <label for="minutes">Minutes</label>
    <input type="number" step="1" min="0" id="minutes" name="minutes" value="<?= e($minutes) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Convert to Seconds</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-2 mt-18">
    <?php stat_box('Minutes', e($minutes) . ' min', 'mono'); ?>
    <?php stat_box('Seconds', e($seconds) . ' sec', 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("minutesToSeconds({$minutes}) = {$minutes} × 60 = {$seconds} seconds") ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(3, 'Convert Minutes to Seconds');
