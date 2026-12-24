# Lab 2 · Handwritten Report Guide (PHP)

**Lab:** Scripting Language · BCA 4th Semester  
**Lab Set:** 2 — PHP Practice Questions (37 questions)  
**Run locally:** `http://localhost:8000/lab2/q01.php` … `q37.php` (PHP built-in server or XAMPP Apache)  
**Print-ready outputs:** `docs/Lab2_Outputs.pdf` (landscape A4, actual full browser-window screenshots with localhost URL)

> **How to run:** start MySQL from XAMPP, then from the project root run  
> `C:\xampp\php\php.exe -S localhost:8000 -t .`  
> and open `http://localhost:8000/lab2/index.php`.  
> Q29–Q31 use MySQL database `scripting_lab2` (host `127.0.0.1`, user `root`, empty password) and create their tables automatically.

---

## Question 1 · PHP Variables and Data Types

**Question:** Create variables with different data types. (a) Print all the data using `echo` and `print`. (b) Display content of array using `print_r` and `var_dump`. (c) Display result of checking data types.

**Introduction:** PHP variables can store different data types such as integer, float, string, boolean, NULL, array and object. `echo` and `print` display scalar values, `print_r()` and `var_dump()` display arrays and objects, and functions like `gettype()`, `is_int()`, `is_string()`, `is_array()` check data types.

**Syntax & Format:**
```php
$var = value;          echo $var;      print $var;
print_r($array);       var_dump($array);
gettype($var);  is_int($var);  is_string($var);  is_array($var);
```

**Code:**
```php
<?php
$integer = 42;
$float = 3.14;
$string = 'Scripting Language';
$boolean = true;
$nullValue = null;
$indexedArray = ['HTML', 'CSS', 'JavaScript', 'PHP'];
$assocArray = ['name' => 'Ram Bahadur', 'address' => 'Lalitpur', 'phone' => 98454545];
$object = (object)['language' => 'PHP', 'version' => '8.2'];

// a. echo and print for scalar values
echo 'Integer: ' . $integer . '<br>';
print 'Float: ' . $float . '<br>';
echo 'String: ' . $string . '<br>';
echo 'Boolean: ' . $boolean . '<br>';   // true prints as 1
echo 'NULL: ' . $nullValue . '<br>';    // prints nothing

// b. Array / object display
echo '<pre>';
print_r($indexedArray);
print_r($assocArray);
echo '</pre>';
var_dump($indexedArray);
var_dump($assocArray);
var_dump($object);

// c. Data type checking
echo gettype($integer);      // integer
echo gettype($float);        // double
echo is_int($integer) ? 'true' : 'false';
echo is_string($string) ? 'true' : 'false';
echo is_array($indexedArray) ? 'true' : 'false';
echo is_object($object) ? 'true' : 'false';
?>
```
**Output:** Table of echo/print values, `print_r` / `var_dump` array output, and data-type check results (`is_int`, `is_float`, `is_string`, `is_bool`, `is_null`, `is_array`, `is_object` all `true` for their matching types).

---

## Question 2 · Area of a Circle

**Question:** Calculate area of circle taking radius input and defining value of PI as constant value.

**Introduction:** The constant `PI` is defined using `define()`. The radius is taken from an HTML form and the area is calculated using the formula `Area = PI × r × r`.

**Syntax & Format:**
```php
define('PI', 3.14159265358979);
$area = PI * $radius * $radius;
```

**Code:**
```php
<?php
define('PI', 3.14159265358979);
$radius = $_POST['radius'] ?? 7;
if (is_numeric($radius) && $radius >= 0) {
    $area = PI * $radius * $radius;
    echo "Radius = $radius <br>";
    echo "Area of circle = PI × r² = " . PI * $radius * $radius . "<br>";
    echo "Area = " . number_format($area, 2);
} else {
    echo "Please enter a non-negative radius.";
}
?>
<form method="post">
  <input type="number" step="any" name="radius" value="<?= $radius ?>">
  <button type="submit">Calculate Area</button>
</form>
```
**Output (radius 7):** `Area = 153.94`

---

## Question 3 · Convert Minutes to Seconds

**Question:** Write a function that takes an integer minutes and converts it to seconds.

**Introduction:** One minute contains 60 seconds, so the function multiplies the given minutes by 60 and returns the result.

**Syntax & Format:**
```php
function minutesToSeconds($minutes) { return $minutes * 60; }
```

**Code:**
```php
<?php
function minutesToSeconds(int $minutes): int {
    return $minutes * 60;
}
$minutes = $_POST['minutes'] ?? 5;
$seconds = minutesToSeconds((int)$minutes);
echo "$minutes minutes = $seconds seconds";
?>
```
**Output (5 minutes):** `5 minutes = 300 seconds`

---

## Question 4 · Sum of Two Numbers

**Question:** Create a function that takes two numbers as arguments and returns their sum.

**Introduction:** The function accepts two numeric parameters, adds them using the `+` operator and returns the sum.

**Syntax & Format:**
```php
function addNumbers($a, $b) { return $a + $b; }
```

**Code:**
```php
<?php
function addNumbers(float $a, float $b): float {
    return $a + $b;
}
$a = $_POST['a'] ?? 12;
$b = $_POST['b'] ?? 8;
echo "Sum = addNumbers($a, $b) = " . addNumbers((float)$a, (float)$b);
?>
```
**Output (12 and 8):** `Sum = 20`

---

## Question 5 · Area of a Triangle

**Question:** Write a function that takes the base and height of a triangle and return its area.

**Introduction:** The area of a triangle is half the product of its base and height. The function takes base and height and returns `0.5 × base × height`.

**Syntax & Format:**
```php
function triangleArea($base, $height) { return 0.5 * $base * $height; }
```

**Code:**
```php
<?php
function triangleArea(float $base, float $height): float {
    return 0.5 * $base * $height;
}
$base = $_POST['base'] ?? 10;
$height = $_POST['height'] ?? 6;
$area = triangleArea((float)$base, (float)$height);
echo "Area of triangle = ½ × base × height = $area";
?>
```
**Output (base 10, height 6):** `Area = 30`

---

## Question 6 · Age in Days

**Question:** Create a function that takes the age in years and returns the age in days.

**Introduction:** The function multiplies the age in years by 365 to convert it into days.

**Syntax & Format:**
```php
function ageInDays($age) { return $age * 365; }
```

**Code:**
```php
<?php
function ageInDays(int $age): int {
    return $age * 365;
}
$age = $_POST['age'] ?? 25;
echo "Age in days = " . ageInDays((int)$age) . " days";
?>
```
**Output (25 years):** `9125 days`

---

## Question 7 · Football Team Points

**Question:** Calculate total points obtained by a football team based on wins, draws and losses. Create a user-defined function accepting wins, draws and losses. Win = 3 points, Draw = 1 point, Loss = 0 points. Create an HTML form and validate input to prevent invalid or negative values.

