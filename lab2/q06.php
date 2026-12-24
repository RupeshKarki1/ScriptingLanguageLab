<?php
require_once __DIR__ . '/common.php';

function ageInDays(int $age): int
{
    return $age * 365;
}

$age = isset($_POST['age']) && $_POST['age'] !== '' ? (int)$_POST['age'] : 25;
$error = '';
$days = null;

if ($age < 0) {
    $error = 'Age cannot be negative.';
} else {
    $days = ageInDays($age);
}

page_start(6, 'Age in Days', <<<'HTML'
Create a function that takes the age in years and returns the age in days.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:560px">
  <div>
    <label for="age">Age (in years)</label>
    <input type="number" step="1" min="0" id="age" name="age" value="<?= e($age) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Convert to Days</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-2 mt-18">
    <?php stat_box('Age in Years', e($age) . ' years', 'mono'); ?>
    <?php stat_box('Age in Days', e(number_format($days)) . ' days', 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("ageInDays({$age}) = {$age} × 365 = {$days} days") ?></pre>
  </div>
  <div class="note">The function uses 1 year = 365 days (standard textbook formula).</div>
<?php endif; ?>
<?php
demo_end();
page_end(6, 'Age in Days');
