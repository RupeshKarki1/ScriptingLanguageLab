<?php
require_once __DIR__ . '/common.php';

interface HasInfo
{
    public function getInfo(): string;
}

class Address implements HasInfo
{
    public string $street;
    public $number;
    public string $city;

    public function __construct(string $street, $number, string $city)
    {
        $this->street = $street;
        $this->number = $number;
        $this->city = $city;
    }

    public function getInfo(): string
    {
        return "Address: street {$this->street}, number {$this->number}, city {$this->city}";
    }
}

class Phone implements HasInfo
{
    public string $prefix;
    public $number;

    public function __construct(string $prefix, $number)
    {
        $this->prefix = $prefix;
        $this->number = $number;
    }

    public function getInfo(): string
    {
        return "Number: {$this->prefix} / {$this->number}";
    }
}

class User5 implements HasInfo
{
    public string $name;
    public string $surname;
    private Address $address;
    private Phone $phone;

    public function __construct(string $name, string $surname, Address $address, Phone $phone)
    {
        $this->name = $name;
        $this->surname = $surname;
        $this->address = $address;
        $this->phone = $phone;
    }

    public function getInfo(): string
    {
        return "User: {$this->name} {$this->surname} " .
            $this->address->getInfo() . ' ' . $this->phone->getInfo();
    }

    // Alias used in the question statement
    public function getInformation(): string
    {
        return $this->getInfo();
    }
}

$address = new Address('New Road', 25, 'Kathmandu');
$phone = new Phone('+977', '9812345678');
$user = new User5('Rupesh', 'Karki', $address, $phone);

page_start(5, 'HasInfo Interface, Address, Phone & User', <<<'HTML'
Create interface <strong>HasInfo</strong> with one abstract method <span class="mono">getInfo()</span>.<br>
Create class <strong>Address</strong> implementing HasInfo with public properties <span class="mono">street, number, city</span> set through constructor. <span class="mono">getInfo()</span> returns: <span class="mono">"Address: street $street, number $number, city $city"</span>.<br>
Create class <strong>Phone</strong> implementing HasInfo with public <span class="mono">prefix, number</span> set through constructor. <span class="mono">getInfo()</span> returns: <span class="mono">"Number: $prefix / $number"</span>.<br>
Create class <strong>User</strong> implementing HasInfo with public <span class="mono">name, surname</span> and private <span class="mono">address, phone</span>. Its <span class="mono">getInfo()</span> calls Address and Phone <span class="mono">getInfo()</span> methods to produce: <span class="mono">"User: $name $surname Address: ... Number: ..."</span>.
HTML);
demo_start();
?>
<div class="grid-3">
  <?php stat_box('Address implements HasInfo', $address instanceof HasInfo ? 'true' : 'false', 'green'); ?>
  <?php stat_box('Phone implements HasInfo', $phone instanceof HasInfo ? 'true' : 'false', 'green'); ?>
  <?php stat_box('User implements HasInfo', $user instanceof HasInfo ? 'true' : 'false', 'green'); ?>
</div>
<div class="output">
  <h3>getInfo() calls</h3>
  <pre class="result-pre"><?= e(
    "Address::getInfo()\n  → " . $address->getInfo() . "\n\n" .
    "Phone::getInfo()\n  → " . $phone->getInfo() . "\n\n" .
    "User::getInformation()\n  → " . $user->getInformation()
  ) ?></pre>
</div>
<?php
demo_end();
page_end(5, 'HasInfo Interface, Address, Phone & User');