**Introduction:** The form accepts wins, draws and losses. PHP validates that each value is a non-negative integer, calls a user-defined function `calculatePoints()` using the rules (win = 3, draw = 1, loss = 0), and displays total games played and total points.

**Syntax & Format:**
```php
$points = ($wins * 3) + ($draws * 1) + ($losses * 0);
$games = $wins + $draws + $losses;
preg_match('/^\d+$/', $value);   // non-negative integer validation
```

**Code:**
```php
<?php
function calculatePoints(int $wins, int $draws, int $losses): int {
    return ($wins * 3) + ($draws * 1) + ($losses * 0);
}
function totalGames(int $wins, int $draws, int $losses): int {
    return $wins + $draws + $losses;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['wins', 'draws', 'losses'] as $field) {
        if (!preg_match('/^\d+$/', trim((string)($_POST[$field] ?? '')))) {
            $errors[] = ucfirst($field) . ' must be a non-negative integer.';
        }
    }
    if (!$errors) {
        $wins = (int)$_POST['wins'];
        $draws = (int)$_POST['draws'];
        $losses = (int)$_POST['losses'];
        echo 'Total games played: ' . totalGames($wins, $draws, $losses) . '<br>';
        echo 'Total points: ' . calculatePoints($wins, $draws, $losses);
    } else {
        echo implode(' ', $errors);
    }
}
?>
<form method="post">
  Wins: <input type="number" min="0" name="wins" value="5">
  Draws: <input type="number" min="0" name="draws" value="3">
  Losses: <input type="number" min="0" name="losses" value="2">
  <button type="submit">Calculate Points</button>
</form>
```
**Output (5 wins, 3 draws, 2 losses):** Total games = 10, Total points = 18

---

## Question 8 · Equal String Length Check

**Question:** Create a function that takes two strings as arguments and returns true or false depending on whether the total number of characters in the first string is equal to the total number of characters in the second string.

**Introduction:** The `strlen()` function returns the number of characters in a string. The function compares the lengths of both strings using `===` and returns `true` or `false`.

**Syntax & Format:**
```php
function sameLength($a, $b) { return strlen($a) === strlen($b); }
```

**Code:**
```php
<?php
function sameLength(string $first, string $second): bool {
    return strlen($first) === strlen($second);
}
$first = $_POST['first'] ?? 'Hello';
$second = $_POST['second'] ?? 'World';
$result = sameLength($first, $second);
echo "sameLength('$first', '$second') = " . ($result ? 'true' : 'false');
?>
```
**Output (Hello, World):** `true` (both have 5 characters)

---

## Question 9 · Divisible by 5

**Question:** Create a function that returns true if an integer is evenly divisible by 5, and false otherwise.

**Introduction:** The modulus operator `%` returns the remainder after division. A number is evenly divisible by 5 when `number % 5 == 0`.

**Syntax & Format:**
```php
function isDivisibleByFive($n) { return $n % 5 === 0; }
```

**Code:**
```php
<?php
function isDivisibleByFive(int $number): bool {
    return $number % 5 === 0;
}
$number = $_POST['number'] ?? 25;
echo "$number divisible by 5? " . (isDivisibleByFive((int)$number) ? 'true' : 'false');
?>
```
**Output:** 25 → `true`; 24 → `false`

---

## Question 10 · Recursive String Length

**Question:** Write a function that returns the length of a string. Make your function recursive.

**Introduction:** A recursive function calls itself with a smaller input. Base case: an empty string has length 0. Recursive case: length of a string = 1 + length of the string after removing its first character using `substr($str, 1)`.

**Syntax & Format:**
```php
function recursiveLength($str) {
    if ($str === '') return 0;
    return 1 + recursiveLength(substr($str, 1));
}
```

**Code:**
```php
<?php
function recursiveLength(string $str): int {
    if ($str === '') {
        return 0;
    }
    return 1 + recursiveLength(substr($str, 1));
}
$text = $_POST['text'] ?? 'Scripting';
echo "Length of '$text' = " . recursiveLength($text);
?>
```
**Output (Scripting):** `9`

---

## Question 11 · Area of Triangle or Parallelogram

**Question:** Write a function that accepts base (decimal), height (decimal) and shape ("triangle", "parallelogram") as input and calculates the area of that shape.

**Introduction:** The function chooses the formula based on the shape. Triangle area = ½ × base × height and parallelogram area = base × height.

**Syntax & Format:**
```php
if ($shape === 'triangle') return 0.5 * $base * $height;
if ($shape === 'parallelogram') return $base * $height;
```

**Code:**
```php
<?php
function shapeArea(float $base, float $height, string $shape): ?float {
    if ($shape === 'triangle') {
        return 0.5 * $base * $height;
    }
    if ($shape === 'parallelogram') {
        return $base * $height;
    }
    return null;
}
$base = $_POST['base'] ?? 10;
$height = $_POST['height'] ?? 6;
$shape = $_POST['shape'] ?? 'triangle';
$area = shapeArea((float)$base, (float)$height, $shape);
echo "Area of $shape = $area";
?>
<form method="post">
  <select name="shape">
    <option value="triangle">Triangle</option>
    <option value="parallelogram">Parallelogram</option>
  </select>
  Base: <input type="number" step="any" name="base" value="10">
  Height: <input type="number" step="any" name="height" value="6">
  <button type="submit">Calculate Area</button>
</form>
```
**Output:** triangle(10, 6) → 30; parallelogram(10, 6) → 60

---

## Question 12 · Index of a String in an Array

**Question:** Create a function that takes an array and a string as arguments and returns the index of the string.

**Introduction:** The function uses `array_search()` with strict comparison to find the index of the given string in the array. If the string is not found, it returns `-1`.

**Syntax & Format:**
```php
$index = array_search($search, $items, true);
return $index === false ? -1 : $index;
```

**Code:**
```php
<?php
function indexOfString(array $items, string $search): int {
    $index = array_search($search, $items, true);
    return $index === false ? -1 : $index;
}
$items = ['apple', 'banana', 'mango', 'orange'];
$search = $_POST['search'] ?? 'mango';
echo "Index of '$search' = " . indexOfString($items, $search);
?>
```
**Output (mango):** `2`

---

## Question 13 · Value at a Given Index

**Question:** Given an index and an array, return the value of the array with the given index.

**Introduction:** The function checks whether the requested index exists in the array using `array_key_exists()` and returns the value at that index; otherwise it returns `null` (out of range).

**Syntax & Format:**
```php
return array_key_exists($index, $items) ? $items[$index] : null;
```

**Code:**
```php
<?php
function valueAtIndex(array $items, int $index) {
    return array_key_exists($index, $items) ? $items[$index] : null;
}
$items = [10, 20, 30, 40, 50];
$index = $_POST['index'] ?? 2;
$value = valueAtIndex($items, (int)$index);
echo "Array index $index = " . ($value ?? 'Out of range');
?>
```
**Output (index 2):** `30`

