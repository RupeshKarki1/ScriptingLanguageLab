<?php
require_once __DIR__ . '/common.php';

function addLastCharAround(string $str): string
{
    $last = substr($str, -1);
    return $last . $str . $last;
}

$text = $_POST['text'] ?? 'Red';
$error = '';
$result = '';

if ($text === '') {
    $error = 'Please enter a string of length 1 or more.';
} else {
    $result = addLastCharAround($text);
}

$samples = ['Red', 'Green', '1'];

page_start(19, 'Add Last Character at Front and Back', <<<'HTML'
Write a PHP program to create a new string with the last char added at the front and back of a given string of length 1 or more.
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

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-2 mt-18">
    <?php stat_box('Input String', e('"' . $text . '"'), 'mono'); ?>
    <?php stat_box('Output String', e('"' . $result . '"'), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("Last character of \"{$text}\" is \"" . substr($text, -1) . "\"\nOutput = \"{$result}\"") ?></pre>
  </div>
<?php endif; ?>
<div class="output">
  <h3>Sample Inputs and Outputs</h3>
  <table class="data compact-table">
    <thead><tr><th>Sample Input</th><th>Sample Output</th></tr></thead>
    <tbody>
      <?php foreach ($samples as $sample): ?>
        <tr><td class="mono">"<?= e($sample) ?>"</td><td class="mono"><?= e(addLastCharAround($sample)) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
demo_end();
page_end(19, 'Add Last Character at Front and Back');
