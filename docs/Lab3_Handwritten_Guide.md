# Lab 3 · Handwritten Report Guide (PHP OOP, jQuery, AJAX & CMS)

**Lab:** Scripting Language · BCA 4th Semester  
**Lab Set:** 3 — Unit 3: PHP OOP, jQuery, AJAX and CMS (19 questions)  
**Run locally:** `http://localhost:8000/lab3/q01.php` … `q19.php` (PHP built-in server / XAMPP)  
**WordPress blog:** `http://localhost:8000/lab3/wordpress/`  
**Print-ready outputs:** `docs/Lab3_Outputs.pdf` (landscape A4, actual full browser-window screenshots with localhost URL)

> **How to run:** Start **MySQL** from XAMPP, then from the project root run  
> `C:\xampp\php\php.exe -S localhost:8000 -t .`  
> and open `http://localhost:8000/lab3/index.php`.  
> Q13 uses MySQL database `scripting_lab3` (`users` table, created automatically).  
> Q19 uses the local WordPress installation in `lab3/wordpress/` (database `wordpress_lab3`; setup export in `lab3/wordpress-setup/`).

---

## Question 1 · Car Class, Encapsulation, Inheritance & Interface

**Question:** Create a `Car` class with properties `$make, $model, $year` and methods `start()` (print “Car started.”) and `displayInfo()` (print make, model, year). Implement encapsulation: make properties private and add getters/setters. Create `ElectricCar` extending Car with `$batteryCapacity` and `charge()`. Add `getDescription()` in Car and override it in ElectricCar. Create interface `Vehicle` with `startEngine()` and `stopEngine()` and implement it in Car.

**Introduction:** The program demonstrates the four OOP concepts in PHP: encapsulation (private properties with getters/setters), inheritance (`ElectricCar extends Car`), polymorphism (`getDescription()` overridden), and abstraction via the `Vehicle` interface implemented by Car.

**Syntax & Format:**
```php
interface Vehicle { public function startEngine(); public function stopEngine(); }
class Car implements Vehicle { private $make; public function start() { echo "Car started."; } }
class ElectricCar extends Car { public function getDescription(): string { ... } }
```

**Code:**
```php
<?php
interface Vehicle {
    public function startEngine(): void;
    public function stopEngine(): void;
}

class Car implements Vehicle {
    private string $make;
    private string $model;
    private int $year;

    public function __construct(string $make, string $model, int $year) {
        $this->make = $make; $this->model = $model; $this->year = $year;
    }
    public function getMake(): string { return $this->make; }
    public function setMake(string $make): void { $this->make = $make; }
    public function getModel(): string { return $this->model; }
    public function setModel(string $model): void { $this->model = $model; }
    public function getYear(): int { return $this->year; }
    public function setYear(int $year): void { $this->year = $year; }

    public function start(): void { echo "Car started.\n"; }
    public function displayInfo(): void {
        echo "Car: {$this->make} {$this->model} ({$this->year})\n";
    }
    public function startEngine(): void { echo "Engine started.\n"; }
    public function stopEngine(): void { echo "Engine stopped.\n"; }
    public function getDescription(): string {
        return "{$this->make} {$this->model} ({$this->year}) is a regular car.";
    }
}

class ElectricCar extends Car {
    private float $batteryCapacity;
    public function __construct(string $make, string $model, int $year, float $batteryCapacity) {
        parent::__construct($make, $model, $year);
        $this->batteryCapacity = $batteryCapacity;
    }
    public function getBatteryCapacity(): float { return $this->batteryCapacity; }
    public function setBatteryCapacity(float $c): void { $this->batteryCapacity = $c; }
    public function charge(): void {
        echo "Electric car is charging... Battery capacity: {$this->batteryCapacity} kWh.\n";
    }
    public function getDescription(): string {
        return "{$this->getMake()} {$this->getModel()} ({$this->getYear()}) is an electric car with a {$this->batteryCapacity} kWh battery.";
    }
}

$car = new Car('Toyota', 'Corolla', 2020);
$car->start();
$car->displayInfo();
$car->startEngine();
$car->stopEngine();
echo $car->getDescription() . "\n";

$ev = new ElectricCar('Tesla', 'Model 3', 2023, 75);
$ev->start();
$ev->displayInfo();
$ev->charge();
echo $ev->getDescription() . "\n";
echo 'Battery: ' . $ev->getBatteryCapacity() . " kWh\n";
?>
```
**Output:** Car object prints “Car started.”, details “Car: Toyota Corolla (2020)”, engine start/stop, description; ElectricCar prints charging message, battery 75 kWh and overridden description (with setter test changing battery to 82 kWh).

---

## Question 2 · Bicycle Class

**Question:** Create class `Bicycle` with 5 public properties: `$brand, $model, $year, $description` (default “Used bicycle”) and `$weight`. Create `getInfo()` returning “$brand $model ($year)”. Create `getWeight($inKilograms = false)` returning kilograms when true and grams when false. Create a setter for weight (stored in grams). Create two objects, set values and print information, weight in kg and grams.

**Introduction:** The class stores weight in grams. `getWeight()` accepts a Boolean argument which defaults to false: when true it returns grams divided by 1000 (kg), otherwise it returns grams. `getInfo()` formats the bike name and year.

**Syntax & Format:**
```php
public string $description = 'Used bicycle';
public function getInfo(): string { return "{$this->brand} {$this->model} ({$this->year})"; }
public function getWeight(bool $inKilograms = false): float {
    return $inKilograms ? $this->weight / 1000 : $this->weight;
}
```