---

## Question 14 · Cars Needed to Seat People

**Question:** A typical car can hold four passengers and one driver, allowing five people to travel. Given n number of people, return how many cars are needed to seat everyone comfortably.

**Introduction:** Each car seats 5 people. The number of cars required is `ceil(n / 5)` so any remaining people get an extra car.

**Syntax & Format:**
```php
function carsNeeded($n) { return (int)ceil($n / 5); }
```

**Code:**
```php
<?php
function carsNeeded(int $people): int {
    return (int)ceil($people / 5);
}
$people = $_POST['people'] ?? 17;
echo "Cars needed for $people people = " . carsNeeded((int)$people);
?>
```
**Output (17 people):** `4 cars`

---

## Question 15 · Sum or Triple the Sum

**Question:** Compute the sum of two given integer values. If the two values are the same, return triple their sum.

**Introduction:** The function calculates the sum. If both numbers are equal, it multiplies the sum by 3; otherwise it returns the normal sum.

**Syntax & Format:**
```php
$sum = $a + $b;
return $a === $b ? $sum * 3 : $sum;
```

**Code:**
```php
<?php
function sumWithTriple(int $a, int $b): int {
    $sum = $a + $b;
    return $a === $b ? $sum * 3 : $sum;
}
$a = $_POST['a'] ?? 5;
$b = $_POST['b'] ?? 5;
echo "Result = " . sumWithTriple((int)$a, (int)$b);
?>
```
**Output:** (5, 5) → `30`; (4, 7) → `11`

---

## Question 16 · Absolute Difference from 51

**Question:** Get the absolute difference between n and 51. If n is greater than 51 return triple the absolute difference.

**Introduction:** `abs(n - 51)` gives the absolute difference. If n is greater than 51, the result is multiplied by 3.

**Syntax & Format:**
```php
$d = abs($n - 51);
return $n > 51 ? $d * 3 : $d;
```

**Code:**
```php
<?php
function differenceFrom51(int $n): int {
    $difference = abs($n - 51);
    return $n > 51 ? $difference * 3 : $difference;
}
$n = $_POST['n'] ?? 60;
echo "Result = " . differenceFrom51((int)$n);
?>
```
**Output (60):** `|60 - 51| = 9 → 9 × 3 = 27`

---

## Question 17 · Add "if" at the Front

**Question:** Create a new string where `'if'` is added to the front of a given string. If the string already begins with `'if'`, return the string unchanged. Sample: `"if else"` → `"if else"`, `"else"` → `"if else"`, `"if"` → `"if"`.

**Introduction:** The function checks the first two characters using `substr($str, 0, 2)`. If they are `'if'`, the string is returned unchanged; otherwise `'if '` is prefixed.

**Syntax & Format:**
```php
if (substr($str, 0, 2) === 'if') return $str;
return 'if ' . $str;
```

**Code:**
```php
<?php
function prefixIf(string $str): string {
    if (substr($str, 0, 2) === 'if') {
        return $str;
    }
    return 'if ' . $str;
}
foreach (['if else', 'else', 'if'] as $sample) {
    echo '"' . $sample . '" → "' . prefixIf($sample) . '"<br>';
}
?>
```
**Output:** `if else`, `if else`, `if`

---

## Question 18 · 4 Copies of First 2 Characters

**Question:** Create a new string which is 4 copies of the 2 front characters of a given string. If the given string length is less than 2 return the original string. Sample: `"C Sharp"` → `"C C C C "`, `"JS"` → `"JSJSJSJS"`, `"a"` → `"a"`.

**Introduction:** If the string has at least 2 characters, take its first 2 characters with `substr($str, 0, 2)` and repeat them 4 times using `str_repeat()`. If the length is less than 2, return the original string.

**Syntax & Format:**
```php
if (strlen($str) < 2) return $str;
return str_repeat(substr($str, 0, 2), 4);
```

**Code:**
```php
<?php
function repeatFirstTwo(string $str): string {
    if (strlen($str) < 2) {
        return $str;
    }
    return str_repeat(substr($str, 0, 2), 4);
}
foreach (['C Sharp', 'JS', 'a'] as $sample) {
    echo '"' . $sample . '" → "' . repeatFirstTwo($sample) . '"<br>';
}
?>
```
**Output:** `C C C C `, `JSJSJSJS`, `a`

---

## Question 19 · Add Last Character at Front and Back

**Question:** Create a new string with the last char added at the front and back of a given string of length 1 or more. Sample: `"Red"` → `dRedd`, `"Green"` → `nGreenn`, `"1"` → `111`.

**Introduction:** `substr($str, -1)` returns the last character. The function returns last character + original string + last character.

**Syntax & Format:**
```php
$last = substr($str, -1);
return $last . $str . $last;
```

**Code:**
```php
<?php
function addLastCharAround(string $str): string {
    $last = substr($str, -1);
    return $last . $str . $last;
}
foreach (['Red', 'Green', '1'] as $sample) {
    echo $sample . ' → ' . addLastCharAround($sample) . '<br>';
}
?>
```
**Output:** `dRedd`, `nGreenn`, `111`

---

## Question 20 · Add First 3 Characters at Front and Back

**Question:** Create a new string taking the first 3 characters of a given string and return the string with the 3 characters added at both the front and back. If length is less than 3, use whatever characters are there. Sample: `"Python"` → `PytPythonPyt`, `"JS"` → `JSJSJS`, `"Code"` → `CodCodeCod`.

**Introduction:** The first characters are taken using `substr($str, 0, 3)`, or the whole string when its length is less than 3. That part is added at both the front and back of the original string.

**Syntax & Format:**
```php
$front = strlen($str) < 3 ? $str : substr($str, 0, 3);
return $front . $str . $front;
```

**Code:**
```php
<?php
function addFirstThreeAround(string $str): string {
    $front = strlen($str) < 3 ? $str : substr($str, 0, 3);
    return $front . $str . $front;
}
foreach (['Python', 'JS', 'Code'] as $sample) {
    echo $sample . ' → ' . addFirstThreeAround($sample) . '<br>';
}
?>
```
**Output:** `PytPythonPyt`, `JSJSJS`, `CodCodeCod`

---

## Question 21 · Largest Among Three Integers

**Question:** Write a PHP program to check the largest number among three given integers.

**Introduction:** The function starts with the first number as largest and compares the second and third numbers using `if` statements, updating the largest value when a bigger number is found.

**Syntax & Format:**
```php
if ($b > $largest) $largest = $b;
if ($c > $largest) $largest = $c;
```

**Code:**
```php
<?php
function largestOfThree(int $a, int $b, int $c): int {
    $largest = $a;
    if ($b > $largest) $largest = $b;
    if ($c > $largest) $largest = $c;
    return $largest;
}
$a = $_POST['a'] ?? 12;
$b = $_POST['b'] ?? 45;
$c = $_POST['c'] ?? 7;
echo "Largest = " . largestOfThree((int)$a, (int)$b, (int)$c);
?>
```
**Output (12, 45, 7):** `45`

