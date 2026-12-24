<?php
require_once __DIR__ . '/common.php';

function uppercaseLastThree(string $str): string
{
    if (strlen($str) < 3) {
        return strtoupper($str);
    }
    return substr($str, 0, strlen($str) - 3) . strtoupper(substr($str, -3));
}

$text = $_POST['text'] ?? 'Nepal';
$result = uppercaseLastThree($text);
$samples = ['Nepal', 'Npl', 'Bca', 'Bachelor'];

page_start(22, 'Uppercase Last 3 Characters', <<<'HTML'
Write a PHP program to convert the last 3 characters of a given string in upper case. If the length of the string is less than 3 then uppercase all the characters.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:660px">
  <div>
    <label for="text">Enter a string</label>
    <input type="text" id="text" name="text" value="<?= e($text) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Convert</button>
  </div>
</form>

<div class="grid-2 mt-18">
  <?php stat_box('Input String', e('"' . $text . '"'), 'mono'); ?>
  <?php stat_box('Output String', e('"' . $result . '"'), 'brand'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("uppercaseLastThree(\"{$text}\") → \"{$result}\"") ?></pre>
</div>
<div class="output">
  <h3>Sample Inputs and Outputs</h3>
  <table class="data compact-table">
    <thead><tr><th>Sample Input</th><th>Sample Output</th></tr></thead>
    <tbody>
      <?php foreach ($samples as $sample): ?>
        <tr><td class="mono"><?= e($sample) ?></td><td class="mono"><?= e(uppercaseLastThree($sample)) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
demo_end();
page_end(22, 'Uppercase Last 3 Characters');
