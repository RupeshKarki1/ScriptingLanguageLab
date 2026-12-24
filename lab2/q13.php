<?php
require_once __DIR__ . '/common.php';

function valueAtIndex(array $items, int $index)
{
    return array_key_exists($index, $items) ? $items[$index] : null;
}

$arrayInput = $_POST['items'] ?? '10, 20, 30, 40, 50';
$index = $_POST['index'] ?? '2';
$items = array_values(array_filter(array_map('trim', explode(',', $arrayInput)), fn($v) => $v !== ''));
$error = '';
$value = null;

if (!preg_match('/^\d+$/', trim((string)$index))) {
    $error = 'Index must be a non-negative integer.';
} else {
    $index = (int)$index;
    $value = valueAtIndex($items, $index);
    if ($value === null) {
        $error = "Index {$index} is out of range. Valid indexes are 0 to " . (count($items) - 1) . '.';
    }
}

page_start(13, 'Value at a Given Index', <<<'HTML'
Given an index and an array, return the value of the array with the given index.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:760px">
  <div class="full">
    <label for="items">Array elements (comma separated)</label>
    <input type="text" id="items" name="items" value="<?= e($arrayInput) ?>">
  </div>
  <div>
    <label for="index">Index (0-based)</label>
    <input type="number" min="0" step="1" id="index" name="index" value="<?= e($index) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Get Value</button>
  </div>
</form>

<div class="legend mt-18">
  <?php foreach ($items as $i => $item): ?>
    <span <?= !$error && $i === $index ? 'style="background:#dcfce7;border-color:#86efac"' : '' ?>><b>[<?= $i ?>]</b> <?= e($item) ?></span>
  <?php endforeach; ?>
</div>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="grid-2 mt-14">
    <?php stat_box('Index', e($index), 'mono'); ?>
    <?php stat_box('Value at Index ' . $index, e($value), 'brand'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("Array: " . json_encode($items) . "\nvalueAtIndex(array, {$index}) → " . json_encode($value)) ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(13, 'Value at a Given Index');