---

## Question 22 · Uppercase Last 3 Characters

**Question:** Convert the last 3 characters of a given string to upper case. If length is less than 3 then uppercase all characters. Sample: `Nepal` → `NePAL`, `Npl` → `NPL`, `Bca` → `BCA`, `Bachelor` → `BacheLOR`.

**Introduction:** If the string has at least 3 characters, the part before the last 3 characters is kept unchanged and the last 3 characters are converted to uppercase using `strtoupper()`. If shorter than 3, the whole string is uppercased.

**Syntax & Format:**
```php
if (strlen($str) < 3) return strtoupper($str);
return substr($str, 0, -3) . strtoupper(substr($str, -3));
```

**Code:**
```php
<?php
function uppercaseLastThree(string $str): string {
    if (strlen($str) < 3) {
        return strtoupper($str);
    }
    return substr($str, 0, strlen($str) - 3) . strtoupper(substr($str, -3));
}
foreach (['Nepal', 'Npl', 'Bca', 'Bachelor'] as $sample) {
    echo $sample . ' → ' . uppercaseLastThree($sample) . '<br>';
}
?>
```
**Output:** `NePAL`, `NPL`, `BCA`, `BacheLOR`

---

## Question 23 · Display Array in HTML Table

**Question:** Write PHP script to display the following array into an HTML table. `$info = ['name' => 'Ram Bahadur', 'address' => 'Lalitpur', 'email' => 'info@ram.com', 'phone' => 98454545, 'website' => 'www.ram.com'];`

**Introduction:** The associative array is traversed with a `foreach` loop. Each key becomes a row label (using `ucfirst()`) and its value is displayed in the corresponding table cell.

**Syntax & Format:**
```php
foreach ($info as $key => $value) {
    echo '<tr><td>' . ucfirst($key) . '</td><td>' . $value . '</td></tr>';
}
```

**Code:**
```php
<?php
$info = [
    'name' => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email' => 'info@ram.com',
    'phone' => 98454545,
    'website' => 'www.ram.com',
];
?>
<table border="1" cellpadding="8">
  <tr><th>Field</th><th>Value</th></tr>
  <?php foreach ($info as $key => $value): ?>
    <tr>
      <td><?= ucfirst($key) ?></td>
      <td><?= $value ?></td>
    </tr>
  <?php endforeach; ?>
</table>
```
**Output:** Name → Ram Bahadur, Address → Lalitpur, Email → info@ram.com, Phone → 98454545, Website → www.ram.com

---

## Question 24 · Student Mark Sheet Table

**Question:** Write PHP script to display student mark sheet into table, store data into PHP multidimensional array.

**Introduction:** Student records are stored in a multidimensional associative array containing name, roll number and a nested array of subject marks. A `foreach` loop calculates total marks and result (pass when every subject mark is at least 40) and displays each student as a table row.

**Syntax & Format:**
```php
$students = [
  ['name' => 'Ramesh', 'roll' => 25,
   'marks' => ['Web Tech II' => 56, 'DBMS' => 89, /* ... */]],
];
$total = array_sum($student['marks']);
```

**Code:**
```php
<?php
$students = [
    ['name' => 'Ramesh', 'roll' => 25, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 64, 'Account' => 98]],
    ['name' => 'Hari',   'roll' => 26, 'marks' => ['Web Tech II' => 48, 'DBMS' => 72, 'Economics' => 51, 'DSA' => 60, 'Account' => 88]],
    ['name' => 'Sita',   'roll' => 24, 'marks' => ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 24, 'Account' => 98]],
];
$subjects = ['Web Tech II', 'DBMS', 'Economics', 'DSA', 'Account'];

function marksheetResult(array $marks): string {
    foreach ($marks as $mark) {
        if ($mark < 40) return 'Fail';
    }
    return 'Pass';
}
?>
<table border="1" cellpadding="6">
  <tr>
    <th>S.N.</th><th>Name</th><th>Roll</th>
    <?php foreach ($subjects as $s): ?><th><?= $s ?></th><?php endforeach; ?>
    <th>Total</th><th>Result</th>
  </tr>
  <?php foreach ($students as $i => $student): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= $student['name'] ?></td>
      <td><?= $student['roll'] ?></td>
      <?php foreach ($subjects as $s): ?><td><?= $student['marks'][$s] ?></td><?php endforeach; ?>
      <td><?= array_sum($student['marks']) ?></td>
      <td><?= marksheetResult($student['marks']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
```
**Output:** Mark Ledger table with 8 sample students, subject marks, totals and Pass/Fail badges.

---

## Question 25 · Login Form Validation

**Question:** Write PHP script to create and validate login form with username and password.

**Introduction:** The form accepts username and password and submits them using POST. PHP validates that both fields are not empty and checks the credentials against stored user records. On success a welcome message is shown; otherwise an error is displayed.

