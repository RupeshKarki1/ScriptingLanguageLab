<?php
require_once __DIR__ . '/common.php';

interface Shape
{
    public function calculateArea(): float;
}

class Circle implements Shape
{
    private float $radius;

    public function __construct(float $radius)
    {
        $this->radius = $radius;
    }

    public function getRadius(): float { return $this->radius; }
    public function setRadius(float $radius): void { $this->radius = $radius; }

    public function calculateArea(): float
    {
        return M_PI * $this->radius * $this->radius;
    }
}

class Square implements Shape
{
    private float $side;

    public function __construct(float $side)
    {
        $this->side = $side;
    }

    public function getSide(): float { return $this->side; }
    public function setSide(float $side): void { $this->side = $side; }

    public function calculateArea(): float
    {
        return $this->side * $this->side;
    }
}

$circle = new Circle(7);
$square = new Square(5);
$shapes = [$circle, $square];

page_start(7, 'Shape Interface · Circle & Square', <<<'HTML'
Implement interface in PHP with specific properties (e.g., <span class="mono">radius</span> for Circle class and <span class="mono">side</span> for Square class) to ensure that multiple classes provide their own implementations of a method (e.g., <span class="mono">calculateArea</span>), while leveraging these properties for calculations.
HTML);
demo_start();
?>
<div class="grid-2">
  <?php stat_box('Circle (radius = 7)', e(number_format($circle->calculateArea(), 2)), 'brand'); ?>
  <?php stat_box('Square (side = 5)', e(number_format($square->calculateArea(), 2)), 'brand'); ?>
</div>
<div class="table-wrap">
  <table class="data compact-table">
    <thead><tr><th>Class</th><th>Property</th><th>Formula</th><th class="num">Area</th><th>Implements Shape</th></tr></thead>
    <tbody>
      <tr>
        <td style="font-weight:700">Circle</td>
        <td class="mono">radius = <?= e($circle->getRadius()) ?></td>
        <td class="mono">π × r²</td>
        <td class="num mono" style="font-weight:800"><?= e(number_format($circle->calculateArea(), 2)) ?></td>
        <td><span class="badge ok"><?= $circle instanceof Shape ? 'true' : 'false' ?></span></td>
      </tr>
      <tr>
        <td style="font-weight:700">Square</td>
        <td class="mono">side = <?= e($square->getSide()) ?></td>
        <td class="mono">side × side</td>
        <td class="num mono" style="font-weight:800"><?= e(number_format($square->calculateArea(), 2)) ?></td>
        <td><span class="badge ok"><?= $square instanceof Shape ? 'true' : 'false' ?></span></td>
      </tr>
    </tbody>
  </table>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?php foreach ($shapes as $shape): ?><?= e(get_class($shape) . ' area = ' . number_format($shape->calculateArea(), 2) . "\n") ?><?php endforeach; ?></pre>
</div>
<?php
demo_end();
page_end(7, 'Shape Interface · Circle & Square');
