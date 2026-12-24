<?php
require_once __DIR__ . '/common.php';

function carsNeeded(int $people): int
{
    return (int)ceil($people / 5);
}

$people = $_POST['people'] ?? '17';
$error = '';
$cars = null;

if (!preg_match('/^\d+$/', trim((string)$people))) {
    $error = 'Number of people must be a non-negative integer.';
} else {
    $people = (int)$people;
    $cars = carsNeeded($people);
}

page_start(14, 'Cars Needed to Seat People', <<<'HTML'
A typical car can hold four passengers and one driver, allowing five people to travel around. Given <span class="mono">n</span> number of people, return how many cars are needed to seat everyone comfortably.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:560px">
  <div>
    <label for="people">Number of people (n)</label>
    <input type="number" min="0" step="1" id="people" name="people" value="<?= e($people) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Calculate Cars</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-2 mt-18">
    <?php stat_box('People', e($people), 'mono'); ?>
    <?php stat_box('Cars Needed', e($cars), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("Each car seats 5 people (4 passengers + 1 driver).\ncarsNeeded({$people}) = ceil({$people} / 5) = {$cars} cars") ?></pre>
  </div>
  <div class="note">For 17 people: ceil(17 / 5) = ceil(3.4) = 4 cars (3 full cars + 1 car with 2 people).</div>
<?php endif; ?>
<?php
demo_end();
page_end(14, 'Cars Needed to Seat People');
