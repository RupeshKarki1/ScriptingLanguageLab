<?php
require_once __DIR__ . '/common.php';

class Bicycle
{
    public string $brand;
    public string $model;
    public int $year;
    public string $description = 'Used bicycle';
    public float $weight; // weight stored in grams

    public function __construct(string $brand, string $model, int $year, float $weight, ?string $description = null)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->weight = $weight;
        if ($description !== null) {
            $this->description = $description;
        }
    }

    public function getInfo(): string
    {
        return "{$this->brand} {$this->model} ({$this->year})";
    }

    // Setter: stores weight in grams
    public function setWeight(float $grams): void
    {
        $this->weight = $grams;
    }

    // Configurable getter: true => kilograms, false (default) => grams
    public function getWeight(bool $inKilograms = false): float
    {
        return $inKilograms ? $this->weight / 1000 : $this->weight;
    }
}

$bike1 = new Bicycle('Trek', 'FX 3', 2022, 11500);
$bike2 = new Bicycle('Giant', 'Escape 2', 2021, 10250, 'Almost new bicycle');
$bike2->setWeight(10200);

page_start(2, 'Bicycle Class', <<<'HTML'
Create class <strong>Bicycle</strong> with 5 public properties: <span class="mono">$brand, $model, $year, $description, $weight</span>. Default value for <span class="mono">$description</span> is “Used bicycle”.<br>
Create <span class="mono">getInfo()</span> returning <span class="mono">“$brand $model ($year)”</span>. Create <span class="mono">getWeight($inKilograms = false)</span> returning weight in kilograms when true and grams when false. Create a setter for weight (stored in grams).<br>
Create two objects, set all properties, print each bike’s information, weight in kilograms and weight in grams.
HTML);
demo_start();
?>
<div class="two-col even">
  <?php foreach ([$bike1, $bike2] as $i => $bike): ?>
    <div class="mini-card">
      <h3>Bicycle <?= $i + 1 ?></h3>
      <table class="data compact-table">
        <tbody>
          <tr><th style="width:38%">Brand</th><td><?= e($bike->brand) ?></td></tr>
          <tr><th>Model</th><td><?= e($bike->model) ?></td></tr>
          <tr><th>Year</th><td><?= e($bike->year) ?></td></tr>
          <tr><th>Description</th><td><?= e($bike->description) ?></td></tr>
          <tr><th>getInfo()</th><td class="mono"><?= e($bike->getInfo()) ?></td></tr>
          <tr><th>Weight (kg)</th><td class="mono"><?= e(number_format($bike->getWeight(true), 2)) ?> kg</td></tr>
          <tr><th>Weight (grams)</th><td class="mono"><?= e(number_format($bike->getWeight(), 0)) ?> g</td></tr>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?php foreach ([$bike1, $bike2] as $bike): ?><?= e(
    $bike->getInfo() . ' — ' . $bike->description . "\n" .
    'Weight in kg    : ' . $bike->getWeight(true) . " kg\n" .
    'Weight in grams : ' . $bike->getWeight() . " g\n\n"
  ) ?><?php endforeach; ?></pre>
</div>
<?php
demo_end();
page_end(2, 'Bicycle Class');
