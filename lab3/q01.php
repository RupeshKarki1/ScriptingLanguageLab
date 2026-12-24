<?php
require_once __DIR__ . '/common.php';

// Interface
interface Vehicle1
{
    public function startEngine(): void;
    public function stopEngine(): void;
}

// Base class implementing Vehicle interface with encapsulated properties
class Car1 implements Vehicle1
{
    private string $make;
    private string $model;
    private int $year;

    public function __construct(string $make, string $model, int $year)
    {
        $this->make = $make;
        $this->model = $model;
        $this->year = $year;
    }

    // Getters and setters (encapsulation)
    public function getMake(): string { return $this->make; }
    public function setMake(string $make): void { $this->make = $make; }
    public function getModel(): string { return $this->model; }
    public function setModel(string $model): void { $this->model = $model; }
    public function getYear(): int { return $this->year; }
    public function setYear(int $year): void { $this->year = $year; }

    public function start(): void { echo "Car started." . PHP_EOL; }
    public function displayInfo(): void
    {
        echo "Car: {$this->make} {$this->model} ({$this->year})" . PHP_EOL;
    }

    public function startEngine(): void { echo "Engine started: {$this->make} {$this->model}" . PHP_EOL; }
    public function stopEngine(): void { echo "Engine stopped: {$this->make} {$this->model}" . PHP_EOL; }

    public function getDescription(): string
    {
        return "{$this->make} {$this->model} ({$this->year}) is a regular car.";
    }
}

class ElectricCar1 extends Car1
{
    private float $batteryCapacity;

    public function __construct(string $make, string $model, int $year, float $batteryCapacity)
    {
        parent::__construct($make, $model, $year);
        $this->batteryCapacity = $batteryCapacity;
    }

    public function getBatteryCapacity(): float { return $this->batteryCapacity; }
    public function setBatteryCapacity(float $capacity): void { $this->batteryCapacity = $capacity; }

    public function charge(): void
    {
        echo "Electric car is charging... Battery capacity: {$this->batteryCapacity} kWh." . PHP_EOL;
    }

    // Override parent method
    public function getDescription(): string
    {
        return "{$this->getMake()} {$this->getModel()} ({$this->getYear()}) is an electric car with a {$this->batteryCapacity} kWh battery.";
    }
}

// Create objects and demonstrate methods
$car = new Car1('Toyota', 'Corolla', 2020);
$ev = new ElectricCar1('Tesla', 'Model 3', 2023, 75);

$output = '';
$buffer = function (callable $fn) use (&$output) {
    ob_start();
    $fn();
    $output .= ob_get_clean();
};

$output .= "--- Car object ---\n";
$buffer(fn() => $car->start());
$buffer(fn() => $car->displayInfo());
$buffer(fn() => $car->startEngine());
$buffer(fn() => $car->stopEngine());
$output .= 'Description: ' . $car->getDescription() . "\n";
$output .= 'Getters: make=' . $car->getMake() . ', model=' . $car->getModel() . ', year=' . $car->getYear() . "\n";
$car->setYear(2021);
$output .= 'After setYear(2021): year=' . $car->getYear() . "\n";
$output .= 'implements Vehicle: ' . ($car instanceof Vehicle1 ? 'true' : 'false') . "\n";

$output .= "\n--- ElectricCar object ---\n";
$buffer(fn() => $ev->start());
$buffer(fn() => $ev->displayInfo());
$buffer(fn() => $ev->startEngine());
$buffer(fn() => $ev->charge());
$buffer(fn() => $ev->stopEngine());
$output .= 'Description: ' . $ev->getDescription() . "\n";
$output .= 'Battery capacity: ' . $ev->getBatteryCapacity() . " kWh\n";
$ev->setBatteryCapacity(82);
$output .= 'After setBatteryCapacity(82): ' . $ev->getBatteryCapacity() . " kWh\n";

page_start(1, 'Car Class, Encapsulation, Inheritance & Interface', <<<'HTML'
Create a <strong>Car</strong> class with properties <span class="mono">$make, $model, $year</span> and methods <span class="mono">start()</span> (print “Car started.”) and <span class="mono">displayInfo()</span> (print make, model, year).<br>
<strong>Encapsulation:</strong> make properties private and add getter/setter methods for <span class="mono">$make, $model, $year</span>.<br>
<strong>Inheritance:</strong> create <strong>ElectricCar</strong> extending Car with <span class="mono">$batteryCapacity</span> and <span class="mono">charge()</span>; add <span class="mono">getDescription()</span> in Car and override it in ElectricCar.<br>
<strong>Interface:</strong> create interface <strong>Vehicle</strong> with <span class="mono">startEngine()</span> and <span class="mono">stopEngine()</span>; implement it in Car.
HTML);
demo_start();
?>
<div class="grid-3">
  <?php stat_box('Car Object', 'Toyota Corolla (2020)', 'brand'); ?>
  <?php stat_box('ElectricCar Object', 'Tesla Model 3 (2023)', 'brand'); ?>
  <?php stat_box('Interface Implemented', 'Car implements Vehicle', 'green'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e($output) ?></pre>
</div>
<?php
demo_end();
page_end(1, 'Car Class, Encapsulation, Inheritance & Interface');
