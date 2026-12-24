<?php
require_once __DIR__ . '/common.php';

function repeatFirstTwo(string $str): string
{
    if (strlen($str) < 2) {
        return $str;
    }
    return str_repeat(substr($str, 0, 2), 4);
}

$text = $_POST['text'] ?? 'JS';
$result = repeatFirstTwo($text);
$samples = ['C Sharp', 'JS', 'a'];

page_start(18, '4 Copies of First 2 Characters', <<<'HTML'
Write a PHP program to create a new string which is 4 copies of the 2 front characters of a given string. If the given string length is less than 2 return the original string.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:660px">
  <div>
    <label for="text">Enter a string</label>
    <input type="text" id="text" name="text" value="<?= e($text) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Generate String</button>
  </div>
</form>

<div class="grid-2 mt-18">
  <?php stat_box('Input String', e('"' . $text . '"'), 'mono'); ?>
  <?php stat_box('Output String', e('"' . $result . '"'), 'brand'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("repeatFirstTwo(\"{$text}\") → \"" . $result . "\"") ?></pre>
</div>
<div class="output">
  <h3>Sample Inputs and Outputs</h3>
  <table class="data compact-table">
    <thead><tr><th>Sample Input</th><th>Sample Output</th></tr></thead>
    <tbody>
      <?php foreach ($samples as $sample): ?>
        <tr><td class="mono">"<?= e($sample) ?>"</td><td class="mono">"<?= e(repeatFirstTwo($sample)) ?>"</td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
demo_end();
page_end(18, '4 Copies of First 2 Characters');