**Code:**
```php
<?php
class Bicycle {
    public string $brand;
    public string $model;
    public int $year;
    public string $description = 'Used bicycle';
    public float $weight; // grams

    public function __construct(string $brand, string $model, int $year, float $weight, ?string $description = null) {
        $this->brand = $brand; $this->model = $model; $this->year = $year;
        $this->weight = $weight;
        if ($description !== null) $this->description = $description;
    }
    public function getInfo(): string { return "{$this->brand} {$this->model} ({$this->year})"; }
    public function setWeight(float $grams): void { $this->weight = $grams; }
    public function getWeight(bool $inKilograms = false): float {
        return $inKilograms ? $this->weight / 1000 : $this->weight;
    }
}

$bike1 = new Bicycle('Trek', 'FX 3', 2022, 11500);
$bike2 = new Bicycle('Giant', 'Escape 2', 2021, 10250, 'Almost new bicycle');
$bike2->setWeight(10200);

foreach ([$bike1, $bike2] as $bike) {
    echo $bike->getInfo() . " — {$bike->description}\n";
    echo 'Weight in kg: ' . $bike->getWeight(true) . " kg\n";
    echo 'Weight in grams: ' . $bike->getWeight() . " g\n\n";
}
?>
```
**Output:** Trek FX 3 (2022) — Used bicycle, 11.5 kg / 11500 g; Giant Escape 2 (2021) — Almost new bicycle, 10.2 kg / 10200 g.

---

## Question 3 · Student and PartTimeStudent Classes

**Question:** Create class `Student` with 3 public properties (`$name, $surname, $country`), 1 private property (`$tuition`) and 1 protected property (`$indexNumber`). Create getters for name and surname; public `helloWorld()` returning “Hello World”; protected `helloFamily()` returning “Hello Family”; private `helloMe()` returning “Hello me!”; private getter `getTuition()` that prints tuition. Do not use constructor with arguments. Create subclass `PartTimeStudent` with public `helloParent()` calling `helloFamily()`. Create objects from both classes and call all methods.

**Introduction:** The program demonstrates visibility modifiers: public members are accessible everywhere, protected members are accessible in the class and subclasses, and private members are accessible only inside the class. `PartTimeStudent` accesses the protected method `helloFamily()` through its public method `helloParent()`.

**Syntax & Format:**
```php
private function helloMe() { return 'Hello me!'; }
protected function helloFamily() { return 'Hello Family'; }
class PartTimeStudent extends Student {
    public function helloParent() { return $this->helloFamily(); }
}
```

**Code:**
```php
<?php
class Student {
    public string $name = 'Rupesh';
    public string $surname = 'Karki';
    public string $country = 'Nepal';
    private float $tuition = 85000;
    protected string $indexNumber = 'BCA-2026-001';

    public function getName(): string { return $this->name; }
    public function getSurname(): string { return $this->surname; }
    public function helloWorld(): string { return 'Hello World'; }
    protected function helloFamily(): string { return 'Hello Family'; }
    private function helloMe(): string { return 'Hello me!'; }
    private function getTuition(): void {
        echo 'Tuition fee: Rs. ' . $this->tuition . PHP_EOL;
    }
    public function showPrivateMembers(): void {
        echo $this->helloMe() . PHP_EOL;
        $this->getTuition();
    }
    public function getIndexNumber(): string { return $this->indexNumber; }
}

class PartTimeStudent extends Student {
    public function helloParent(): string { return $this->helloFamily(); }
}

$student = new Student();
echo $student->getName() . ' ' . $student->getSurname() . "\n";
echo $student->helloWorld() . "\n";
$student->showPrivateMembers();

$partTime = new PartTimeStudent();
$partTime->name = 'Sita';
$partTime->surname = 'Sharma';
echo $partTime->getName() . "\n";
echo $partTime->helloWorld() . "\n";
echo $partTime->helloParent() . "\n";
?>
```
**Output:** Rupesh, Karki, Hello World, Hello me!, Tuition fee: Rs. 85000; PartTimeStudent → Sita, Hello World, Hello Family.

---

## Question 4 · Product Class with Constructor Validation

**Question:** Create class `Product` with `$description, $quantity, $price`. Constructor accepts three arguments and checks description is a string and quantity/price are numbers; if not print an error message. Create setters/getters and `calculatePrice()` returning `$quantity * $price`. Create an object, print properties in newlines and print `calculatePrice()`.

**Introduction:** The constructor validates argument types using `is_string()` and `is_numeric()`. Getters and setters expose private properties safely, and `calculatePrice()` multiplies quantity by price.

**Syntax & Format:**
```php
if (!is_string($description)) echo "Error: description must be a string.";
if (!is_numeric($quantity)) echo "Error: quantity must be a number.";
public function calculatePrice(): float { return $this->quantity * $this->price; }
```

