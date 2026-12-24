<?php
require_once __DIR__ . '/common.php';

$info = [
    'name' => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email' => 'info@ram.com',
    'phone' => 98454545,
    'website' => 'www.ram.com',
];

page_start(23, 'Display Array in HTML Table', <<<'HTML'
Write PHP script to display following array into HTML table.<br>
<span class="mono">$info = [ 'name' =&gt; 'Ram Bahadur', 'address' =&gt; 'Lalitpur', 'email' =&gt; 'info@ram.com', 'phone' =&gt; 98454545, 'website' =&gt; 'www.ram.com'];</span>
HTML);
demo_start();
?>
<div style="max-width:620px">
  <table class="data">
    <thead>
      <tr><th style="width:34%">Field</th><th>Value</th></tr>
    </thead>
    <tbody>
      <?php foreach ($info as $key => $value): ?>
        <tr>
          <td style="font-weight:700;background:#f8fafd"><?= e(ucfirst($key)) ?></td>
          <td><?= e($value) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="output">
  <h3>Program Output (foreach loop)</h3>
  <pre class="result-pre"><?php foreach ($info as $key => $value): ?><?= e(ucfirst($key) . " : " . $value . "\n") ?><?php endforeach; ?></pre>
</div>
<?php
demo_end();
page_end(23, 'Display Array in HTML Table');
