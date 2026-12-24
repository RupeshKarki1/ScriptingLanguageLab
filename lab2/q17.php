<?php
require_once __DIR__ . '/common.php';

function prefixIf(string $str): string
{
    if (substr($str, 0, 2) === 'if') {
        return $str;
    }
    return 'if ' . $str;
}

$text = $_POST['text'] ?? 'else';
$result = prefixIf($text);
$samples = ['if else', 'else', 'if'];

page_start(17, 'Add "if" at the Front', <<<'HTML'
Write a PHP program to create a new string where <span class="mono">'if'</span> is added to the front of a given string. If the string already begins with <span class="mono">'if'</span>, return the string unchanged.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:660px">
  <div>
    <label for="text">Enter a string</label>
    <input type="text" id="text" name="text" value="<?= e($text) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Process String</button>
  </div>
</form>

<div class="grid-2 mt-18">
  <?php stat_box('Input String', e('"' . $text . '"'), 'mono'); ?>
  <?php stat_box('Output String', e('"' . $result . '"'), 'brand'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("prefixIf(\"{$text}\") → \"{$result}\"") ?></pre>
</div>
<div class="output">
  <h3>Sample Inputs and Outputs</h3>
  <table class="data compact-table">
    <thead><tr><th>Sample Input</th><th>Sample Output</th></tr></thead>
    <tbody>
      <?php foreach ($samples as $sample): ?>
        <tr><td class="mono">"<?= e($sample) ?>"</td><td class="mono"><?= e(prefixIf($sample)) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
demo_end();
page_end(17, 'Add "if" at the Front');