**Code:**
```php
<?php
class Product {
    private $description;
    private $quantity;
    private $price;

    public function __construct($description, $quantity, $price) {
        if (!is_string($description)) { echo "Error: description must be a string.<br>"; $description = ''; }
        if (!is_numeric($quantity)) { echo "Error: quantity must be a number.<br>"; $quantity = 0; }
        if (!is_numeric($price)) { echo "Error: price must be a number.<br>"; $price = 0; }
        $this->setDescription($description);
        $this->setQuantity($quantity);
        $this->setPrice($price);
    }
    public function getDescription() { return $this->description; }
    public function setDescription($description): void { if (is_string($description)) $this->description = $description; }
    public function getQuantity() { return $this->quantity; }
    public function setQuantity($quantity): void { if (is_numeric($quantity)) $this->quantity = $quantity; }
    public function getPrice() { return $this->price; }
    public function setPrice($price): void { if (is_numeric($price)) $this->price = $price; }
    public function calculatePrice(): float { return (float)$this->quantity * (float)$this->price; }
}

$product = new Product('Laptop', 2, 55000);
echo "Description: " . $product->getDescription() . "\n";
echo "Quantity: " . $product->getQuantity() . "\n";
echo "Price: " . $product->getPrice() . "\n";
echo "Total: " . $product->calculatePrice();
// Invalid test:
$invalid = new Product('Laptop', 'two', 55000); // prints error message
?>
```
**Output:** Description: Laptop, Quantity: 2, Price: 55000, Total: 110000; invalid quantity prints “Error: quantity must be a number.”

---

## Question 5 · HasInfo Interface, Address, Phone & User

**Question:** Create interface `HasInfo` with abstract method `getInfo()`. Create `Address` implementing HasInfo with public `street, number, city` set in constructor; `getInfo()` returns `"Address: street $street, number $number, city $city"`. Create `Phone` implementing HasInfo with public `prefix, number`; `getInfo()` returns `"Number: $prefix / $number"`. Create `User` implementing HasInfo with public `name, surname` and private `address, phone`; its `getInfo()` calls Address and Phone `getInfo()` to produce the combined output. Create one object from each class and call `getInformation()` from User.

**Introduction:** The interface guarantees that Address, Phone and User all implement `getInfo()`. User contains Address and Phone objects as private properties (composition) and delegates getInfo() calls to them.

**Syntax & Format:**
```php
interface HasInfo { public function getInfo(): string; }
class Address implements HasInfo { public function getInfo(): string { ... } }
return "User: {$this->name} {$this->surname} " . $this->address->getInfo() . ' ' . $this->phone->getInfo();
```

**Code:**
```php
<?php
interface HasInfo { public function getInfo(): string; }

class Address implements HasInfo {
    public string $street; public $number; public string $city;
    public function __construct(string $street, $number, string $city) {
        $this->street = $street; $this->number = $number; $this->city = $city;
    }
    public function getInfo(): string {
        return "Address: street {$this->street}, number {$this->number}, city {$this->city}";
    }
}

class Phone implements HasInfo {
    public string $prefix; public $number;
    public function __construct(string $prefix, $number) {
        $this->prefix = $prefix; $this->number = $number;
    }
    public function getInfo(): string {
        return "Number: {$this->prefix} / {$this->number}";
    }
}

class User implements HasInfo {
    public string $name; public string $surname;
    private Address $address; private Phone $phone;
    public function __construct(string $name, string $surname, Address $address, Phone $phone) {
        $this->name = $name; $this->surname = $surname;
        $this->address = $address; $this->phone = $phone;
    }
    public function getInfo(): string {
        return "User: {$this->name} {$this->surname} " .
               $this->address->getInfo() . ' ' . $this->phone->getInfo();
    }
    public function getInformation(): string { return $this->getInfo(); }
}

$address = new Address('New Road', 25, 'Kathmandu');
$phone = new Phone('+977', '9812345678');
$user = new User('Rupesh', 'Karki', $address, $phone);
echo $user->getInformation();
?>
```
**Output:** `User: Rupesh Karki Address: street New Road, number 25, city Kathmandu Number: +977 / 9812345678`

---

## Question 6 · User, AdminUser & Customer Classes

**Question:** Create `User` with 3 protected properties `$name, $surname, $username` set by constructor, protected `$is_admin = false`, a method that checks if user is admin and a method that prints full name (with `(admin)` at end if admin). `Customer` extends User with private `$city, $state, $country` and setters/getters; constructor same parameters; `location()` returns `'$city, $state, $country'`. `AdminUser` extends User; constructor same parameters and sets `$is_admin = true`. Create objects from each class, print full name and `is_admin` for each, and location for Customer only.

**Introduction:** Both AdminUser and Customer inherit User properties and methods. AdminUser sets the protected `$is_admin` flag to true, while Customer adds private location properties with getters/setters and a `location()` method.

**Syntax & Format:**
```php
class AdminUser extends User {
    public function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
        $this->is_admin = true;
    }
}
```

**Code:**
```php
<?php
class User {
    protected string $name; protected string $surname; protected string $username;
    protected bool $is_admin = false;
    public function __construct(string $name, string $surname, string $username) {
        $this->name = $name; $this->surname = $surname; $this->username = $username;
    }
    public function isAdmin(): bool { return $this->is_admin; }
    public function printFullName(): string {
        return $this->name . ' ' . $this->surname . ($this->is_admin ? ' (admin)' : '');
    }
}

class AdminUser extends User {
    public function __construct(string $name, string $surname, string $username) {
        parent::__construct($name, $surname, $username);
        $this->is_admin = true;
    }
}

class Customer extends User {
    private string $city = ''; private string $state = ''; private string $country = '';
    public function setCity(string $c): void { $this->city = $c; }
    public function getCity(): string { return $this->city; }
    public function setState(string $s): void { $this->state = $s; }
    public function getState(): string { return $this->state; }
    public function setCountry(string $c): void { $this->country = $c; }
    public function getCountry(): string { return $this->country; }
    public function location(): string { return "{$this->city}, {$this->state}, {$this->country}"; }
}

$user = new User('Rupesh', 'Karki', 'rupesh');
$admin = new AdminUser('Admin', 'User', 'admin');
$customer = new Customer('Sita', 'Sharma', 'sita');
$customer->setCity('Kathmandu'); $customer->setState('Bagmati'); $customer->setCountry('Nepal');

echo $user->printFullName() . ' | is_admin=' . ($user->isAdmin() ? 'true' : 'false') . "\n";
echo $admin->printFullName() . ' | is_admin=' . ($admin->isAdmin() ? 'true' : 'false') . "\n";
echo $customer->printFullName() . ' | is_admin=' . ($customer->isAdmin() ? 'true' : 'false') . "\n";
echo 'Customer location: ' . $customer->location();
?>
```
**Output:** Rupesh Karki | false; Admin User (admin) | true; Sita Sharma | false; Customer location: Kathmandu, Bagmati, Nepal.

