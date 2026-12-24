<?php
require_once __DIR__ . '/common.php';

class Student
{
    public string $name = 'Rupesh';
    public string $surname = 'Karki';
    public string $country = 'Nepal';
    private float $tuition = 85000;
    protected string $indexNumber = 'BCA-2026-001';

    // Getters for name and surname
    public function getName(): string { return $this->name; }
    public function getSurname(): string { return $this->surname; }

    public function helloWorld(): string { return 'Hello World'; }
    protected function helloFamily(): string { return 'Hello Family'; }
    private function helloMe(): string { return 'Hello me!'; }

    // Private getter that prints tuition
    private function getTuition(): void
    {
        echo 'Tuition fee: Rs. ' . number_format($this->tuition, 2) . PHP_EOL;
    }

    // Public method to demonstrate private members within the class
    public function showPrivateMembers(): void
    {
        echo 'helloMe() (private)  : ' . $this->helloMe() . PHP_EOL;
        echo 'getTuition() (private): ';
        $this->getTuition();
    }

    public function getIndexNumber(): string
    {
        return $this->indexNumber;
    }
}

class PartTimeStudent extends Student
{
    // Calls protected helloFamily() from parent Student class
    public function helloParent(): string
    {
        return $this->helloFamily();
    }
}

$student = new Student();
$partTime = new PartTimeStudent();
$partTime->name = 'Sita';
$partTime->surname = 'Sharma';
$partTime->country = 'Nepal';

$output = "--- Student object ---\n";
$output .= 'getName()        : ' . $student->getName() . "\n";
$output .= 'getSurname()     : ' . $student->getSurname() . "\n";
$output .= 'helloWorld()     : ' . $student->helloWorld() . "\n";
$output .= 'Index number     : ' . $student->getIndexNumber() . "\n";
ob_start();
$student->showPrivateMembers();
$output .= ob_get_clean();

$output .= "\n--- PartTimeStudent object ---\n";
$output .= 'getName()        : ' . $partTime->getName() . "\n";
$output .= 'getSurname()     : ' . $partTime->getSurname() . "\n";
$output .= 'helloWorld()     : ' . $partTime->helloWorld() . "\n";
$output .= 'helloParent()    : ' . $partTime->helloParent() . "  (calls protected helloFamily())\n";
$output .= 'Index number     : ' . $partTime->getIndexNumber() . "\n";

page_start(3, 'Student and PartTimeStudent Classes', <<<'HTML'
Create class <strong>Student</strong> with 3 public properties (<span class="mono">$name, $surname, $country</span>), 1 private property (<span class="mono">$tuition</span>) and 1 protected property (<span class="mono">$indexNumber</span>).<br>
Create getters for name and surname, public <span class="mono">helloWorld()</span> returning “Hello World”, protected <span class="mono">helloFamily()</span> returning “Hello Family”, private <span class="mono">helloMe()</span> returning “Hello me!”, and private getter <span class="mono">getTuition()</span> that prints tuition. Do not use a constructor with arguments.<br>
Create subclass <strong>PartTimeStudent</strong> with public <span class="mono">helloParent()</span> that calls <span class="mono">helloFamily()</span> from Student. Create objects from both classes and call all methods.
HTML);
demo_start();
?>
<div class="grid-3">
  <?php stat_box('Student', 'Rupesh Karki', 'brand'); ?>
  <?php stat_box('PartTimeStudent', 'Sita Sharma', 'brand'); ?>
  <?php stat_box('helloWorld()', 'Hello World', 'green'); ?>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e($output) ?></pre>
</div>
<?php
demo_end();
page_end(3, 'Student and PartTimeStudent Classes');