**Syntax & Format:**
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    // check empty and match username/password
}
```

**Code:**
```php
<?php
$users = ['admin' => 'Admin@123', 'student' => 'Student@123'];
$errors = [];
$loggedIn = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') $errors[] = 'Username is required.';
    if ($password === '') $errors[] = 'Password is required.';

    if (!$errors) {
        if (isset($users[$username]) && $users[$username] === $password) {
            $loggedIn = $username;
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}
?>
<form method="post">
  Username: <input type="text" name="username" value="admin"><br>
  Password: <input type="password" name="password" value="Admin@123"><br>
  <button type="submit">Login</button>
</form>
<?php
if ($loggedIn) echo "Login successful! Welcome, $loggedIn.";
elseif ($errors) echo implode(' ', $errors);
?>
```
**Output:** Login successful with `admin / Admin@123`; validation error for invalid credentials.

---

## Question 26 · Session and Cookie Login

**Question:** Write PHP script to create a login form to implement session and cookie.

**Introduction:** `session_start()` starts a session. After successful login, the username and login time are stored in `$_SESSION` and `setcookie()` stores the username in the browser for 1 hour. A dashboard displays session data and cookie data; logout destroys the session and expires the cookie.

**Syntax & Format:**
```php
session_start();
$_SESSION['username'] = $username;
setcookie('remember_user', $username, time() + 3600, '/');
header('Location: q26.php'); exit;
```

**Code:**
```php
<?php
session_start();

if (isset($_GET['logout'])) {
    $_SESSION = [];
    setcookie('remember_user', '', time() - 3600, '/');
    session_destroy();
    header('Location: q26.php'); exit;
}

$users = ['student' => 'Student@123', 'admin' => 'Admin@123'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        setcookie('remember_user', $username, time() + 3600, '/');
        header('Location: q26.php'); exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<?php if (isset($_SESSION['username'])): ?>
  <h3>Session Data</h3>
  <p>Username: <?= $_SESSION['username'] ?></p>
  <p>Login time: <?= $_SESSION['login_time'] ?></p>
  <p>Session ID: <?= session_id() ?></p>
  <h3>Cookie Data</h3>
  <p>remember_user = <?= $_COOKIE['remember_user'] ?? 'not set' ?></p>
  <a href="q26.php?logout=1">Logout</a>
<?php else: ?>
  <?php if ($error) echo "<p>$error</p>"; ?>
  <form method="post">
    <input type="hidden" name="login" value="1">
    Username: <input type="text" name="username" value="student"><br>
    Password: <input type="password" name="password" value="Student@123"><br>
    <button type="submit">Login &amp; Start Session</button>
  </form>
<?php endif; ?>
```
**Output:** Logged-in dashboard showing `$_SESSION['username'] = student`, login time, session ID, and `$_COOKIE['remember_user'] = student`.

---

## Question 27 · Upload CV (PDF & DOCS)

**Question:** Write PHP script to upload CV with file type PDF & DOCS and file size less than 1 MB.

**Introduction:** The HTML form uses `method="post"` and `enctype="multipart/form-data"`. PHP checks the upload error, extension (pdf, doc, docx), MIME type using `finfo`, and file size (`< 1 MB`), then moves the file from temporary storage to the uploads folder using `move_uploaded_file()`.

**Syntax & Format:**
```php
$_FILES['cv']['name']; $_FILES['cv']['tmp_name']; $_FILES['cv']['size'];
in_array($extension, ['pdf', 'doc', 'docx'], true);
$file['size'] < 1 * 1024 * 1024;
move_uploaded_file($file['tmp_name'], $destination);
```

**Code:**
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['cv'] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        echo 'Please choose a CV file.';
    } else {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['pdf', 'doc', 'docx'];
        $maxSize = 1 * 1024 * 1024; // 1 MB
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!in_array($extension, $allowedExtensions, true)) {
            echo 'Invalid file type. Only PDF and DOC/DOCX files are allowed.';
        } elseif ($file['size'] >= $maxSize) {
            echo 'File size must be less than 1 MB.';
        } else {
            $uploadDir = __DIR__ . '/uploads/cv/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
            $safeName = 'cv_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $extension;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $safeName)) {
                echo "CV uploaded successfully: $safeName ({$file['size']} bytes, $mime)";
            }
        }
    }
}
?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="cv" accept=".pdf,.doc,.docx">
  <button type="submit">Upload CV</button>
</form>
```
**Output (sample_cv.pdf):** CV uploaded successfully; detected MIME `application/pdf`, size 0.39 KB, stored path `uploads/cv/...pdf`.

---

## Question 28 · Upload Profile Image (PNG & JPEG)

**Question:** Write PHP script to upload Profile Image with file type PNG & JPEG and file size less than 500 KB.

**Introduction:** Similar to file upload, PHP checks extension (png, jpg, jpeg), MIME type (image/png or image/jpeg) and size (`< 500 KB`), then moves the image to the profiles folder and displays a preview.

**Syntax & Format:**
```php
in_array($extension, ['png', 'jpg', 'jpeg'], true);
in_array($mime, ['image/png', 'image/jpeg'], true);
$file['size'] < 500 * 1024;
move_uploaded_file($file['tmp_name'], $destination);
```

**Code:**
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['profile'] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        echo 'Please choose a profile image.';
    } else {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $maxSize = 500 * 1024; // 500 KB

        if (!in_array($extension, ['png', 'jpg', 'jpeg'], true) ||
            !in_array($mime, ['image/png', 'image/jpeg'], true)) {
            echo 'Invalid file type. Only PNG and JPEG images are allowed.';
        } elseif ($file['size'] >= $maxSize) {
            echo 'Image size must be less than 500 KB.';
        } else {
            $uploadDir = __DIR__ . '/uploads/profiles/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
            $safeName = 'profile_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $extension;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $safeName)) {
                echo "Profile image uploaded successfully: $safeName";
                echo '<img src="uploads/profiles/' . $safeName . '" width="150">';
            }
        }
    }
}
?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="profile" accept=".png,.jpg,.jpeg">
  <button type="submit">Upload Profile Image</button>
</form>
```
**Output (profile.png):** Upload success with image preview; detected MIME `image/png`, size 2.68 KB.

---

## Question 29 · Validate and Register User

**Question:** Validate and register (store) a user with username minimum 8 characters, valid email, validated Date of Birth and valid phone length.

**Introduction:** PHP validates the form fields using `strlen()`, `filter_var()`, `DateTime::createFromFormat()` and regular expressions. When all rules pass, a prepared statement inserts the user into the MySQL table `registered_users` and the stored records are listed.

**Syntax & Format:**
```php
strlen($username) >= 8;
filter_var($email, FILTER_VALIDATE_EMAIL);
DateTime::createFromFormat('Y-m-d', $dob);
preg_match('/^\d{10}$/', $phone);
$stmt = $pdo->prepare('INSERT INTO registered_users ...');
```

**Code:**
```php
<?php
require_once __DIR__ . '/db.php';
$pdo = db();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (strlen($username) < 8) $errors[] = 'Username must be at least 8 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';

    $date = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$date || $date->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) {
        $errors[] = 'Invalid date of birth.';
    }
    if (!preg_match('/^\d{10}$/', $phone)) $errors[] = 'Phone must be exactly 10 digits.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO registered_users (username, email, dob, phone) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, $dob, $phone]);
        echo 'User registered successfully!';
    } else {
        echo implode(' ', $errors);
    }
}
?>
```
**Output:** Registered username `rupesh_karki`, email `rupesh@example.com`, DOB `2005-05-15`, phone `9812345678`; stored row shown in MySQL table.

---

## Question 30 · MySQL CRUD · Records

**Question:** Write a PHP script to validate, store, list, update and delete record from database using MySQL with fields: `id, name, rank, status, image, created_by, updated_by, created_at, updated_at`.

**Introduction:** A MySQL table `records` stores each record with audit columns. PHP handles Create (insert), Read/List (SELECT), Update (UPDATE where id matches), and Delete (DELETE by id). Prepared statements prevent SQL injection; optional image upload is validated.

**Syntax & Format:**
```php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=scripting_lab2', 'root', '');
$pdo->prepare('INSERT INTO records (...) VALUES (...)')->execute([...]);
$pdo->prepare('UPDATE records SET name = ?, ... WHERE id = ?')->execute([...]);
$pdo->prepare('DELETE FROM records WHERE id = ?')->execute([$id]);
```

**Code (core logic):**
```php
<?php
require_once __DIR__ . '/db.php';
$pdo = db();

// Delete record
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM records WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
}

// Edit: load record
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM records WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editing = $stmt->fetch();
}