---

## Question 7 · Shape Interface · Circle & Square

**Question:** Implement interface in PHP with specific properties (e.g. radius for Circle class and side for Square class) to ensure multiple classes provide their own implementations of a method (e.g. calculateArea), while leveraging these properties for calculations.

**Introduction:** Interface `Shape` declares `calculateArea()`. `Circle` implements it using its private `$radius` property (`πr²`) and `Square` implements it using its private `$side` property (`side²`).

**Syntax & Format:**
```php
interface Shape { public function calculateArea(): float; }
class Circle implements Shape { public function calculateArea(): float { return M_PI * $this->radius ** 2; } }
class Square implements Shape { public function calculateArea(): float { return $this->side * $this->side; } }
```

**Code:**
```php
<?php
interface Shape { public function calculateArea(): float; }

class Circle implements Shape {
    private float $radius;
    public function __construct(float $radius) { $this->radius = $radius; }
    public function getRadius(): float { return $this->radius; }
    public function setRadius(float $radius): void { $this->radius = $radius; }
    public function calculateArea(): float { return M_PI * $this->radius * $this->radius; }
}

class Square implements Shape {
    private float $side;
    public function __construct(float $side) { $this->side = $side; }
    public function getSide(): float { return $this->side; }
    public function setSide(float $side): void { $this->side = $side; }
    public function calculateArea(): float { return $this->side * $this->side; }
}

foreach ([new Circle(7), new Square(5)] as $shape) {
    echo get_class($shape) . ' area = ' . number_format($shape->calculateArea(), 2) . "\n";
}
?>
```
**Output:** Circle area = 153.94; Square area = 25.00.

---

## Question 8 · jQuery Effects

**Question:** Create a webpage with different buttons to implement jQuery effect methods: `hide, show, toggle, fadeIn, fadeOut, fadeToggle, slideUp, slideDown, slideToggle, animate`.

**Introduction:** The page includes a target box and ten buttons. jQuery selectors attach click events to buttons and call the corresponding effect methods on `#effectBox`; each method accepts a duration and a callback that writes to the effect log.

**Syntax & Format:**
```js
$('#box').hide('slow');  $('#box').show('slow');  $('#box').toggle('slow');
$('#box').fadeIn('slow'); $('#box').fadeOut('slow'); $('#box').fadeToggle('slow');
$('#box').slideUp('slow'); $('#box').slideDown('slow'); $('#box').slideToggle('slow');
$('#box').animate({ width: '380px', height: '180px', opacity: 0.85 }, 700);
```

**Code:**
```html
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<div id="effectBox">jQuery Effects Box</div>
<button id="btnHide">hide()</button> <button id="btnShow">show()</button>
<button id="btnToggle">toggle()</button> <button id="btnFadeIn">fadeIn()</button>
<button id="btnFadeOut">fadeOut()</button> <button id="btnFadeToggle">fadeToggle()</button>
<button id="btnSlideUp">slideUp()</button> <button id="btnSlideDown">slideDown()</button>
<button id="btnSlideToggle">slideToggle()</button> <button id="btnAnimate">animate()</button>
<script>
$(function () {
  const $box = $('#effectBox');
  $('#btnHide').on('click', () => $box.hide('slow'));
  $('#btnShow').on('click', () => $box.show('slow'));
  $('#btnToggle').on('click', () => $box.toggle('slow'));
  $('#btnFadeIn').on('click', () => $box.fadeIn('slow'));
  $('#btnFadeOut').on('click', () => $box.fadeOut('slow'));
  $('#btnFadeToggle').on('click', () => $box.fadeToggle('slow'));
  $('#btnSlideUp').on('click', () => $box.slideUp('slow'));
  $('#btnSlideDown').on('click', () => $box.slideDown('slow'));
  $('#btnSlideToggle').on('click', () => $box.slideToggle('slow'));
  $('#btnAnimate').on('click', () => $box.animate({
    width: '380px', height: '180px', borderRadius: '60px', opacity: 0.85
  }, 700));
});
</script>
```
**Output:** Box changes with each effect; log displays `fadeOut() completed`, `fadeIn() completed`, `animate() completed (expanded)`.

---

## Question 9 · jQuery Registration Form Validation

**Question:** Create a web page with a registration form and validate using jQuery: Name (not empty, no numbers), Username (not empty, no spaces/special characters except `_`), Phone (not empty, numbers only, starts with 98/97/96), Gender (not empty), Address (not empty), Email (not empty and includes `@`), Password (not empty, ≥8 chars with digit, uppercase, lowercase and special character), Course (selected from dropdown). Fields also include Website.

