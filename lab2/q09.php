<?php
require_once __DIR__ . '/common.php';

function isDivisibleByFive(int $number): bool
{
    return $number % 5 === 0;
}

$number = isset($_POST['number']) && $_POST['number'] !== '' ? (int)$_POST['number'] : 25;
$result = isDivisibleByFive($number);
$examples = [5, 12, 25, 33, 40];

page_start(9, 'Divisible by 5', <<<'HTML'
Create a function that returns <span class="mono">true</span> if an integer is evenly divisible by 5, and <span class="mono">false</span> otherwise.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:560px">
  <div>
    <label for="number">Enter an integer</label>
    <input type="number" step="1" id="number" name="number" value="<?= e($number) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Check Divisibility</button>
  </div>
</form>

<div class="grid-2 mt-18">
  <?php stat_box('Number', e($number), 'mono'); ?>
  <?php stat_box('Divisible by 5?', $result ? 'true' : 'false', $result ? 'green' : 'red'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("isDivisibleByFive({$number}) = ({$number} % 5 === 0) → " . ($result ? 'true' : 'false')) ?></pre>
</div>
<div class="output">
  <h3>More Examples</h3>
  <div class="chip-list">
    <?php foreach ($examples as $ex): ?>
      <span class="chip <?= isDivisibleByFive($ex) ? 'green' : 'red' ?>"><?= $ex ?> → <?= isDivisibleByFive($ex) ? 'true' : 'false' ?></span>
    <?php endforeach; ?>
  </div>
</div>
<?php
demo_end();
page_end(9, 'Divisible by 5');