// Save (insert / update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $name = trim($_POST['name'] ?? '');
    $rank = trim($_POST['rank'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if ($name === '' || $rank === '') {
        echo 'Name and rank are required.';
    } elseif ($id) {
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare('UPDATE records SET name = ?, `rank` = ?, status = ?, updated_by = ?, updated_at = ? WHERE id = ?');
        $stmt->execute([$name, $rank, $status, 'admin', $now, $id]);
        echo 'Record updated successfully.';
    } else {
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare('INSERT INTO records (name, `rank`, status, image, created_by, updated_by, created_at, updated_at)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $rank, $status, $imagePath ?? null, 'admin', 'admin', $now, $now]);
        echo 'Record added successfully.';
    }
}

$records = $pdo->query('SELECT * FROM records ORDER BY id DESC')->fetchAll();
?>
<table>
  <tr><th>ID</th><th>Name</th><th>Rank</th><th>Status</th><th>Created</th><th>Updated</th><th>Actions</th></tr>
  <?php foreach ($records as $r): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= $r['name'] ?></td>
      <td><?= $r['rank'] ?></td>
      <td><?= $r['status'] ?></td>
      <td><?= $r['created_by'] ?> / <?= $r['created_at'] ?></td>
      <td><?= $r['updated_by'] ?> / <?= $r['updated_at'] ?></td>
      <td>
        <a href="q30.php?edit=<?= $r['id'] ?>">Edit</a>
        <a href="q30.php?delete=<?= $r['id'] ?>">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
```
**Output:** List of records with Edit/Delete actions; added record “Bikash Rai / Major / Active” with uploaded image; success message “Record added successfully.”

---

## Question 31 · MySQL CRUD · Courses & Students

**Question:** Write PHP program to perform CRUD operation for tables `courses (id, title, duration, status, created_at, updated_at)` and `students (id, name, course_id FK, fee, rollno, phone, address, dob, status, created_at, updated_at)`.

**Introduction:** Two related tables are managed on one page. `courses` is the parent table; `students.course_id` is a foreign key referencing `courses.id`. PHP validates inputs, inserts/updates both tables, lists records with JOIN, and deletes records. A course with enrolled students cannot be deleted due to the foreign key constraint.

**Syntax & Format:**
```php
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100), course_id INT,
  fee DECIMAL(10,2), rollno VARCHAR(30), ...
  CONSTRAINT fk_students_course FOREIGN KEY (course_id)
      REFERENCES courses(id) ON DELETE RESTRICT
);
SELECT s.*, c.title AS course_title
FROM students s JOIN courses c ON c.id = s.course_id;
```

**Code (core logic):**
```php
<?php
require_once __DIR__ . '/db.php';
$pdo = db();
$errors = [];