**Introduction:** On form submit, jQuery prevents the default page reload, reads all field values, validates them with regular expressions/conditions, displays red error messages beside invalid fields and shows a green success alert when all rules pass.

**Syntax & Format:**
```js
$('#form').on('submit', function (e) {
  e.preventDefault();
  if (/[0-9]/.test(name)) errors.name = 'Name must not contain numbers.';
  // validate all fields...
});
```

**Code (validation core):**
```js
$(function () {
  const courseList = ['BCA', 'BCS', 'BIT', 'BSc CSIT', 'BIM'];

  function validate() {
    const errors = {};
    const name = $('#name').val().trim();
    const username = $('#username').val().trim();
    const phone = $('#phone').val().trim();
    const address = $('#address').val().trim();
    const email = $('#email').val().trim();
    const password = $('#password').val();
    const gender = $('input[name="gender"]:checked').val() || '';
    const course = $('#course').val();

    if (name === '') errors.name = 'Name is required.';
    else if (/[0-9]/.test(name)) errors.name = 'Name must not contain numbers.';

    if (username === '') errors.username = 'Username is required.';
    else if (!/^[A-Za-z0-9_]+$/.test(username))
      errors.username = 'No spaces or special characters allowed except underscore (_).';

    if (phone === '') errors.phone = 'Phone is required.';
    else if (!/^[0-9]+$/.test(phone)) errors.phone = 'Phone must contain digits only.';
    else if (!/^(98|97|96)/.test(phone)) errors.phone = 'Phone must start with 98, 97 or 96.';

    if (gender === '') errors.gender = 'Please select a gender.';
    if (address === '') errors.address = 'Address is required.';

    if (email === '') errors.email = 'Email is required.';
    else if (email.indexOf('@') === -1) errors.email = 'Email must include the @ symbol.';

    if (password === '') errors.password = 'Password is required.';
    else if (password.length < 8 || !/[0-9]/.test(password) || !/[A-Z]/.test(password) ||
             !/[a-z]/.test(password) || !/[^A-Za-z0-9]/.test(password))
      errors.password = 'Password needs 8+ chars with digit, uppercase, lowercase and special character.';

    if (course === '' || courseList.indexOf(course) === -1)
      errors.course = 'Please select a course.';

    // show errors beside fields and success alert when no errors
    return Object.keys(errors).length === 0;
  }

  $('#jqRegForm').on('submit', function (e) {
    e.preventDefault();
    validate();
  });
});
```
**Output:** Valid sample → green success message with all fields valid; invalid sample → 8 highlighted fields with error messages.

---

## Question 10 · AJAX Login with jQuery & PHP

**Question:** Create a form asking users to enter userid and password. On submit, submit the data to a backend page written in PHP using AJAX (jQuery). The page should not reload or redirect. If valid, the login form should show a welcome message by hiding the input boxes; otherwise ask the user to try again.

**Introduction:** jQuery intercepts the form submit, prevents the default reload and sends the userid/password with `$.ajax()` to `ajax_login.php`. The PHP backend returns JSON; on `success: true` the input box is hidden and a welcome message is shown; on failure the form remains with a “try again” message.

**Syntax & Format:**
```js
$.ajax({
  url: 'ajax_login.php', method: 'POST', dataType: 'json',
  data: { userid: userid, password: password },
  success: function (response) { if (response.success) { ... } }
});
```

**Code (frontend):**
```js
$(function () {
  $('#ajaxLoginForm').on('submit', function (event) {
    event.preventDefault();
    const userid = $('#userid').val().trim();
    const password = $('#password').val();

    $.ajax({
      url: 'ajax_login.php',
      method: 'POST',
      dataType: 'json',
      data: { userid: userid, password: password },
      success: function (response) {
        if (response.success) {
          $('#loginBox').hide();                       // hide input boxes
          $('#welcomeBox').removeClass('hidden').text('✓ ' + response.message);
        } else {
          $('#loginMessage').removeClass('hidden').addClass('alert error')
              .text('✗ ' + response.message + ' Please try again.');
        }
      }
    });
  });
});
```
**Backend — `ajax_login.php`:**
```php
<?php
header('Content-Type: application/json; charset=utf-8');
$users = ['admin' => 'Admin@123', 'student' => 'Student@123'];
$userid = trim($_POST['userid'] ?? '');
$password = $_POST['password'] ?? '';

if (isset($users[$userid]) && $users[$userid] === $password) {
    echo json_encode(['success' => true, 'userid' => $userid,
                      'message' => 'Welcome, ' . $userid . '! Login successful.']);
} else {
    echo json_encode(['success' => false,
                      'message' => 'Invalid user ID or password. Please try again.']);
}
?>
```
**Output:** admin / Admin@123 → login form hidden, welcome message “✓ Welcome, admin! Login successful.” shown; wrong password → error message and form remains.

---

## Question 11 · AJAX · Display bca.txt Content (XMLHttpRequest)

**Question:** Write program to display content from `bca.txt` (description related to BCA) into webpage using AJAX based on JavaScript.

**Introduction:** The page creates an `XMLHttpRequest` object, opens a GET request for `bca.txt`, and when `readyState === 4` and `status === 200` puts `xhr.responseText` into the content area without reloading the page.

