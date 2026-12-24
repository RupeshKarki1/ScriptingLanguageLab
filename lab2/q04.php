<?php
require_once __DIR__ . '/common.php';

function addNumbers(float $a, float $b): float
{
    return $a + $b;
}

$a = isset($_POST['a']) && $_POST['a'] !== '' ? (float)$_POST['a'] : 12;
$b = isset($_POST['b']) && $_POST['b'] !== '' ? (float)$_POST['b'] : 8;
$sum = addNumbers($a, $b);

page_start(4, 'Sum of Two Numbers', <<<'HTML'
Create a function that takes two numbers as arguments and returns their sum.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:700px">
  <div>
    <label for="a">First number</label>
    <input type="number" step="any" id="a" name="a" value="<?= e($a) ?>">
  </div>
  <div>
    <label for="b">Second number</label>
    <input type="number" step="any" id="b" name="b" value="<?= e($b) ?>">
  </div>
  <div class="full">
    <button type="submit" class="btn primary">Calculate Sum</button>
  </div>
</form>

<div class="grid-3 mt-18">
  <?php stat_box('First Number', e($a), 'mono'); ?>
  <?php stat_box('Second Number', e($b), 'mono'); ?>
  <?php stat_box('Sum', e($sum), 'brand'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("addNumbers({$a}, {$b}) = {$a} + {$b} = {$sum}") ?></pre>
</div>
<?php
demo_end();
page_end(4, 'Sum of Two Numbers');
