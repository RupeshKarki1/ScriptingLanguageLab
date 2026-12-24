<?php
require_once __DIR__ . '/common.php';

function largestOfThree(int $a, int $b, int $c): int
{
    $largest = $a;
    if ($b > $largest) {
        $largest = $b;
    }
    if ($c > $largest) {
        $largest = $c;
    }
    return $largest;
}

$a = $_POST['a'] ?? '12';
$b = $_POST['b'] ?? '45';
$c = $_POST['c'] ?? '7';
$error = '';
$largest = null;

if (!is_numeric($a) || !is_numeric($b) || !is_numeric($c)) {
    $error = 'Please enter three valid integers.';
} else {
    $a = (int)$a;
    $b = (int)$b;
    $c = (int)$c;
    $largest = largestOfThree($a, $b, $c);
}

page_start(21, 'Largest Among Three Integers', <<<'HTML'
Write a PHP program to check the largest number among three given integers.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:760px">
  <div>
    <label for="a">First integer</label>
    <input type="number" step="1" id="a" name="a" value="<?= e($a) ?>">
  </div>
  <div>
    <label for="b">Second integer</label>
    <input type="number" step="1" id="b" name="b" value="<?= e($b) ?>">
  </div>
  <div>
    <label for="c">Third integer</label>
    <input type="number" step="1" id="c" name="c" value="<?= e($c) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Find Largest</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-4 mt-18">
    <?php stat_box('First', e($a), 'mono'); ?>
    <?php stat_box('Second', e($b), 'mono'); ?>
    <?php stat_box('Third', e($c), 'mono'); ?>
    <?php stat_box('Largest', e($largest), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("largestOfThree({$a}, {$b}, {$c}) → {$largest}") ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(21, 'Largest Among Three Integers');
