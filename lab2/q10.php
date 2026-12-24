<?php
require_once __DIR__ . '/common.php';

function recursiveLength(string $str): int
{
    if ($str === '') {
        return 0;
    }
    return 1 + recursiveLength(substr($str, 1));
}

$text = $_POST['text'] ?? 'Scripting';
$length = recursiveLength($text);

page_start(10, 'Recursive String Length', <<<'HTML'
Write a function that returns the length of a string. Make your function recursive.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:620px">
  <div>
    <label for="text">Enter a string</label>
    <input type="text" id="text" name="text" value="<?= e($text) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Find Length</button>
  </div>
</form>

<div class="grid-2 mt-18">
  <?php stat_box('String', e('"' . $text . '"'), 'mono'); ?>
  <?php stat_box('Recursive Length', e($length), 'brand'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("recursiveLength(\"{$text}\")\n  → 1 + recursiveLength(\"" . substr($text, 1) . "\")\n  → ...\n  → {$length}") ?></pre>
</div>
<div class="note">Base case: an empty string has length 0. Recursive case: length = 1 + length of the string without its first character.</div>
<?php
demo_end();
page_end(10, 'Recursive String Length');