// Add / update course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'save_course') {
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $title = trim($_POST['title'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $status = $_POST['status'] ?? 'Active';
    if ($title === '' || $duration === '') $errors[] = 'Title and duration are required.';

    if (!$errors) {
        $now = date('Y-m-d H:i:s');
        if ($id) {
            $pdo->prepare('UPDATE courses SET title=?, duration=?, status=?, updated_at=? WHERE id=?')
                ->execute([$title, $duration, $status, $now, $id]);
        } else {
            $pdo->prepare('INSERT INTO courses (title, duration, status, created_at, updated_at) VALUES (?,?,?,?,?)')
                ->execute([$title, $duration, $status, $now, $now]);
        }
    }
}

// Add / update student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'save_student') {
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $name = trim($_POST['name'] ?? '');
    $courseId = (int)($_POST['course_id'] ?? 0);
    $fee = $_POST['fee'] ?? '';
    $rollno = trim($_POST['rollno'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    // validation: name, course exists, fee numeric >= 0, unique rollno,
    // phone 10 digits, address, dob valid, status valid
    if (!$errors) {
        $now = date('Y-m-d H:i:s');
        if ($id) {
            $pdo->prepare('UPDATE students SET name=?, course_id=?, fee=?, rollno=?, phone=?, address=?, dob=?, status=?, updated_at=? WHERE id=?')
                ->execute([$name, $courseId, $fee, $rollno, $phone, $address, $dob, $status, $now, $id]);
        } else {
            $pdo->prepare('INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status, created_at, updated_at)
                           VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([$name, $courseId, $fee, $rollno, $phone, $address, $dob, $status, $now, $now]);
        }
    }
}

// Delete via GET
if (isset($_GET['delete_course'])) {
    try {
        $pdo->prepare('DELETE FROM courses WHERE id = ?')->execute([(int)$_GET['delete_course']]);
    } catch (PDOException $e) {
        $errors[] = 'Cannot delete course: students are enrolled in it (foreign key constraint).';
    }
}
if (isset($_GET['delete_student'])) {
    $pdo->prepare('DELETE FROM students WHERE id = ?')->execute([(int)$_GET['delete_student']]);
}

$courses = $pdo->query('SELECT * FROM courses ORDER BY id')->fetchAll();
$students = $pdo->query('SELECT s.*, c.title AS course_title FROM students s
                         JOIN courses c ON c.id = s.course_id ORDER BY s.id DESC')->fetchAll();
?>
```
**Output:** Courses table (BCA, BCS, BIT, BIM) and Students table (Rupesh Karki, Sita Sharma, Ram Thapa) with course titles, fees, rolls, phones, statuses, Edit/Delete actions, and success message “Course added successfully.”

---

## Question 32 · Generate Student Mark Sheet

**Question:** Write PHP script to take user marks using form and generate mark sheet when user input all data.

**Introduction:** The form accepts student name, roll number and marks for five subjects. PHP validates that marks are between 0 and 100, calculates total and percentage, and decides Pass/Fail (each subject must have at least 40 marks). The result is displayed as a Mark Ledger row.

**Syntax & Format:**
```php
$total += (float)$marks[$subject];
$percentage = $total / count($subjects);
$result = $allPassed ? 'Pass' : 'Fail';
```

**Code:**
```php
<?php
$subjects = ['Web Tech II', 'DBMS', 'Economics', 'DSA', 'Account'];
$name = $_POST['student_name'] ?? 'Ramesh';
$roll = $_POST['roll'] ?? '25';
$marks = $_POST['marks'] ?? ['Web Tech II' => 56, 'DBMS' => 89, 'Economics' => 57, 'DSA' => 64, 'Account' => 98];

$errors = [];
$total = 0;
foreach ($subjects as $subject) {
    $mark = $marks[$subject] ?? '';
    if (!is_numeric($mark) || $mark < 0 || $mark > 100) {
        $errors[] = "$subject marks must be between 0 and 100.";
    } else {
        $total += (float)$mark;
    }
}
if (trim($name) === '') $errors[] = 'Student name is required.';
if (!preg_match('/^\d+$/', trim((string)$roll))) $errors[] = 'Roll must be an integer.';

if (!$errors) {
    $percentage = $total / count($subjects);
    $pass = true;
    foreach ($subjects as $subject) {
        if ((float)$marks[$subject] < 40) $pass = false;
    }
    $result = $pass ? 'Pass' : 'Fail';
    echo "Name: $name | Roll: $roll | Total: $total | Percentage: " .
         number_format($percentage, 2) . "% | Result: $result";
} else {
    echo implode(' ', $errors);
}
?>
<form method="post">
  Name: <input type="text" name="student_name" value="Ramesh">
  Roll: <input type="number" name="roll" value="25">
  Web Tech II: <input type="number" name="marks[Web Tech II]" value="56">
  DBMS: <input type="number" name="marks[DBMS]" value="89">
  Economics: <input type="number" name="marks[Economics]" value="57">
  DSA: <input type="number" name="marks[DSA]" value="64">
  Account: <input type="number" name="marks[Account]" value="98">
  <button type="submit">Generate Mark Sheet</button>
</form>
```
**Output (default marks):** Mark Ledger row with Total 364, Percentage 72.80%, Result Pass.

---

## Question 33 · Send Email Notification

**Question:** Write a server-side script to send email notification for specified email address.

**Introduction:** The form accepts recipient email, subject and message. PHP validates the email using `filter_var()`, builds mail headers and calls `mail()`. If local SMTP is not configured (as in XAMPP), the script saves the email as an `.eml` file in the local outbox folder so delivery can be demonstrated.

**Syntax & Format:**
```php
filter_var($to, FILTER_VALIDATE_EMAIL);
$headers = "From: no-reply@scriptinglab.local\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$sent = @mail($to, $subject, $body, $headers);
```

**Code:**
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = trim($_POST['to'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['message'] ?? '');

    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        echo 'Please enter a valid recipient email address.';
    } elseif ($subject === '' || $body === '') {
        echo 'Subject and message are required.';
    } else {
        $from = 'no-reply@scriptinglab.local';
        $headers = "From: Scripting Language Lab <{$from}>\r\n" .
                   "Content-Type: text/plain; charset=UTF-8\r\n";
        $sent = @mail($to, $subject, $body, $headers);

        if ($sent) {
            echo "Email notification sent to $to using PHP mail().";
        } else {
            // Local SMTP fallback: save email to outbox
            $dir = __DIR__ . '/outbox/';
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $file = 'email_' . date('Ymd_His') . '.eml';
            file_put_contents($dir . $file,
                "To: {$to}\r\nSubject: {$subject}\r\n{$headers}\r\n{$body}\r\n");
            echo "Local SMTP is not configured; email saved to outbox/{$file}";
        }
    }
}
?>
<form method="post">
  To: <input type="email" name="to" value="rupesh@example.com">
  Subject: <input type="text" name="subject" value="Lab 2 Email Notification Test">
  Message: <textarea name="message">Hello, this is a test email.</textarea>
  <button type="submit">Send Email Notification</button>
</form>
```
**Output:** Success message with outbox `.eml` path, headers, and email preview.

---

## Question 34 · Simple Interest Calculator

**Question:** Write PHP script to calculate simple interest using form.

**Introduction:** The form accepts principal (P), rate (R) and time (T). PHP validates non-negative numeric values and calculates `SI = (P × R × T) / 100` and total amount `P + SI`.

**Syntax & Format:**
```php
$interest = ($principal * $rate * $time) / 100;
$total = $principal + $interest;
```

**Code:**
```php
<?php
$principal = $_POST['principal'] ?? 50000;
$rate = $_POST['rate'] ?? 10;
$time = $_POST['time'] ?? 3;
if (is_numeric($principal) && is_numeric($rate) && is_numeric($time) &&
    $principal >= 0 && $rate >= 0 && $time >= 0) {
    $interest = ($principal * $rate * $time) / 100;
    $total = $principal + $interest;
    echo 'Simple Interest = Rs. ' . number_format($interest, 2) . '<br>';
    echo 'Total Amount = Rs. ' . number_format($total, 2);
} else {
    echo 'Please enter non-negative numbers.';
}
?>
<form method="post">
  Principal: <input type="number" name="principal" value="50000">
  Rate (%): <input type="number" name="rate" value="10">
  Time (years): <input type="number" name="time" value="3">
  <button type="submit">Calculate Simple Interest</button>
</form>
```
**Output (50000, 10%, 3 years):** Simple Interest = Rs. 15,000.00; Total Amount = Rs. 65,000.00

---

## Question 35 · File Handling Operations

**Question:** Demonstrate file-handling operations using a text file with an HTML form: (a) Check File (`file_exists`), (b) Open File (`fopen`), (c) Write File (`fwrite`), (d) Read File (`fread`/`fgets`), (e) Close File (`fclose`), (f) Rename File (`rename`), (g) Check Permissions (`fileperms`), (h) Change Permissions (`chmod`).

**Introduction:** The form accepts filename, text to write, new filename and permissions. PHP performs each file operation and logs the result. Opening with mode `w` creates/truncates the file, `fwrite()` writes text, `fread()` reads it, `fileperms()` shows permissions, `chmod()` changes them, and `rename()` renames the file.

**Syntax & Format:**
```php
file_exists($path);                     // a
$handle = fopen($path, 'w');            // b
fwrite($handle, $text);                 // c
$data = fread($handle, filesize($path));// d
fclose($handle);                        // e
rename($path, $newPath);                // f
decoct(fileperms($path) & 0777);        // g
chmod($path, octdec($permissions));     // h
```

**Code (core):**
```php
<?php
$baseDir = __DIR__ . '/data/files/';
if (!is_dir($baseDir)) mkdir($baseDir, 0775, true);

$filename = basename($_POST['filename'] ?? 'lab_file.txt');
$newFilename = basename($_POST['newfilename'] ?? 'lab_file_renamed.txt');
$text = $_POST['text'] ?? "Hello, this is a sample text file.\nSecond line.";
$permissions = $_POST['permissions'] ?? '0444';
$path = $baseDir . $filename;
$newPath = $baseDir . $newFilename;

if (($_POST['action'] ?? '') === 'demo') {
    // a. Check file before writing
    echo file_exists($path) ? "File exists." : "File does not exist yet.";

    // b. Open file in write mode
    $handle = fopen($path, 'w');

    // c. Write text
    $bytes = fwrite($handle, $text);
    echo "Wrote $bytes bytes.";

    // e. Close file
    fclose($handle);

    // d. Read file with fread
    $reader = fopen($path, 'r');
    $data = fread($reader, filesize($path));
    fclose($reader);
    echo "File content: $data";

    // g. Check permissions
    echo 'Current permissions: ' . decoct(fileperms($path) & 0777);

    // h. Change permissions
    chmod($path, octdec($permissions));
    clearstatcache(true, $path);
    echo 'Updated permissions: ' . decoct(fileperms($path) & 0777);

    // f. Rename file
    rename($path, $newPath);
    echo "Renamed to " . $newFilename;
}
?>
<form method="post">
  Filename: <input type="text" name="filename" value="lab_file.txt">
  New Filename: <input type="text" name="newfilename" value="lab_file_renamed.txt">
  Text: <textarea name="text">Hello, this is a sample text file for PHP file handling operations.</textarea>
  Permissions: <input type="text" name="permissions" value="0444">
  <button type="submit" name="action" value="demo">Run All Operations (a–h)</button>
</form>
```
**Output:** Log of a–h operations: file does not exist → fopen write → 93 bytes written → fclose → file exists → fread content → permissions 0666 → chmod 0444 → renamed successfully (new file exists).

---

## Question 36 · Annual Income Tax Calculator (FY 2083/84)

**Question:** Calculate annual income tax according to Nepal Government income tax rates for Fiscal Year 2083/84. Form accepts annual taxable income and gender. Slabs: up to NPR 1,000,000 → 1%; next 500,000 → 10%; next 1,000,000 → 20%; next 1,500,000 → 27%; above 4,000,000 → 29%. Female taxpayer gets 10% discount on total tax. Display annual taxable income, tax under each applicable slab, total tax payable and net income after tax.

**Introduction:** The program calculates tax progressively: each slab rate applies only to the portion of income falling in that slab. The total tax is reduced by 10% for female taxpayers to get tax payable, and net income after tax is income minus tax payable.

**Syntax & Format:**
```php
$taxableInSlab = min($remaining, $slabWidth);
$tax = $taxableInSlab * $rate;
$remaining -= $taxableInSlab;
$discount = ($gender === 'Female') ? $totalTax * 0.10 : 0;
$payable = $totalTax - $discount;
$netIncome = $income - $payable;
```

**Code:**
```php
<?php
function calculateNepalTax(float $income, string $gender): array {
    $slabs = [
        ['label' => 'Up to NPR 1,000,000',       'width' => 1000000, 'rate' => 0.01],
        ['label' => 'NPR 1,000,001 - 1,500,000', 'width' => 500000,  'rate' => 0.10],
        ['label' => 'NPR 1,500,001 - 2,500,000', 'width' => 1000000, 'rate' => 0.20],
        ['label' => 'NPR 2,500,001 - 4,000,000', 'width' => 1500000, 'rate' => 0.27],
        ['label' => 'Above NPR 4,000,000',       'width' => INF,     'rate' => 0.29],
    ];
    $remaining = $income;
    $totalTax = 0.0;
    $rows = [];
    foreach ($slabs as $slab) {
        $taxable = $remaining > 0 ? min($remaining, $slab['width']) : 0;
        $tax = $taxable * $slab['rate'];
        $remaining -= $taxable;
        $totalTax += $tax;
        $rows[] = [$slab['label'], $slab['rate'], $taxable, $tax];
    }
    $discount = $gender === 'Female' ? $totalTax * 0.10 : 0;
    $payable = $totalTax - $discount;
    return ['rows' => $rows, 'gross' => $totalTax, 'discount' => $discount,
            'payable' => $payable, 'net' => $income - $payable];
}

$income = $_POST['income'] ?? 2000000;
$gender = $_POST['gender'] ?? 'Female';
if (is_numeric($income) && $income >= 0) {
    $tax = calculateNepalTax((float)$income, $gender);
    foreach ($tax['rows'] as [$label, $rate, $taxable, $amount]) {
        if ($taxable > 0) {
            echo "$label (" . ($rate * 100) . "%) : taxable $taxable → tax " .
                 number_format($amount, 2) . '<br>';
        }
    }
    echo 'Total tax before discount: ' . number_format($tax['gross'], 2) . '<br>';
    echo 'Female discount (10%): ' . number_format($tax['discount'], 2) . '<br>';
    echo 'Total tax payable: ' . number_format($tax['payable'], 2) . '<br>';
    echo 'Net income after tax: ' . number_format($tax['net'], 2);
}
?>
```
**Output (income 2,000,000, Female):** Slab taxes 10,000 + 50,000 + 100,000 = 160,000; discount 16,000; tax payable 144,000; net income 1,856,000.

---

## Question 37 · Server-side Form Validation

**Question:** Design an HTML form and develop a PHP program to process and validate submitted form data using server-side validation. Fields: Name, Address, Username, Email, Password, Website, Phone, Gender, Course. Rules: Name only alphabetic and spaces; Address required; Username only letters, numbers, underscore; Email valid format; Password 8+ chars with upper, lower, digit, special; Website valid URL; Phone digits only starting 96/97/98; Gender selected; Course selected from dropdown.

**Introduction:** The form submits to the same PHP page. PHP trims inputs and validates each field with regular expressions, `filter_var()` and custom conditions. Error messages are shown beside invalid fields; when all rules pass a success message is displayed.

**Syntax & Format:**
```php
preg_match('/^[A-Za-z ]+$/', $name);
preg_match('/^[A-Za-z0-9_]+$/', $username);
filter_var($email, FILTER_VALIDATE_EMAIL);
filter_var($website, FILTER_VALIDATE_URL);
preg_match('/^(96|97|98)\d+$/', $phone);
```

**Code (validation core):**
```php
<?php
$errors = [];
$courses = ['BCA', 'BCS', 'BIT', 'BSc CSIT', 'BIM'];
$genders = ['Male', 'Female', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $website = trim($_POST['website'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'] ?? '';

    if ($name === '' || !preg_match('/^[A-Za-z ]+$/', $name)) {
        $errors['name'] = 'Name must contain only alphabetic characters and spaces.';
    }
    if ($address === '') {
        $errors['address'] = 'Address is required.';
    }
    if ($username === '' || !preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $errors['username'] = 'Username must contain only letters, numbers and underscore.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors['password'] = 'Password must be 8+ chars with upper, lower, digit and special character.';
    }
    if ($website === '' || !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors['website'] = 'Please enter a valid website URL.';
    }
    if ($phone === '' || !preg_match('/^\d+$/', $phone)) {
        $errors['phone'] = 'Phone must contain digits only.';
    } elseif (!preg_match('/^(96|97|98)/', $phone)) {
        $errors['phone'] = 'Phone must start with 96, 97 or 98.';
    }
    if (!in_array($gender, $genders, true)) {
        $errors['gender'] = 'Please select a gender.';
    }
    if (!in_array($course, $courses, true)) {
        $errors['course'] = 'Please select a valid course.';
    }

    if (!$errors) {
        echo 'Server-side validation passed! All fields are valid.';
    } else {
        echo 'Validation failed: ' . count($errors) . ' field(s) have errors.';
    }
}
?>
```
**Output:** Valid sample (Rupesh Karki, Kathmandu, rupesh_123, rupesh@example.com, Pass@1234, https://example.com, 9812345678, Male, BCA) → “Server-side validation passed!” Invalid sample → 9 highlighted fields with error messages.

---

## Printing Outputs

Open `docs/Lab2_Outputs.pdf` (landscape A4) and print the pages for the lab file. Every page is an actual full browser-window screenshot showing the page output along with the address bar URL (`http://localhost:8000/lab2/qXX.php`). Individual full-screen screenshots are in `docs/lab2_outputs/`.