**Syntax & Format:**
```js
var xhr = new XMLHttpRequest();
xhr.open('GET', 'bca.txt', true);
xhr.onreadystatechange = function () {
  if (xhr.readyState === 4 && xhr.status === 200) { content.textContent = xhr.responseText; }
};
xhr.send();
```

**Code:**
```html
<div id="bcaStatus">Loading...</div>
<div id="bcaContent"></div>
<script>
function loadBcaContent() {
  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'bca.txt', true);
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        document.getElementById('bcaContent').textContent = xhr.responseText;
        document.getElementById('bcaStatus').textContent =
          'AJAX request completed (status 200). Loaded ' + xhr.responseText.length + ' characters.';
      } else {
        document.getElementById('bcaContent').textContent = 'Error loading bca.txt';
      }
    }
  };
  xhr.send();
}
loadBcaContent();
</script>
```
**Output:** Status “✓ AJAX request completed (status 200)…”, BCA description (1031 characters) displayed from `bca.txt`.

---

## Question 12 · AJAX · Movies API Table

**Question:** Display content from `https://freetestapi.com/api/v1/movies` using AJAX based on JavaScript with columns: ID, Title, Poster, Year, Genre, Rating, Director, Country, Language, Actors.

**Introduction:** The page uses `XMLHttpRequest` to GET the movies API URL, parses JSON and dynamically builds table rows for each movie. Array fields (`genre`, `actors`) are joined with commas and all text is escaped. If the external API is unreachable (DNS/offline), a cached sample response with the same fields is displayed so the table can still be demonstrated.

**Syntax & Format:**
```js
const xhr = new XMLHttpRequest();
xhr.open('GET', 'https://freetestapi.com/api/v1/movies', true);
xhr.onreadystatechange = function () {
  if (xhr.readyState === 4 && xhr.status === 200) {
    const movies = JSON.parse(xhr.responseText);
    renderMovies(movies);
  }
};
xhr.onerror = function () { renderMovies(fallbackMovies); };
xhr.send();
```

**Code (core):**
```js
function renderMovies(movies) {
  const tbody = document.getElementById('moviesBody');
  tbody.innerHTML = '';
  movies.forEach(function (movie) {
    const tr = document.createElement('tr');
    tr.innerHTML =
      '<td>' + movie.id + '</td>' +
      '<td>' + movie.title + '</td>' +
      '<td><img class="poster" src="' + movie.poster + '" width="44" height="62"></td>' +
      '<td>' + movie.year + '</td>' +
      '<td>' + (Array.isArray(movie.genre) ? movie.genre.join(', ') : movie.genre) + '</td>' +
      '<td>' + movie.rating + '</td>' +
      '<td>' + movie.director + '</td>' +
      '<td>' + movie.country + '</td>' +
      '<td>' + movie.language + '</td>' +
      '<td>' + (Array.isArray(movie.actors) ? movie.actors.join(', ') : movie.actors) + '</td>';
    tbody.appendChild(tr);
  });
}

function loadMovies() {
  const xhr = new XMLHttpRequest();
  xhr.open('GET', 'https://freetestapi.com/api/v1/movies', true);
  xhr.timeout = 8000;
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      try { renderMovies(JSON.parse(xhr.responseText)); }
      catch (e) { renderMovies(fallbackMovies); }
    }
  };
  xhr.onerror = function () { renderMovies(fallbackMovies); };
  xhr.ontimeout = function () { renderMovies(fallbackMovies); };
  xhr.send();
}
loadMovies();
```
**Output:** Table with 6 movies and all requested columns (ID, Title, Poster, Year, Genre, Rating, Director, Country, Language, Actors). Note shown: live API unreachable from this network, cached sample response displayed.

---

## Question 13 · AJAX Username Availability (XMLHttpRequest)

**Question:** Create a webpage that asks username for password reset. When the user types a username, the page must display whether the username is available or not from the database table using AJAX with the `XMLHttpRequest` object.

**Introduction:** On each input (with a small debounce), JavaScript creates an `XMLHttpRequest` and sends GET to `check_username.php?username=...`. The PHP backend queries the MySQL `users` table with a prepared statement and returns JSON `{available: true/false, message: ...}`; the page shows a green available or red already-taken message.

**Syntax & Format:**
```js
xhr = new XMLHttpRequest();
xhr.open('GET', 'check_username.php?username=' + encodeURIComponent(username), true);
xhr.onreadystatechange = function () {
  if (xhr.readyState === 4 && xhr.status === 200) {
    var data = JSON.parse(xhr.responseText);
    // data.available → show message
  }
};
xhr.send();
```

**Code (frontend):**
```js
function checkUsername(username) {
  xhr = new XMLHttpRequest();
  var url = 'check_username.php?username=' + encodeURIComponent(username);
  xhr.open('GET', url, true);
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      var data = JSON.parse(xhr.responseText);
      var result = document.getElementById('usernameResult');
      if (data.available) {
        result.className = 'alert success';
        result.textContent = '✓ ' + data.message;
      } else {
        result.className = 'alert error';
        result.textContent = '✗ ' + data.message;
      }
    }
  };
  xhr.send();
}
```
**Backend — `check_username.php`:**
```php
<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
$username = trim($_GET['username'] ?? '');
$pdo = db3();
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$exists = $stmt->fetch();

echo json_encode([
    'username' => $username,
    'available' => !$exists,
    'message' => $exists
        ? 'Username "' . $username . '" is already taken in the users table.'
        : 'Username "' . $username . '" is available. You can use it.',
]);
?>
```
**Output:** `new_user_2026` → available (green); `rupesh_karki` → already taken in users table (red). Users table displayed: rupesh_karki, sita_sharma, ram_thapa, admin.

