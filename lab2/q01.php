<?php
require_once __DIR__ . '/common.php';

// Variables of different data types
$integer = 42;
$float = 3.14;
$string = 'Scripting Language';
$boolean = true;
$nullValue = null;
$indexedArray = ['HTML', 'CSS', 'JavaScript', 'PHP'];
$assocArray = ['name' => 'Ram Bahadur', 'address' => 'Lalitpur', 'phone' => 98454545];
$object = (object)['language' => 'PHP', 'version' => '8.2'];

// Scalar / null variables can be printed directly with echo and print.
// Arrays and objects are displayed with print_r() and var_dump() in part (b).
$variables = [
    'Integer' => $integer,
    'Float' => $float,
    'String' => $string,
    'Boolean' => $boolean,
    'NULL' => $nullValue,
];

function capture(callable $fn): string
{
    ob_start();
    $fn();
    return (string)ob_get_clean();
}

$printR = capture(function () use ($indexedArray, $assocArray) {
    print_r($indexedArray);
    echo "\n";
    print_r($assocArray);
});

$varDump = capture(function () use ($indexedArray, $assocArray, $object) {
    var_dump($indexedArray);
    echo "\n";
    var_dump($assocArray);
    echo "\n";
    var_dump($object);
});

$typeChecks = [
    ['label' => 'Integer', 'value' => $integer, 'gettype' => gettype($integer), 'check' => 'is_int()', 'result' => is_int($integer)],
    ['label' => 'Float', 'value' => $float, 'gettype' => gettype($float), 'check' => 'is_float()', 'result' => is_float($float)],
    ['label' => 'String', 'value' => $string, 'gettype' => gettype($string), 'check' => 'is_string()', 'result' => is_string($string)],
    ['label' => 'Boolean', 'value' => $boolean ? 'true' : 'false', 'gettype' => gettype($boolean), 'check' => 'is_bool()', 'result' => is_bool($boolean)],
    ['label' => 'NULL', 'value' => 'null', 'gettype' => gettype($nullValue), 'check' => 'is_null()', 'result' => is_null($nullValue)],
    ['label' => 'Array', 'value' => 'Array', 'gettype' => gettype($indexedArray), 'check' => 'is_array()', 'result' => is_array($indexedArray)],
    ['label' => 'Object', 'value' => 'stdClass object', 'gettype' => gettype($object), 'check' => 'is_object()', 'result' => is_object($object)],
];

page_start(1, 'PHP Variables and Data Types', <<<'HTML'
Create variables with different data types.<br>
<strong>a.</strong> Print all the data using <span class="mono">echo</span> and <span class="mono">print</span> &nbsp;
<strong>b.</strong> Display content of array using <span class="mono">print_r</span> and <span class="mono">var_dump</span> &nbsp;
<strong>c.</strong> Display result of checking data types.
HTML, 'page-wide');
demo_start();
?>
<div class="two-col even">
  <div class="stack">
    <div class="mini-card">
      <h3>a. Output with echo and print</h3>
      <table class="data compact-table">
        <thead><tr><th>Type</th><th>echo output</th><th>print output</th></tr></thead>
        <tbody>
        <?php foreach ($variables as $label => $value): ?>
          <?php
            $echoText = capture(function () use ($value) { echo $value; });
            $printText = capture(function () use ($value) { print $value; });
          ?>
          <tr>
            <td><span class="badge info"><?= e($label) ?></span></td>
            <td class="mono"><?= e($echoText) ?></td>
            <td class="mono"><?= e($printText) ?></td>
          </tr>
        <?php endforeach; ?>
          <tr>
            <td><span class="badge info">Array</span></td>
            <td colspan="2" class="muted">Array cannot be echoed directly — displayed with print_r() / var_dump() in part b.</td>
          </tr>
          <tr>
            <td><span class="badge info">Object</span></td>
            <td colspan="2" class="muted">Object properties are displayed with var_dump() in part b.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="mini-card">
      <h3>c. Data type checking</h3>
      <table class="data compact-table">
        <thead><tr><th>Variable</th><th>gettype()</th><th>Check function</th><th>Result</th></tr></thead>
        <tbody>
        <?php foreach ($typeChecks as $row): ?>
          <tr>
            <td><?= e($row['label']) ?></td>
            <td class="mono"><?= e($row['gettype']) ?></td>
            <td class="mono"><?= e($row['check']) ?></td>
            <td><span class="badge <?= $row['result'] ? 'ok' : 'bad' ?>"><?= $row['result'] ? 'true' : 'false' ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="stack">
    <div class="mini-card">
      <h3>b. Array with print_r()</h3>
      <pre class="result-pre" style="font-size:11.5px;line-height:1.32"><?= e($printR) ?></pre>
    </div>
    <div class="mini-card">
      <h3>b. Array and object with var_dump()</h3>
      <div class="console" style="max-height:230px;overflow:auto;font-size:11.5px;line-height:1.38;padding:10px 12px"><?= e($varDump) ?></div>
    </div>
  </div>
</div>
<?php
demo_end();
page_end(1, 'PHP Variables and Data Types');
