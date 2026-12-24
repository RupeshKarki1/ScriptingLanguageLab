<?php
require_once __DIR__ . '/common.php';

function indexOfString(array $items, string $search): int
{
    $index = array_search($search, $items, true);
    return $index === false ? -1 : $index;
}

$arrayInput = $_POST['items'] ?? 'apple, banana, mango, orange';
$search = $_POST['search'] ?? 'mango';
$items = array_values(array_filter(array_map('trim', explode(',', $arrayInput)), fn($v) => $v !== ''));
$index = indexOfString($items, $search);

page_start(12, 'Index of a String in an Array', <<<'HTML'
Create a function that takes an array and a string as arguments and returns the index of the string.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:760px">
  <div class="full">
    <label for="items">Array elements (comma separated)</label>
    <input type="text" id="items" name="items" value="<?= e($arrayInput) ?>">
  </div>
  <div>
    <label for="search">String to find</label>
    <input type="text" id="search" name="search" value="<?= e($search) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Find Index</button>
  </div>
</form>

<div class="mt-18">
  <div class="legend">
    <?php foreach ($items as $i => $item): ?>
      <span><b>[<?= $i ?>]</b> <?= e($item) ?><?= $i === $index ? ' ✅' : '' ?></span>
    <?php endforeach; ?>
  </div>
</div>
<div class="grid-2 mt-10">
  <?php stat_box('Search String', e($search), 'mono'); ?>
  <?php stat_box('Index Found', $index >= 0 ? e($index) : 'Not found', $index >= 0 ? 'brand' : 'red'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e("Array: " . json_encode($items) . "\nindexOfString(array, \"{$search}\") → " . ($index >= 0 ? $index : -1)) ?></pre>
</div>
<?php
demo_end();
page_end(12, 'Index of a String in an Array');
