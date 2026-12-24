<?php
require_once __DIR__ . '/common.php';

/**
 * Nepal Government income tax slabs for Fiscal Year 2083/84.
 * Each slab: [label, width of income in this slab, tax rate].
 */
function calculateNepalTax(float $income, string $gender): array
{
    $slabs = [
        ['label' => 'Up to NPR 1,000,000', 'width' => 1000000, 'rate' => 0.01],
        ['label' => 'NPR 1,000,001 – 1,500,000', 'width' => 500000, 'rate' => 0.10],
        ['label' => 'NPR 1,500,001 – 2,500,000', 'width' => 1000000, 'rate' => 0.20],
        ['label' => 'NPR 2,500,001 – 4,000,000', 'width' => 1500000, 'rate' => 0.27],
        ['label' => 'Above NPR 4,000,000', 'width' => INF, 'rate' => 0.29],
    ];

    $remaining = $income;
    $totalTax = 0.0;
    $rows = [];
    foreach ($slabs as $slab) {
        $taxableInSlab = $remaining > 0 ? min($remaining, $slab['width']) : 0.0;
        $tax = $taxableInSlab * $slab['rate'];
        $remaining -= $taxableInSlab;
        $totalTax += $tax;
        $rows[] = [
            'label' => $slab['label'],
            'rate' => $slab['rate'],
            'taxable' => $taxableInSlab,
            'tax' => $tax,
        ];
    }

    $discount = $gender === 'Female' ? $totalTax * 0.10 : 0.0;
    $payable = $totalTax - $discount;
    $netIncome = $income - $payable;

    return [
        'rows' => $rows,
        'grossTax' => $totalTax,
        'discount' => $discount,
        'payable' => $payable,
        'netIncome' => $netIncome,
    ];
}

$income = $_POST['income'] ?? '2000000';
$gender = $_POST['gender'] ?? 'Female';
$error = '';
$tax = null;

if (!is_numeric($income) || (float)$income < 0) {
    $error = 'Annual taxable income must be a non-negative number.';
} elseif (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $error = 'Please select a valid gender.';
} else {
    $income = (float)$income;
    $tax = calculateNepalTax($income, $gender);
}

page_start(36, 'Annual Income Tax Calculator (FY 2083/84)', <<<'HTML'
Write a PHP program to calculate the annual income tax of an individual according to the Nepal Government's income tax rates for Fiscal Year 2083/84.<br>
<strong>Slabs:</strong> Up to NPR 1,000,000 → 1% &nbsp;·&nbsp; NPR 1,000,001–1,500,000 → 10% &nbsp;·&nbsp; NPR 1,500,001–2,500,000 → 20% &nbsp;·&nbsp; NPR 2,500,001–4,000,000 → 27% &nbsp;·&nbsp; Above NPR 4,000,000 → 29% &nbsp;·&nbsp; Female taxpayer: 10% discount on total tax.
HTML, 'page-wide');
demo_start();
?>
<form method="post" class="form-compact" style="grid-template-columns:1.2fr .9fr auto;gap:10px;align-items:end;max-width:820px">
  <div>
    <label for="income">Annual Taxable Income (NPR)</label>
    <input type="number" min="0" step="any" id="income" name="income" value="<?= e($income) ?>">
  </div>
  <div>
    <label for="gender">Gender</label>
    <select id="gender" name="gender">
      <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
      <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
      <option value="Other" <?= $gender === 'Other' ? 'selected' : '' ?>>Other</option>
    </select>
  </div>
  <div>
    <button type="submit" class="btn primary">Calculate Tax</button>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
<?php else: ?>
  <div class="two-col mt-18" style="grid-template-columns:minmax(0,1.5fr) minmax(0,1fr)">
    <div>
      <h3 class="section-title">Tax Calculated Under Each Slab</h3>
      <div class="table-wrap" style="margin-top:0">
        <table class="data compact-table">
          <thead>
            <tr><th>Tax Slab</th><th class="num">Rate</th><th class="num">Taxable Income in Slab (NPR)</th><th class="num">Tax Amount (NPR)</th></tr>
          </thead>
          <tbody>
            <?php foreach ($tax['rows'] as $row): ?>
              <tr style="<?= $row['taxable'] <= 0 ? 'opacity:.45' : '' ?>">
                <td><?= e($row['label']) ?></td>
                <td class="num mono"><?= e(rtrim(rtrim(number_format($row['rate'] * 100, 2), '0'), '.')) ?>%</td>
                <td class="num mono"><?= e(number_format($row['taxable'], 2)) ?></td>
                <td class="num mono" style="font-weight:700"><?= e(number_format($row['tax'], 2)) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="stack">
      <div class="mini-card">
        <h3>Tax Summary</h3>
        <table class="data compact-table">
          <tbody>
            <tr><th>Annual taxable income</th><td class="num mono">NPR <?= e(number_format($income, 2)) ?></td></tr>
            <tr><th>Gender</th><td class="num"><?= e($gender) ?></td></tr>
            <tr><th>Total tax before discount</th><td class="num mono">NPR <?= e(number_format($tax['grossTax'], 2)) ?></td></tr>
            <tr><th>Female discount (10%)</th><td class="num mono">NPR <?= e(number_format($tax['discount'], 2)) ?></td></tr>
            <tr style="background:#eff6ff"><th>Total tax payable</th><td class="num mono" style="font-weight:800;color:var(--brand)">NPR <?= e(number_format($tax['payable'], 2)) ?></td></tr>
            <tr style="background:#f0fdf4"><th>Net income after tax</th><td class="num mono" style="font-weight:800;color:var(--ok)">NPR <?= e(number_format($tax['netIncome'], 2)) ?></td></tr>
          </tbody>
        </table>
      </div>
      <div class="result-highlight" style="padding:10px 14px">
        <div class="small-muted">Total Tax Payable</div>
        <div class="big" style="font-size:24px">NPR <?= e(number_format($tax['payable'], 2)) ?></div>
        <div class="small-muted" style="margin-top:2px">Net income after tax: NPR <?= e(number_format($tax['netIncome'], 2)) ?></div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(36, 'Annual Income Tax Calculator (FY 2083/84)');