---

## Question 14 · AJAX Country & City Dropdown (XMLHttpRequest)

**Question:** Create a webpage with country and city dropdown boxes. When a country is selected, list city names according to the country using AJAX with `XMLHttpRequest`.

**Introduction:** When the country `<select>` changes, JavaScript sends an `XMLHttpRequest` GET request to `get_cities.php?country=...`. The PHP script returns a JSON object with a `cities` array, and the page fills the city dropdown dynamically.

**Syntax & Format:**
```js
var xhr = new XMLHttpRequest();
xhr.open('GET', 'get_cities.php?country=' + encodeURIComponent(country), true);
xhr.onreadystatechange = function () {
  if (xhr.readyState === 4 && xhr.status === 200) {
    var data = JSON.parse(xhr.responseText);
    data.cities.forEach(function (city) { /* add option */ });
  }
};
xhr.send();
```

**Code (frontend):**
```js
function loadCities(country) {
  var xhr = new XMLHttpRequest();
  var url = 'get_cities.php?country=' + encodeURIComponent(country);
  xhr.open('GET', url, true);
  citySelect.innerHTML = '<option value="">Loading...</option>';
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      var data = JSON.parse(xhr.responseText);
      citySelect.innerHTML = '';
      data.cities.forEach(function (city) {
        var opt = document.createElement('option');
        opt.value = city;
        opt.textContent = city;
        citySelect.appendChild(opt);
      });
    }
  };
  xhr.send();
}
countrySelect.addEventListener('change', function () { loadCities(countrySelect.value); });
loadCities(countrySelect.value);
```
**Backend — `get_cities.php`:**
```php
<?php
header('Content-Type: application/json; charset=utf-8');
$locations = [
    'Nepal' => ['Kathmandu', 'Pokhara', 'Lalitpur', 'Bhaktapur', 'Biratnagar', 'Birgunj'],
    'India' => ['New Delhi', 'Mumbai', 'Bengaluru', 'Chennai', 'Kolkata', 'Hyderabad'],
    'China' => ['Beijing', 'Shanghai', 'Guangzhou', 'Shenzhen', 'Chengdu'],
    // Japan, United States, United Kingdom, Australia ...
];
$country = trim($_GET['country'] ?? '');
$cities = $locations[$country] ?? [];
echo json_encode(['country' => $country, 'cities' => $cities, 'count' => count($cities)]);
?>
```
**Output:** Nepal → Kathmandu, Pokhara, Lalitpur, Bhaktapur, Biratnagar, Birgunj (6 cities); India → New Delhi, Mumbai, Bengaluru, Chennai, Kolkata, Hyderabad.

---

## Question 15 · AJAX · Display bca.txt Content (jQuery AJAX)

**Question:** Write program to display content from `bca.txt` (description related to BCA) into webpage using AJAX based on JavaScript.

**Introduction:** This version loads the same `bca.txt` file using jQuery AJAX. `$.ajax()` requests the text file with `dataType: 'text'` and displays the returned content in the page without reloading.

**Syntax & Format:**
```js
$.ajax({
  url: 'bca.txt', method: 'GET', dataType: 'text',
  success: function (data) { $('#content').text(data); }
});
```

**Code:**
```html
<div id="jqBcaStatus">Loading...</div>
<div id="jqBcaContent"></div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {
  $.ajax({
    url: 'bca.txt',
    method: 'GET',
    dataType: 'text',
    cache: false,
    success: function (data) {
      $('#jqBcaContent').text(data);
      $('#jqBcaStatus').text('✓ jQuery AJAX request completed. Loaded ' + data.length + ' characters.');
    },
    error: function (xhr, status, error) {
      $('#jqBcaContent').text('Error loading bca.txt: ' + error);
    }
  });
});
</script>
```
**Output:** BCA description text loaded from `bca.txt`; status shows “✓ jQuery AJAX request completed successfully. Loaded 1031 characters from bca.txt.”

---

## Question 16 · CMS Report · WordPress & Joomla Installation

**Question:** Prepare report showing steps of installation of WordPress and Joomla CMS. (print)

**Introduction:** WordPress and Joomla are open-source PHP/MySQL CMS applications. WordPress installs through a short web installer after creating `wp-config.php`; Joomla uses a multi-step browser installation wizard (Main Configuration → Database Configuration → Overview → Install).

**Syntax & Format (Key config):**
```php
// WordPress wp-config.php
define('DB_NAME', 'wordpress_db');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_HOST', 'localhost');
```

**Code / Steps summary:**
1. Start Apache and MySQL in XAMPP.
2. Download WordPress (`wordpress.org/latest.zip`) and Joomla (`joomla.org/download`) and extract into `htdocs/wordpress` and `htdocs/joomla`.
3. Create databases `wordpress_db` and `joomla_db` in phpMyAdmin with `utf8mb4_unicode_ci`.
4. WordPress: copy `wp-config-sample.php` → `wp-config.php`, set DB constants, open `/wordpress/wp-admin/install.php`, choose language, site title, admin user/password/email, click Install, then log in at `/wp-admin`.
5. Joomla: open `/joomla`, enter Main Configuration, Database Configuration (MySQLi, host localhost, DB `joomla_db`, user root, table prefix `jos_`), check Overview, click Install, remove `installation` folder, log in at `/administrator`.

