<?php
require_once __DIR__ . '/common.php';

function sameLength(string $first, string $second): bool
{
    return strlen($first) === strlen($second);
}

$first = $_POST['first'] ?? 'Hello';
$second = $_POST['second'] ?? 'World';
$result = sameLength($first, $second);
$len1 = strlen($first);
$len2 = strlen($second);

page_start(8, 'Equal String Length Check', <<<'HTML'
Create a function that takes two strings as arguments and returns <span class="mono">true</span> or <span class="mono">false</span> depending on whether the total number of characters in the first string is equal to the total number of characters in the second string.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:760px">
  <div>
    <label for="first">First string</label>
    <input type="text" id="first" name="first" value="<?= e($first) ?>">
  </div>
  <div>
    <label for="second">Second string</label>
    <input type="text" id="second" name="second" value="<?= e($second) ?>">
  </div>
  <div class="full">
    <button type="submit" class="btn primary">Compare String Lengths</button>
  </div>
</form>

<div class="grid-3 mt-18">
  <?php stat_box('Length of First String', e($len1) . ' characters', 'mono'); ?>
  <?php stat_box('Length of Second String', e($len2) . ' characters', 'mono'); ?>
  <?php stat_box('Result', $result ? 'true' : 'false', $result ? 'green' : 'red'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("sameLength(\"{$first}\", \"{$second}\")\n  → " . ($result ? 'true' : 'false') . "  (strlen = {$len1}, strlen = {$len2})") ?></pre>
</div>
<?php
demo_end();
page_end(8, 'Equal String Length Check');
