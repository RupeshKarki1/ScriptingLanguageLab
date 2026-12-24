<?php
require_once __DIR__ . '/common.php';

function addFirstThreeAround(string $str): string
{
    $front = strlen($str) < 3 ? $str : substr($str, 0, 3);
    return $front . $str . $front;
}

$text = $_POST['text'] ?? 'Python';
$result = addFirstThreeAround($text);
$samples = ['Python', 'JS', 'Code'];

page_start(20, 'Add First 3 Characters at Front and Back', <<<'HTML'
Write a PHP program to create a new string taking the first 3 characters of a given string and return the string with the 3 characters added at both the front and back. If the given string length is less than 3, use whatever characters are there.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:660px">
  <div>
    <label for="text">Enter a string</label>
    <input type="text" id="text" name="text" value="<?= e($text) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Create String</button>
  </div>
</form>

<div class="grid-2 mt-18">
  <?php stat_box('Input String', e('"' . $text . '"'), 'mono'); ?>
  <?php stat_box('Output String', e('"' . $result . '"'), 'brand'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("First characters used: \"" . (strlen($text) < 3 ? $text : substr($text, 0, 3)) . "\"\nOutput = \"{$result}\"") ?></pre>
</div>
<div class="output">
  <h3>Sample Inputs and Outputs</h3>
  <table class="data compact-table">
    <thead><tr><th>Sample Input</th><th>Sample Output</th></tr></thead>
    <tbody>
      <?php foreach ($samples as $sample): ?>
        <tr><td class="mono">"<?= e($sample) ?>"</td><td class="mono"><?= e(addFirstThreeAround($sample)) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
demo_end();
page_end(20, 'Add First 3 Characters at Front and Back');
