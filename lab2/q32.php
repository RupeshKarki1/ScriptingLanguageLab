<?php
require_once __DIR__ . '/common.php';

$subjects = ['Web Tech II', 'DBMS', 'Economics', 'DSA', 'Account'];

$studentName = $_POST['student_name'] ?? 'Ramesh';
$roll = $_POST['roll'] ?? '25';
$marks = $_POST['marks'] ?? [
    'Web Tech II' => '56',
    'DBMS' => '89',
    'Economics' => '57',
    'DSA' => '64',
    'Account' => '98',
];

$errors = [];
$total = 0;
$percentage = 0;
$result = '';
$valid = true;

if (trim((string)$studentName) === '') {
    $errors[] = 'Student name is required.';
}
if (trim((string)$roll) === '' || !preg_match('/^\d+$/', trim((string)$roll))) {
    $errors[] = 'Roll number must be a non-negative integer.';
}
foreach ($subjects as $subject) {
    $mark = $marks[$subject] ?? '';
    if ($mark === '' || !is_numeric($mark) || (float)$mark < 0 || (float)$mark > 100) {
        $errors[] = "Marks for {$subject} must be a number between 0 and 100.";
    } else {
        $total += (float)$mark;
    }
}

if ($errors) {
    $valid = false;
} else {
    $percentage = $total / count($subjects);
    $allPassed = true;
    foreach ($subjects as $subject) {
        if ((float)$marks[$subject] < 40) {
            $allPassed = false;
        }
    }
    $result = $allPassed ? 'Pass' : 'Fail';
}

page_start(32, 'Generate Student Mark Sheet', <<<'HTML'
Write PHP script to take user marks using form and generate mark sheet when user input all data. <span class="muted">(Mark sheet format follows the Lab 2 mark ledger table: S.N., Name, Roll, subject marks, Total, Result.)</span>
HTML, 'page-wide');
demo_start();
?>
<form method="post" class="form-compact" style="grid-template-columns:1.1fr .6fr repeat(5, 1fr);gap:8px;align-items:end">
  <div>
    <label for="student_name">Student Name</label>
    <input type="text" id="student_name" name="student_name" value="<?= e($studentName) ?>">
  </div>
  <div>
    <label for="roll">Roll No</label>
    <input type="number" min="0" step="1" id="roll" name="roll" value="<?= e($roll) ?>">
  </div>
  <?php foreach ($subjects as $subject): ?>
    <?php $id = 'mark_' . preg_replace('/[^a-z0-9]+/i', '_', strtolower($subject)); ?>
    <div>
      <label for="<?= e($id) ?>"><?= e($subject) ?></label>
      <input type="number" min="0" max="100" step="1" id="<?= e($id) ?>" name="marks[<?= e($subject) ?>]" value="<?= e($marks[$subject] ?? '') ?>">
    </div>
  <?php endforeach; ?>
  <div class="full">
    <button type="submit" class="btn primary">Generate Mark Sheet</button>
  </div>
</form>

<?php if ($errors): ?>
  <div class="alert error"><?= e(implode(' ', $errors)) ?></div>
<?php elseif ($valid): ?>
  <div class="mt-18">
    <h3 class="section-title">Mark Ledger</h3>
    <div class="table-wrap" style="margin-top:0">
      <table class="data compact-table">
        <thead>
          <tr>
            <th>S.N.</th><th>Name</th><th>Roll</th>
            <?php foreach ($subjects as $subject): ?><th class="num"><?= e($subject) ?></th><?php endforeach; ?>
            <th class="num">Total</th><th class="num">Percentage</th><th>Result</th>
          </tr>
        </thead>
        <tbody>
          <tr style="background:#f8fbff">
            <td>1</td>
            <td style="font-weight:700"><?= e($studentName) ?></td>
            <td><?= e($roll) ?></td>
            <?php foreach ($subjects as $subject): ?>
              <td class="num mono"><?= e($marks[$subject]) ?></td>
            <?php endforeach; ?>
            <td class="num" style="font-weight:800"><?= e($total) ?></td>
            <td class="num"><?= e(number_format($percentage, 2)) ?>%</td>
            <td><span class="badge <?= $result === 'Pass' ? 'pass' : 'fail' ?>"><?= e($result) ?></span></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="grid-4 mt-14">
      <?php stat_box('Total Marks (out of 500)', e($total), 'mono'); ?>
      <?php stat_box('Percentage', e(number_format($percentage, 2)) . '%', 'brand'); ?>
      <?php stat_box('Result', e($result), $result === 'Pass' ? 'green' : 'red'); ?>
      <?php stat_box('Pass Mark', '40 per subject', 'mono'); ?>
    </div>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(32, 'Generate Student Mark Sheet');