**Output:** Full printable report: `docs/Lab3_Q16_WordPress_Joomla_Installation_Report.pdf` (also part of `docs/Lab3_CMS_Reports.pdf`). Screenshot: `docs/lab3_outputs/q16.png`. WordPress dashboard screenshot in `lab3/cms-assets/wp_dashboard.png`.

---

## Question 17 · CMS Report · Create Post and Page (WordPress & Joomla)

**Question:** Prepare report showing steps of creating post and page into WordPress and Joomla CMS. (print)

**Introduction:** WordPress separates dynamic posts (Posts) from static pages (Pages). Joomla uses Articles for content; static pages are Articles displayed through Single Article menu items or Category Blog menus.

**Syntax & Format (WordPress menu path):**
```
Posts → Add New Post   |   Pages → Add New Page
Content → Articles → New   (Joomla article/page)
```

**Code / Steps summary:**
- **WordPress post:** Dashboard → Posts → Add New; enter title/content; choose category, tags, featured image; Publish; View Post.
- **WordPress page:** Dashboard → Pages → Add New; title/content; optional Parent/Order; Publish; View Page.
- **Joomla article (post):** Administrator → Content → Articles → New; title, alias, category, featured option, editor content, publishing options; Save & Close; create a Single Article menu item to show it.
- **Joomla page:** Create an Article for page content, then Menus → Main Menu → New → Menu Item Type → Articles → Single Article (or Category Blog) and Save.

**Output:** Full printable report: `docs/Lab3_Q17_Create_Post_Page_Report.pdf` with WordPress posts/pages/admin screenshots; screenshot: `docs/lab3_outputs/q17.png`.

---

## Question 18 · CMS Report · Create and Manage Menus (WordPress & Joomla)

**Question:** Prepare report showing steps to create and manage menu in WordPress and Joomla CMS. (print)

**Introduction:** Menus provide site navigation. WordPress manages menus from Appearance → Menus (or Navigation block in block themes). Joomla manages menus from Menus → Manage and places menu modules in template positions.

**Syntax & Format (WordPress menu creation):**
```
Appearance → Menus → Menu Name → Create Menu → Add items → Display location → Save Menu
```

**Code / Steps summary:**
- **WordPress:** Appearance → Menus → enter Menu Name → Create Menu; add Pages/Posts/Categories/Custom Links with “Add to Menu”; drag/drop to reorder or indent sub-items; edit labels/remove items; set Display location (Primary/Footer); Save Menu; manage locations under Appearance → Menus → Manage Locations.
- **Joomla:** Menus → Manage → New to create a menu (title, menu type); publish its mod_menu module in Content → Site Modules and assign a position; add items via Menus → [Menu] → New, choose Menu Item Type (Single Article, Category Blog, System Links → URL, etc.), set title/alias, parent, ordering, status, page display; Save & Close; reorder by dragging ordering or editing Ordering; unpublish/trash items as needed.

**Output:** Full printable report: `docs/Lab3_Q18_Menus_Report.pdf` with WordPress Menus screenshot (`lab3/cms-assets/wp_menus.png`); screenshot: `docs/lab3_outputs/q18.png`.

---

## Question 19 · Blog Website Using WordPress

**Question:** Create blog website using WordPress or Joomla.

**Introduction:** A complete blog website named **BCA Tech Blog** was created using WordPress running locally on XAMPP. It uses the Twenty Twenty-One theme, MySQL database `wordpress_lab3`, four published posts with categories and featured images, three pages, and a custom Main Menu assigned to the header and footer.

**Syntax & Format (setup outline):**
```
Download WordPress → extract to lab3/wordpress
Create DB wordpress_lab3 → configure wp-config.php
Run install.php → login /wp-admin
Create posts/pages/categories → Appearance → Menus → assign Primary menu
```

**Code / Configuration summary:**
```php
// wp-config.php (local)
define('DB_NAME', 'wordpress_lab3');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_HOST', '127.0.0.1');
define('WP_HOME', 'http://localhost:8000/lab3/wordpress');
define('WP_SITEURL', 'http://localhost:8000/lab3/wordpress');
```
**Blog content:**
- **Posts:** Learning PHP Object-Oriented Programming (Programming); Getting Started with AJAX in Web Pages (Technology); jQuery Effects and Form Validation Tips (Programming); BCA Semester Guide: Subjects, Labs and Projects (College Life).
- **Pages:** About, Courses, Contact.
- **Menu:** Main Menu — Home, About, Courses, Contact (Primary & Secondary locations).
- **Admin credentials:** `admin / Admin@12345`.
- **Setup files:** `lab3/wordpress-setup/` (SQL dump `wordpress_lab3.sql`, uploads, README).

**Output:** Live local blog at `http://localhost:8000/lab3/wordpress/`; screenshot: `docs/lab3_outputs/q19.png`. Blog overview page: `http://localhost:8000/lab3/q19.php`.

---

## Printing Outputs

- Open `docs/Lab3_Outputs.pdf` (landscape A4) for all browser output screenshots with full localhost URLs.
- Print the CMS reports separately:
  - `docs/Lab3_Q16_WordPress_Joomla_Installation_Report.pdf`
  - `docs/Lab3_Q17_Create_Post_Page_Report.pdf`
  - `docs/Lab3_Q18_Menus_Report.pdf`
  - or combined `docs/Lab3_CMS_Reports.pdf`.
- Individual full browser-window screenshots are in `docs/lab3_outputs/`.
