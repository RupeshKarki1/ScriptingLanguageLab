<?php
require_once __DIR__ . '/common.php';

// Student mark sheet stored in a PHP multidimensional array
$students = [
    ['name' => 'Ramesh', 'roll' => 25, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 64, 'Account' => 98]],
    ['name' => 'Hari', 'roll' => 26, 'marks' => ['Web Tech II' => 48, 'DBMS' => 72, 'Economics' => 51, 'DSA' => 60, 'Account' => 88]],
    ['name' => 'Shyam', 'roll' => 5, 'marks' => ['Web Tech II' => 45, 'DBMS' => 79, 'Economics' => 57, 'DSA' => 88, 'Account' => 98]],
    ['name' => 'Rina', 'roll' => 9, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 64, 'Account' => 98]],
    ['name' => 'Gita', 'roll' => 10, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 64, 'Account' => 98]],
    ['name' => 'Sita', 'roll' => 24, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 24, 'Account' => 98]],
    ['name' => 'Sita', 'roll' => 24, 'marks' => ['Web Tech II' => 56, 'DBMS' => 99, 'Economics' => 57, 'DSA' => 24, 'Account' => 98]],
    ['name' => 'Sita', 'roll' => 24, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 34, 'Account' => 98]],
];
$subjects = ['Web Tech II', 'DBMS', 'Economics', 'DSA', 'Account'];

function marksheetResult(array $marks): string
{
    foreach ($marks as $mark) {
        if ($mark < 40) {
            return 'Fail';
        }
    }
    return 'Pass';
}

page_start(24, 'Student Mark Sheet Table', <<<'HTML'
Write PHP script to display student mark sheet into table, store data into PHP multidimensional array.
HTML, 'page-wide');
demo_start('Mark Ledger');
?>
<div class="table-wrap" style="margin-top:0">
  <table class="data compact-table">
    <thead>
      <tr>
        <th>S.N.</th>
        <th>Name</th>
        <th>Roll</th>
        <?php foreach ($subjects as $subject): ?><th class="num"><?= e($subject) ?></th><?php endforeach; ?>
        <th class="num">Total</th>
        <th>Result</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($students as $i => $student): ?>
        <?php
          $total = array_sum($student['marks']);
          $result = marksheetResult($student['marks']);
        ?>
        <tr style="background:<?= $i % 2 === 0 ? '#f8fbff' : '#ffffff' ?>">
          <td><?= $i + 1 ?></td>
          <td style="font-weight:700"><?= e($student['name']) ?></td>
          <td><?= e($student['roll']) ?></td>
          <?php foreach ($subjects as $subject): ?>
            <td class="num mono"><?= e($student['marks'][$subject]) ?></td>
          <?php endforeach; ?>
          <td class="num" style="font-weight:800"><?= e($total) ?></td>
          <td><span class="badge <?= $result === 'Pass' ? 'pass' : 'fail' ?>"><?= e($result) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="note">Subject pass mark: 40. A student is marked <strong>Pass</strong> only when every subject mark is at least 40; otherwise <strong>Fail</strong>. Data is stored in the multidimensional array <span class="mono">$students</span>.</div>
<?php
demo_end();
page_end(24, 'Student Mark Sheet Table');
