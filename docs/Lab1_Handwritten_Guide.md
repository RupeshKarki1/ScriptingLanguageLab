# Lab 1 · Handwritten Report Guide

**Lab:** Scripting Language · BCA 4th Semester  
**Lab Set:** 1 — JavaScript Practice Questions (39 questions)  
**Live site:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/  
**Print-ready outputs:** `docs/Lab1_Outputs.pdf` (each page shows the full URL of its output)

This guide gives you, for every question:

1. **Question** — for the handwritten “Lab Question” page.
2. **Introduction** — short paragraph to write under “Introduction”.
3. **Syntax & Format** — syntax, methods and format to write under “Syntax and Format”.
4. **Code** — core code to write under “Code”. The complete styled HTML for every page is in `lab1/q01.html` … `lab1/q39.html`.
5. **Output** — expected result and the full URL shown in the printed output.

---

## Question 1 · Reverse a Number

**Question:** Write a JavaScript function that reverse a number.

**Introduction:** Reversing a number means writing its digits in the opposite order. The function converts the number into a string, reverses the string using `split()`, `reverse()` and `join()`, and converts it back into an integer while preserving the sign.

**Syntax & Format:**
```js
number.toString().split('').reverse().join('')
```

**Code:**
```js
function reverseNumber(num) {
  const sign = num < 0 ? -1 : 1;
  const reversed = Math.abs(num).toString().split('').reverse().join('');
  return sign * parseInt(reversed, 10);
}
```
**Example:** `reverseNumber(12345) → 54321`, `reverseNumber(-1200) → -21`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q01.html

---

## Question 2 · Alphabetical Order of a String

**Question:** Write a JavaScript function that returns a passed string with letters in alphabetical order. Example: `'webmaster'` → `'abeemrstw'`.

**Introduction:** The function converts the string into an array of characters, sorts the characters alphabetically using the default `sort()` method and joins them back into a string.

**Syntax & Format:**
```js
string.split('').sort().join('')
```

**Code:**
```js
function alphabeticalOrder(str) {
  return str.split('').sort().join('');
}
```
**Output:** `alphabeticalOrder('webmaster') → 'abeemrstw'`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q02.html

---

## Question 3 · Count Vowels in a String

**Question:** Write a JavaScript function that accepts a string as a parameter and counts the number of vowels within the string.

**Introduction:** The function matches every character of the string against the vowel set `a, e, i, o, u` using a case-insensitive regular expression. If matches are found, their length is returned; otherwise the count is zero.

**Syntax & Format:**
```js
string.match(/[aeiou]/gi)   // returns array of matches or null
```

**Code:**
```js
function countVowels(str) {
  const matches = str.match(/[aeiou]/gi);
  return matches ? matches.length : 0;
}
```
**Output:** `countVowels('JavaScript Programming') → 6`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q03.html

---

## Question 4 · Uppercase First Letter of Each Word

**Question:** Write a JavaScript function that accepts a string as a parameter and converts the first letter of each word of the string in upper case.

**Introduction:** The sentence is split into words using the space character. For each word, the first character is converted to uppercase and joined with the remaining characters, then all words are joined back with spaces.

**Syntax & Format:**
```js
word.charAt(0).toUpperCase() + word.slice(1)
```

**Code:**
```js
function upperFirstLetter(str) {
  return str.split(' ').map(function (word) {
    return word ? word.charAt(0).toUpperCase() + word.slice(1) : word;
  }).join(' ');
}
```
**Output:** `upperFirstLetter('hello world from javascript') → 'Hello World From Javascript'`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q04.html

---

## Question 5 · Current Date in Different Formats

**Question:** Write a JavaScript program to get the current date. Expected Output: mm-dd-yyyy, mm/dd/yyyy or dd-mm-yyyy, dd/mm/yyyy, yyyy month date day.

**Introduction:** A `Date` object gives the current day, month, year and weekday. The program pads day and month to two digits and uses arrays of month names and weekday names to display the current date in the required formats.

**Syntax & Format:**
```js
const d = new Date();
d.getDate(); d.getMonth(); d.getFullYear(); d.getDay();
```

**Code:**
```js
const months = ['January','February','March','April','May','June',
  'July','August','September','October','November','December'];
const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

function pad2(n) { return String(n).padStart(2, '0'); }

function showCurrentDate() {
  const today = new Date();
  const dd = pad2(today.getDate());
  const mm = pad2(today.getMonth() + 1);
  const yyyy = today.getFullYear();

  console.log(mm + '-' + dd + '-' + yyyy);                    // mm-dd-yyyy
  console.log(mm + '/' + dd + '/' + yyyy);                    // mm/dd/yyyy
  console.log(dd + '-' + mm + '-' + yyyy);                    // dd-mm-yyyy
  console.log(dd + '/' + mm + '/' + yyyy);                    // dd/mm/yyyy
  console.log(yyyy + ' ' + months[today.getMonth()] + ' ' +
    dd + ' ' + days[today.getDay()]);                         // yyyy month date day
}
showCurrentDate();
```
**Output (on 24 Dec 2026):**
```
12-24-2026
12/24/2026
24-12-2026
24/12/2026
2026 December 24 Thursday
```

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q05.html

---

## Question 6 · Days Left Until Next Christmas

**Question:** Write a JavaScript program to calculate number of days left until next Christmas.

**Introduction:** The program creates a date for 25 December of the current year. If 25 December has already passed, it uses next year’s date. The difference in milliseconds is divided by the number of milliseconds in one day and rounded up.

**Syntax & Format:**
```js
const oneDay = 1000 * 60 * 60 * 24;
Math.ceil((christmas - today) / oneDay)
```

**Code:**
```js
function daysUntilChristmas() {
  const today = new Date();
  const year = today.getFullYear();
  let christmas = new Date(year, 11, 25);       // month 11 = December

  if (today.getMonth() === 11 && today.getDate() > 25) {
    christmas = new Date(year + 1, 11, 25);
  }

  const oneDay = 1000 * 60 * 60 * 24;
  const start = new Date(today.getFullYear(), today.getMonth(), today.getDate());
  return Math.ceil((christmas - start) / oneDay);
}
console.log('Days left: ' + daysUntilChristmas());
```
**Output (on 24 Dec 2026):** `Days left: 1`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q06.html

---

## Question 7 · Addition, Subtraction, Multiplication & Division

**Question:** Write a JavaScript program to calculate addition, subtraction, multiplication and division of two numbers (input from user).

**Introduction:** Two numbers are accepted from the user through input fields. The program converts them to numbers with `parseFloat()` and performs the four basic arithmetic operations, also handling division by zero.

**Syntax & Format:**
```js
const a = parseFloat(input1.value);
const b = parseFloat(input2.value);
a + b; a - b; a * b; a / b;
```

**Code:**
```js
function calculate() {
  const a = parseFloat(document.getElementById('a').value);
  const b = parseFloat(document.getElementById('b').value);

  console.log('Addition       : ' + (a + b));
  console.log('Subtraction    : ' + (a - b));
  console.log('Multiplication : ' + (a * b));
  console.log('Division       : ' + (b === 0 ? 'Cannot divide by zero' : a / b));
}
```
**HTML inputs:** `<input type="number" id="a" value="12">` and `<input type="number" id="b" value="4">`

**Output for 12 and 4:** Addition = 16, Subtraction = 8, Multiplication = 48, Division = 3

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q07.html

---

## Question 8 · Larger and Smaller of Two Integers

**Question:** Write a JavaScript program that accept two integers and display the larger and smaller.

**Introduction:** Two integers are taken from the user and compared using `Math.max()` and `Math.min()`. The program displays both the larger and the smaller number.

**Syntax & Format:**
```js
Math.max(a, b);   Math.min(a, b);
```

**Code:**
```js
function compare() {
  const a = parseInt(document.getElementById('a').value, 10);
  const b = parseInt(document.getElementById('b').value, 10);
  const larger = Math.max(a, b);
  const smaller = Math.min(a, b);
  console.log('Larger: ' + larger + ', Smaller: ' + smaller);
}
```
**Output for 12 and 7:** Larger = 12, Smaller = 7

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q08.html

---

## Question 9 · Largest and Smallest of Three Integers

**Question:** Write a JavaScript program that accept three integers and display the larger and smaller.

**Introduction:** Three integers are accepted from the user. The program starts with the first number as both largest and smallest, then compares the second and third numbers using `if` statements to find the final largest and smallest values.

**Syntax & Format:**
```js
let largest = a, smallest = a;
if (b > largest) largest = b;
if (b < smallest) smallest = b;
```

**Code:**
```js
function compareThree() {
  const a = parseInt(document.getElementById('a').value, 10);
  const b = parseInt(document.getElementById('b').value, 10);
  const c = parseInt(document.getElementById('c').value, 10);

  let largest = a, smallest = a;
  if (b > largest) largest = b;
  if (c > largest) largest = c;
  if (b < smallest) smallest = b;
  if (c < smallest) smallest = c;

  console.log('Largest: ' + largest + ', Smallest: ' + smallest);
}
```
**Output for 12, 45, 7:** Largest = 45, Smallest = 7

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q09.html

---

## Question 10 · Largest Number in an Array of n Integers

**Question:** Write a JavaScript program that accept n number of integers into array and display the larger.

**Introduction:** The user enters `n` and then `n` integer values into an array. The program traverses the array and compares each element with the current largest value, displaying the largest number at the end.

**Syntax & Format:**
```js
let largest = numbers[0];
for (let i = 1; i < numbers.length; i++) {
  if (numbers[i] > largest) largest = numbers[i];
}
```

**Code:**
```js
function findLargest(numbers) {
  let largest = numbers[0];
  for (let i = 1; i < numbers.length; i++) {
    if (numbers[i] > largest) largest = numbers[i];
  }
  return largest;
}
// Example: n = 6, array = [14, 27, 5, 89, 33, 61]
console.log(findLargest([14, 27, 5, 89, 33, 61]));   // 89
```
**Output:** Array `[14, 27, 5, 89, 33, 61]` → Largest = 89

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q10.html

---

## Question 11 · Smallest Number in an Array of n Integers

**Question:** Write a JavaScript program that accept n number of integers into array and display the smaller.

**Introduction:** The user enters `n` and `n` integer values into an array. The program traverses the array and compares each element with the current smallest value, displaying the smallest number at the end.

**Syntax & Format:**
```js
let smallest = numbers[0];
for (let i = 1; i < numbers.length; i++) {
  if (numbers[i] < smallest) smallest = numbers[i];
}
```

**Code:**
```js
function findSmallest(numbers) {
  let smallest = numbers[0];
  for (let i = 1; i < numbers.length; i++) {
    if (numbers[i] < smallest) smallest = numbers[i];
  }
  return smallest;
}
console.log(findSmallest([14, 27, 5, 89, 33, 61]));   // 5
```
**Output:** Array `[14, 27, 5, 89, 33, 61]` → Smallest = 5

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q11.html

---

## Question 12 · Check Whether Input Is an Array

**Question:** Write a JavaScript function to check whether an `input` is an array or not.

**Introduction:** The built-in `Array.isArray()` method checks whether the given value is an array. It returns `true` for arrays and `false` for strings, numbers, objects, `null` and other values.

**Syntax & Format:**
```js
Array.isArray(input)   // returns true or false
```

**Code:**
```js
function checkArray(input) {
  return Array.isArray(input);
}
console.log(checkArray([1, 2, 3]));   // true
console.log(checkArray('hello'));     // false
console.log(checkArray(42));          // false
```
**Output examples:** `[1,2,3]` → true; `[]` → true; `"hello"` → false; `42` → false; `{name: "dog"}` → false; `null` → false

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q12.html

---

## Question 13 · Join All Array Elements into a String

**Question:** Write a simple JavaScript program to join all elements of the following array into a string. Sample array: `myColor = ["Red", "Green", "White", "Black"]`.

**Introduction:** The `join()` method joins all elements of an array into a string using the separator passed as its argument. Different separators such as comma, plus and dash can be used.

**Syntax & Format:**
```js
array.join(separator)
```

**Code:**
```js
const myColor = ['Red', 'Green', 'White', 'Black'];
console.log(myColor.join(','));    // Red,Green,White,Black
console.log(myColor.join('+'));    // Red+Green+White+Black
console.log(myColor.join('-'));    // Red-Green-White-Black
```
**Output:** `Red,Green,White,Black` and `Red+Green+White+Black`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q13.html

---

## Question 14 · Sort Items of an Array

**Question:** Write a JavaScript program to sort the items of an array. Sample array: `var arr1 = [ 3, 8, 7, 6, 5, -4, 3, 2, 1 ];` Sample Output: `-4,-3,1,2,3,5,6,7,8`.

**Introduction:** The `sort()` method sorts array elements. For numbers, a compare function `(a, b) => a - b` must be passed; otherwise JavaScript sorts them as strings. The sorted array is then joined with commas.

**Syntax & Format:**
```js
array.sort(function (a, b) { return a - b; })
```

**Code:**
```js
function sortArray(arr) {
  return arr.slice().sort(function (a, b) { return a - b; });
}
const arr1 = [3, 8, 7, 6, 5, -4, 3, 2, 1];
console.log(sortArray(arr1).join(','));
```
**Output:** `-4,1,2,3,3,5,6,7,8`

**Note:** The printed question has `3` twice in the sample array but shows `-3` in the sample output. If the second `3` is taken as `-3`, the output becomes `-4,-3,1,2,3,5,6,7,8`, matching the printed sample output.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q14.html

---

## Question 15 · Display Colors with Ordinal Numbers

**Question:** Write a JavaScript program to display the colors in a given way. `color = ["Blue ", "Green", "Red", "Orange", "Violet", "Indigo", "Yellow "]`, `o = ["th","st","nd","rd"]`. Output: `"1st choice is Blue ."`, `"2nd choice is Green."`, `"3rd choice is Red."` …

**Introduction:** The program loops over the color array and finds the ordinal suffix (st, nd, rd, th) for each position using the `o` array. It then prints the position with its suffix followed by the color name.

**Syntax & Format:**
```js
function ordinalSuffix(n) {
  const v = n % 100;
  return n + (o[(v - 20) % 10] || o[v] || o[0]);
}
```

**Code:**
```js
const color = ['Blue ', 'Green', 'Red', 'Orange', 'Violet', 'Indigo', 'Yellow '];
const o = ['th', 'st', 'nd', 'rd'];

function ordinalSuffix(n) {
  const v = n % 100;
  return n + (o[(v - 20) % 10] || o[v] || o[0]);
}

for (let i = 0; i < color.length; i++) {
  console.log(ordinalSuffix(i + 1) + ' choice is ' + color[i] + '.');
}
```
**Output:**
```
1st choice is Blue .
2nd choice is Green.
3rd choice is Red.
4th choice is Orange.
5th choice is Violet.
6th choice is Indigo.
7th choice is Yellow .
```

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q15.html

---

## Question 16 · Odd or Even from 0 to 15

**Question:** Write a JavaScript for loop that will iterate from 0 to 15. For each iteration, it will check if the current number is odd or even, and display a message to the screen.

**Introduction:** A `for` loop runs from 0 to 15. The modulus operator `%` checks whether each number is divisible by 2: remainder 0 means even, otherwise odd.

**Syntax & Format:**
```js
for (let i = 0; i <= 15; i++) {
  if (i % 2 === 0) { /* even */ } else { /* odd */ }
}
```

**Code:**
```js
for (let i = 0; i <= 15; i++) {
  if (i % 2 === 0) console.log(i + ' is even');
  else console.log(i + ' is odd');
}
```
**Output:**
```
0 is even
1 is odd
2 is even
3 is odd
...
14 is even
15 is odd
```

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q16.html

---

## Question 17 · Largest of Five Numbers (prompt & alert)

**Question:** Write a JavaScript conditional statement to find the largest of five numbers. Display an alert box to show the result taking input using prompt.

**Introduction:** Five numbers are taken from the user with `prompt()`. Conditional `if` statements compare each number with the current largest value, and the final largest number is shown using `alert()`.

**Syntax & Format:**
```js
prompt('message');   alert('message');
if (b > largest) largest = b;
```

**Code:**
```js
function findLargest(a, b, c, d, e) {
  let largest = a;
  if (b > largest) largest = b;
  if (c > largest) largest = c;
  if (d > largest) largest = d;
  if (e > largest) largest = e;
  return largest;
}

function askFiveNumbers() {
  const numbers = [];
  for (let i = 0; i < 5; i++) {
    numbers.push(parseFloat(prompt('Enter number ' + (i + 1) + ' of 5:')));
  }
  const largest = findLargest(numbers[0], numbers[1], numbers[2], numbers[3], numbers[4]);
  alert('The largest number is ' + largest);
}
```
**Example:** Input `12, 45, 7, 89, 34` → alert `The largest number is 89`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q17.html

---

## Question 18 · Difference Between Two Dates in Days

**Question:** Write a JavaScript function to get difference between two dates in days.

**Introduction:** Two dates are converted into `Date` objects. The difference between them in milliseconds is divided by the number of milliseconds in one day and rounded to get the number of days.

**Syntax & Format:**
```js
const oneDay = 1000 * 60 * 60 * 24;
Math.round(Math.abs(date2 - date1) / oneDay)
```

**Code:**
```js
function differenceInDays(dateStr1, dateStr2) {
  const oneDay = 1000 * 60 * 60 * 24;
  const d1 = new Date(dateStr1);
  const d2 = new Date(dateStr2);
  return Math.round(Math.abs(d2 - d1) / oneDay);
}
console.log(differenceInDays('2024-01-01', '2024-03-01'));   // 60
```
**Output:** Difference = 60 days

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q18.html

---

## Question 19 · Calculate Age Using a Form

**Question:** Write a JavaScript program to calculate age taking input using form.

**Introduction:** The user enters a date of birth in a form. The program compares it with the current date (or a chosen date) and calculates exact age in years, months and days by borrowing days from the previous month and months from the year when needed.

**Syntax & Format:**
```js
years = today.getFullYear() - dob.getFullYear();
months = today.getMonth() - dob.getMonth();
days = today.getDate() - dob.getDate();
```

**Code:**
```js
function calculateAge(dobStr, asOfStr) {
  const dob = new Date(dobStr + 'T00:00:00');
  const today = new Date(asOfStr + 'T00:00:00');
  if (dob > today) return { future: true };

  let years = today.getFullYear() - dob.getFullYear();
  let months = today.getMonth() - dob.getMonth();
  let days = today.getDate() - dob.getDate();

  if (days < 0) {
    months--;
    const prevMonthDays = new Date(today.getFullYear(), today.getMonth(), 0).getDate();
    days += prevMonthDays;
  }
  if (months < 0) {
    years--;
    months += 12;
  }
  return { years, months, days };
}
// DOB 2000-05-15, as on 2026-12-24 → 26 years, 7 months, 9 days
```
**Output:** Age = 26 years, 7 months, 9 days (for DOB 15 May 2000 on 24 Dec 2026)

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q19.html

---

## Question 20 · Time Difference in Days Between Two Dates

**Question:** Write a JavaScript function to get time differences in days between two dates.

**Introduction:** Two date-time values are taken from the user. The absolute difference in milliseconds is divided by the milliseconds in one day to get the difference in days, and the remaining whole days, hours and minutes are also calculated.

**Syntax & Format:**
```js
const diffMs = Math.abs(end - start);
const days = diffMs / (1000 * 60 * 60 * 24);
```

**Code:**
```js
function timeDifferenceInDays(startStr, endStr) {
  const start = new Date(startStr);
  const end = new Date(endStr);
  const diffMs = Math.abs(end - start);
  const days = diffMs / (1000 * 60 * 60 * 24);
  const fullDays = Math.floor(days);
  const hours = Math.floor((diffMs / (1000 * 60 * 60)) % 24);
  const minutes = Math.floor((diffMs / (1000 * 60)) % 60);
  return { days, fullDays, hours, minutes };
}
console.log(timeDifferenceInDays('2026-01-01T10:00', '2026-01-11T15:00'));
// days = 10.21, whole days = 10 days 5 hours
```
**Output:** Difference = 10.21 days (10 days 5 hours)

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q20.html

---

## Question 21 · Get the Weekend Date

**Question:** Write a JavaScript function to get the weekend date.

**Introduction:** The program finds the Saturday and Sunday of the selected date’s weekend. It also checks whether the selected date itself falls on a weekend (day 0 = Sunday or day 6 = Saturday).

**Syntax & Format:**
```js
const day = date.getDay();                    // 0 Sunday … 6 Saturday
const daysUntilSaturday = (6 - day + 7) % 7;
```

**Code:**
```js
function isWeekend(date) {
  const day = date.getDay();
  return day === 0 || day === 6;
}

function getWeekendDate(baseDate) {
  const d = new Date(baseDate.getFullYear(), baseDate.getMonth(), baseDate.getDate());
  const day = d.getDay();
  const saturday = new Date(d);

  if (day === 0) {
    saturday.setDate(d.getDate() - 1);        // Sunday's weekend starts on Saturday
  } else {
    saturday.setDate(d.getDate() + (6 - day + 7) % 7);
  }
  const sunday = new Date(saturday);
  sunday.setDate(saturday.getDate() + 1);
  return { saturday, sunday };
}
```
**Output (on Thursday, 24 Dec 2026):** Weekend dates = Saturday, 26 Dec 2026 and Sunday, 27 Dec 2026; selected date is not a weekend.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q21.html

---

## Question 22 · Check Whether a String Is Blank

**Question:** Write a JavaScript function to check whether a string is blank or not.

**Introduction:** A string is blank if it is empty or contains only whitespace characters. The function trims the string and checks whether its length is zero. It returns `true` for blank strings and `false` otherwise.

**Syntax & Format:**
```js
str.trim().length === 0
```

**Code:**
```js
function isBlank(str) {
  return !str || str.trim().length === 0;
}
console.log(isBlank(''));       // true
console.log(isBlank('   '));    // true
console.log(isBlank('Hello'));  // false
```
**Output:** `""` → Blank; `"   "` → Blank; `"Hello"` → Not blank

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q22.html

---

## Question 23 · Remove Specified Characters from a String

**Question:** Write a JavaScript function to remove specified number of characters from a string.

**Introduction:** The program removes a specified number of characters from a string using `slice()`. It supports removing characters from the start, from the end, or from a particular index by keeping the parts before and after the removed section.

**Syntax & Format:**
```js
str.slice(count);                                   // remove from start
str.slice(0, str.length - count);                   // remove from end
str.slice(0, start) + str.slice(start + count);     // remove from index
```

**Code:**
```js
function removeCharacters(str, count, position, startIndex) {
  if (count <= 0) return str;
  if (position === 'end') {
    return str.slice(0, Math.max(0, str.length - count));
  }
  if (position === 'index') {
    const start = Math.max(0, startIndex || 0);
    return str.slice(0, start) + str.slice(start + count);
  }
  return str.slice(count);       // default: remove from start
}
console.log(removeCharacters('JavaScript Programming', 4, 'start'));  // Script Programming
```
**Output:** `'JavaScript Programming'` → remove first 4 characters → `'Script Programming'`

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q23.html

---

## Question 24 · Dog Object

**Question:** (a) Create an empty object called dog. (b) Print the dog object on the console. (c) Add name, legs, color, age and bark properties; bark is a method which returns `woof woof`. (d) Get name, legs, color, age and bark value from the dog object. (e) Set new properties: breed, getDogInfo.

**Introduction:** An empty object is created using object literal syntax. Properties are added using dot notation, a method `bark()` returns `"woof woof"`, values are read from the object, and new properties `breed` and `getDogInfo()` are added to describe the dog.

**Syntax & Format:**
```js
const dog = {};
dog.name = 'Buddy';
dog.bark = function () { return 'woof woof'; };
dog.getDogInfo = function () { return this.name + ' ...'; };
```

**Code:**
```js
const dog = {};                            // a
console.log(dog);                          // b: {}

dog.name = 'Buddy';                        // c
dog.legs = 4;
dog.color = 'Brown';
dog.age = 3;
dog.bark = function () { return 'woof woof'; };

console.log(dog.name);                     // d
console.log(dog.legs);
console.log(dog.color);
console.log(dog.age);
console.log(dog.bark());                   // woof woof

dog.breed = 'Labrador';                    // e
dog.getDogInfo = function () {
  return this.name + ' is a ' + this.age + '-year-old ' + this.color +
    ' ' + this.breed + ' with ' + this.legs + ' legs.';
};
console.log(dog.getDogInfo());
```
**Output:**
```
{}
Buddy, 4, Brown, 3, woof woof
Buddy is a 3-year-old Brown Labrador with 4 legs.
```

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q24.html

---

## Question 25 · personAccount Object

**Question:** Create an object literal called `personAccount`. It has `firstName`, `lastName`, `incomes`, `expenses` properties and `totalIncome`, `totalExpense`, `accountInfo`, `addIncome`, `addExpense` and `accountBalance` methods. Incomes is a set of incomes and its description and expenses is a set of incomes and its description.

**Introduction:** `personAccount` is an object literal that stores income and expense records as arrays of objects containing description and amount. Methods calculate total income, total expense and balance, add new records, and return account information as a sentence.

**Syntax & Format:**
```js
this.incomes.reduce((sum, item) => sum + item.amount, 0)
this.expenses.push({ description, amount })
```

**Code:**
```js
const personAccount = {
  firstName: 'Rupesh',
  lastName: 'Karki',
  incomes: [
    { description: 'Salary', amount: 45000 },
    { description: 'Freelance Project', amount: 12000 }
  ],
  expenses: [
    { description: 'Rent', amount: 10000 },
    { description: 'Food', amount: 6000 },
    { description: 'Internet', amount: 1500 }
  ],
  totalIncome() {
    return this.incomes.reduce((sum, item) => sum + item.amount, 0);
  },
  totalExpense() {
    return this.expenses.reduce((sum, item) => sum + item.amount, 0);
  },
  accountBalance() {
    return this.totalIncome() - this.totalExpense();
  },
  accountInfo() {
    return this.firstName + ' ' + this.lastName + ' has total income Rs. ' +
      this.totalIncome() + ', total expense Rs. ' + this.totalExpense() +
      ' and balance Rs. ' + this.accountBalance() + '.';
  },
  addIncome(description, amount) {
    this.incomes.push({ description, amount });
  },
  addExpense(description, amount) {
    this.expenses.push({ description, amount });
  }
};

console.log(personAccount.accountInfo());
console.log('Balance: Rs. ' + personAccount.accountBalance());
```
**Output:**
```
Rupesh Karki has total income Rs. 57000, total expense Rs. 17500 and balance Rs. 39500.
Balance: Rs. 39500
```

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q25.html

---

## Question 26 · Ten Most Frequent Words

**Question:** Write a function called `tenMostFrequentWords` which get the ten most frequent word from a string taking user input from user?

**Introduction:** The input text is converted to lowercase and split into words using a regular expression. A frequency object counts occurrences of each word, the entries are sorted by count in descending order, and the top ten words are displayed in a table.

**Syntax & Format:**
```js
const words = text.toLowerCase().match(/[a-z0-9']+/g) || [];
Object.entries(freq).sort((a, b) => b[1] - a[1]).slice(0, 10)
```

**Code:**
```js
function tenMostFrequentWords(text) {
  const words = text.toLowerCase().match(/[a-z0-9']+/g) || [];
  const frequency = {};

  words.forEach(word => {
    frequency[word] = (frequency[word] || 0) + 1;
  });

  return Object.keys(frequency)
    .map(word => ({ word, count: frequency[word] }))
    .sort((a, b) => b.count - a.count || a.word.localeCompare(b.word))
    .slice(0, 10);
}

// Example: user input from textarea
// "The cat and the dog played in the park while the cat chased the dog
//  around the park and the dog ran after the cat in the park."
console.log(tenMostFrequentWords(document.getElementById('text').value));
```
**Output:** Top word = `the` (9 occurrences), followed by `cat` (4), `dog` (4), `park` (4), `and` (2), `in` (2), then words with 1 occurrence. Top 10 shown in a table.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q26.html

---

## Question 27 · DOM Manipulation Steps (a–i)

**Question:** Write JavaScript program to perform DOM manipulation: (a) get first paragraph using `getElementsByTagName`/tag name, (b) get each paragraph using `querySelector('#id')`, (c) get all `p` as NodeList using `querySelectorAll`, (d) loop and get text content, (e) set fourth paragraph text to “Fourth Paragraph”, (f) set id and class attributes using different methods, (g) change style of each paragraph using JavaScript, (h) first & third paragraph green, second & fourth red, (i) set text content, id and class to each paragraph.

**Introduction:** The page contains four `<p>` elements with ids `p1` to `p4`. JavaScript selects them using different DOM methods, loops through the NodeList, updates text and attributes, changes inline styles and finally sets final text content, ids and classes.

**Syntax & Format:**
```js
document.getElementsByTagName('p')[0]
document.querySelector('#p1')
document.querySelectorAll('p').forEach(...)
element.setAttribute('id', 'value'); element.id = 'value';
element.style.color = 'green'; element.textContent = '...';
```

**Code (core):**
```html
<div id="stage">
  <p id="p1">Paragraph 1</p>
  <p id="p2">Paragraph 2</p>
  <p id="p3">Paragraph 3</p>
  <p id="p4">Paragraph 4</p>
</div>
```
```js
// a. First paragraph by tag name
const firstByTag = document.getElementsByTagName('p')[0];
console.log(firstByTag.textContent);

// b. Each paragraph by id
['p1', 'p2', 'p3', 'p4'].forEach(id => {
  console.log(document.querySelector('#' + id).textContent);
});

// c. All paragraphs as a NodeList
const nodeList = document.querySelectorAll('p');
console.log(nodeList.length);                    // 4

// d. Loop through NodeList and read text content
nodeList.forEach(p => console.log(p.textContent));

// e. Set fourth paragraph text
document.querySelector('#p4').textContent = 'Fourth Paragraph';

// f. Set id and class using different attribute setting methods
const paras = document.querySelectorAll('p');
paras[0].setAttribute('id', 'first-paragraph');
paras[0].setAttribute('class', 'dom-para');
paras[1].id = 'second-paragraph';
paras[1].className = 'dom-para';
paras[2].setAttribute('id', 'third-paragraph');
paras[2].classList.add('dom-para');
paras[3].setAttribute('id', 'fourth-paragraph');
paras[3].classList.add('dom-para');

// g. Change style of each paragraph
paras.forEach((p, i) => {
  p.style.color = '#334155';
  p.style.backgroundColor = ['#eef2ff', '#ecfdf5', '#fff7ed', '#fdf2f8'][i];
  p.style.border = '2px solid #cbd5e1';
  p.style.fontSize = '16px';
  p.style.fontFamily = 'Georgia, serif';
});

// h. First & third green, second & fourth red
paras.forEach((p, i) => {
  p.style.color = (i === 0 || i === 2) ? 'green' : 'red';
});

// i. Set final text content, id and class
paras.forEach((p, i) => {
  p.textContent = 'Paragraph ' + (i + 1) + ' — updated via DOM';
  p.id = 'para-' + (i + 1);
  p.className = 'dom-paragraph final';
});
```
**Output:** Four styled paragraphs (1 & 3 green, 2 & 4 red) and an operation log for steps a–i.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q27.html

---

## Question 28 · Asabeneh Yetayeh Challenges App

**Question:** Develop the application using the given starter HTML. Apply all styles and functionality using JavaScript only: (a) year color changes every 1 second, (b) date and time background color changes every 1 second, (c) completed challenge background green, (d) ongoing challenge background yellow, (e) coming challenges background red.

**Introduction:** The given HTML contains a wrapper, heading, subheading and unordered list of challenges. A `<style>` element and all styling are injected using JavaScript only. A year span and date-time element are created and updated every second with `setInterval()`, while list items are colored based on whether their text says Done, Ongoing or Coming.

**Syntax & Format:**
```js
setInterval(function () { ... }, 1000);
document.querySelectorAll('li').forEach(...);
item.style.backgroundColor = '#16a34a';
```

**Code (HTML starter + JS):**
```html
<div class="wrapper">
  <h1>Asabeneh Yetayeh challenges in 2020</h1>
  <h2>30DaysOfJavaScript Challenge</h2>
  <ul>
    <li>Python Challenge Done</li>
    <li>JavaScript Challenge Ongoing</li>
    <li>React Challenge Coming</li>
    <li>FullStack Challenge Coming</li>
    <li>DataAnalysis Challenge Coming</li>
    <li>ReactNative Challenge Coming</li>
    <li>MachineLearning Challenge Coming</li>
  </ul>
</div>
```
```js
// Create and inject CSS using JavaScript only
const style = document.createElement('style');
style.textContent = `/* body, .wrapper, h1, h2, ul, li styles */`;
document.head.appendChild(style);

// a. Year color changes every 1 second
const h1 = document.querySelector('h1');
h1.innerHTML = 'Asabeneh Yetayeh challenges in <span id="year">2020</span>';
const yearSpan = document.getElementById('year');
const yearColors = ['#e11d48', '#7c3aed', '#2563eb', '#059669', '#d97706', '#0891b2'];
let yearIndex = 0;
setInterval(() => {
  yearIndex = (yearIndex + 1) % yearColors.length;
  yearSpan.style.color = yearColors[yearIndex];
}, 1000);

// b. Date and time background color changes every 1 second
const dateTime = document.createElement('div');
dateTime.className = 'date-time';
h1.insertAdjacentElement('afterend', dateTime);
const bgColors = ['#3152c9', '#0f766e', '#b45309', '#be185d', '#6d28d9', '#0369a1'];
let bgIndex = 0;

function updateDateTime() {
  const now = new Date();
  dateTime.textContent = now.toLocaleString('en-US', {
    weekday: 'long', year: 'numeric', month: 'long', day: '2-digit',
    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
  });
  dateTime.style.backgroundColor = bgColors[bgIndex];
  bgIndex = (bgIndex + 1) % bgColors.length;
}
updateDateTime();
setInterval(updateDateTime, 1000);

// c, d, e. Completed green, Ongoing yellow, Coming red
document.querySelectorAll('li').forEach(item => {
  const text = item.textContent;
  if (text.includes('Done')) item.style.backgroundColor = '#16a34a';
  else if (text.includes('Ongoing')) item.style.backgroundColor = '#facc15';
  else if (text.includes('Coming')) item.style.backgroundColor = '#dc2626';
});
```
**Output:** Styled challenges card with changing year color and date-time background; Done = green, Ongoing = yellow, Coming = red.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q28.html

---

## Question 29 · Numbers 0–100 with Even, Odd & Prime Colors

**Question:** Create a div container on HTML document and create 0 to 100 numbers dynamically and append to the container div. (a) Even numbers background green, (b) odd numbers background yellow, (c) prime numbers background red.

**Introduction:** A loop from 0 to 100 creates a small box for each number and appends it to a container div. A helper `isPrime()` function checks primality; prime numbers get red first (priority), remaining even numbers green and odd numbers yellow.

**Syntax & Format:**
```js
for (let i = 2; i * i <= n; i++) if (n % i === 0) return false;
container.appendChild(document.createElement('div'));
```

**Code:**
```js
function isPrime(n) {
  if (n < 2) return false;
  for (let i = 2; i * i <= n; i++) {
    if (n % i === 0) return false;
  }
  return true;
}

const container = document.getElementById('container');

for (let n = 0; n <= 100; n++) {
  const box = document.createElement('div');

  if (isPrime(n)) {
    box.className = 'num-box prime';      // red
  } else if (n % 2 === 0) {
    box.className = 'num-box even';       // green
  } else {
    box.className = 'num-box odd';        // yellow
  }

  box.textContent = n;
  container.appendChild(box);
}
```
```css
.num-box.even  { background: #4ade80; }   /* green  */
.num-box.odd   { background: #facc15; }   /* yellow */
.num-box.prime { background: #ef4444; }   /* red    */
```
**Output:** 101 colored number boxes; counts: 50 even (green), 26 odd (yellow), 25 prime (red).

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q29.html

---

## Question 30 · 50 Countries in a 6-Column Table

**Question:** Write JavaScript program that use countries array to display 50 countries into tabular format 6 countries in a row.

**Introduction:** An array of 50 country names is traversed in groups of 6. For each group a table row is created with 6 cells; each cell displays the serial number and country name. Remaining cells in the last row are shown as empty dashed cells.

**Syntax & Format:**
```js
for (let i = 0; i < countries.length; i += 6) {
  const tr = document.createElement('tr');
  // inner loop j = i … i + 5
}
```

**Code:**
```js
const countries = [
  'Nepal', 'India', 'China', 'Japan', 'South Korea', 'United States',
  'Canada', 'Mexico', 'Brazil', 'Argentina', 'United Kingdom', 'France',
  'Germany', 'Italy', 'Spain', 'Portugal', 'Netherlands', 'Belgium',
  'Switzerland', 'Sweden', 'Norway', 'Denmark', 'Finland', 'Poland',
  'Greece', 'Russia', 'Ukraine', 'Turkey', 'Egypt', 'South Africa',
  'Nigeria', 'Kenya', 'Morocco', 'Ghana', 'Ethiopia', 'Australia',
  'New Zealand', 'Indonesia', 'Malaysia', 'Singapore', 'Thailand', 'Vietnam',
  'Philippines', 'Pakistan', 'Bangladesh', 'Sri Lanka', 'Bhutan', 'Maldives',
  'Saudi Arabia', 'United Arab Emirates'
];

const table = document.getElementById('countriesTable');
const perRow = 6;

for (let i = 0; i < countries.length; i += perRow) {
  const tr = document.createElement('tr');
  for (let j = i; j < i + perRow; j++) {
    const td = document.createElement('td');
    if (j < countries.length) {
      td.textContent = (j + 1) + '. ' + countries[j];
    } else {
      td.textContent = '—';
      td.className = 'empty';
    }
    tr.appendChild(td);
  }
  table.appendChild(tr);
}
```
**Output:** 9 rows × 6 columns = 54 cells; 50 countries and 4 empty cells in the last row.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q30.html

---

## Question 31 · Numbers 1 to n with Even, Odd & Prime Colors

**Question:** Write JavaScript program that generate numbers from 1 to user input number and marking evens, odds and prime numbers with three different colors.

**Introduction:** The user enters a number `n`. A loop from 1 to `n` dynamically creates number boxes and colors them: prime numbers red (priority), remaining even numbers green and remaining odd numbers yellow. The `isPrime()` function tests each number for prime.

**Syntax & Format:**
```js
for (let num = 1; num <= n; num++) { ... }
if (isPrime(num)) ... else if (num % 2 === 0) ... else ...
```

**Code:**
```js
function isPrime(num) {
  if (num < 2) return false;
  for (let i = 2; i * i <= num; i++) {
    if (num % i === 0) return false;
  }
  return true;
}

function generateNumbers() {
  let n = parseInt(document.getElementById('n').value, 10);
  if (!Number.isInteger(n) || n < 1) {
    alert('Please enter a positive integer.');
    return;
  }

  const container = document.getElementById('container');
  container.innerHTML = '';

  for (let num = 1; num <= n; num++) {
    const box = document.createElement('div');
    if (isPrime(num)) box.className = 'num-box prime';       // red
    else if (num % 2 === 0) box.className = 'num-box even';  // green
    else box.className = 'num-box odd';                      // yellow
    box.textContent = num;
    container.appendChild(box);
  }
}
generateNumbers();   // default n = 30
```
**Output for n = 30:** 30 colored boxes (prime red = 10, even green = 14, odd yellow = 6).

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q31.html

---

## Question 32 · Counter App

**Question:** Write JavaScript program to generate following program counter. (Counter App: + button, counter display, − button, Reset button.)

**Introduction:** A counter variable holds the current count, starting at 4 as shown in the question. Clicking `+` increases it by 1, clicking `−` decreases it by 1, and clicking Reset sets it back to 4. The display is updated after every click.

**Syntax & Format:**
```js
count += delta;
document.getElementById('count').textContent = count;
```

**Code:**
```html
<div class="counter-app">
  <h2>Counter App</h2>
  <button onclick="changeCount(1)">+</button>
  <div id="count">4</div>
  <button onclick="changeCount(-1)">−</button>
  <button onclick="resetCount()">Reset</button>
</div>
```
```js
const START_VALUE = 4;
let count = START_VALUE;

function updateDisplay() {
  document.getElementById('count').textContent = count;
}
function changeCount(delta) {
  count += delta;
  updateDisplay();
}
function resetCount() {
  count = START_VALUE;
  updateDisplay();
}
updateDisplay();
```
**Output:** Displays 4; + → 5; − → 4; Reset → 4.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q32.html

---

## Question 33 · Calculator

**Question:** Write JavaScript program to create following calculator and calculate result accordingly. (Display and C at top, then 1 2 3 /, 4 5 6 *, 7 8 9 -, 0 . = +.)

**Introduction:** The calculator stores the pressed keys as an expression string in the display. Digits and operators are appended, `C` clears, and `=` evaluates the expression using `Function()` and displays the result. Division by zero is caught and shown as an error message.

**Syntax & Format:**
```js
expression += key;
const result = Function('"use strict"; return (' + expression + ')')();
```

**Code (core):**
```js
const display = document.getElementById('display');
const operators = ['+', '-', '*', '/'];
let expression = '0';
let justEvaluated = false;

function render() { display.value = expression; }

function pressKey(key) {
  if (key === 'C') {
    expression = '0';
    justEvaluated = false;
    render();
    return;
  }
  if (key === '=') { evaluate(); return; }

  if (operators.includes(key)) {
    if (expression === 'Error' || expression === 'Cannot divide by 0') expression = '0';
    if (justEvaluated) justEvaluated = false;
    if (operators.includes(expression.slice(-1))) {
      expression = expression.slice(0, -1) + key;
    } else {
      expression += key;
    }
    render();
    return;
  }

  if (justEvaluated) { expression = '0'; justEvaluated = false; }

  if (key === '.') {
    const lastPart = expression.split(/[+\-*/]/).pop();
    if (lastPart.includes('.')) return;
    expression += lastPart === '' ? '0.' : '.';
    render();
    return;
  }

  expression = (expression === '0') ? key : expression + key;
  render();
}

function evaluate() {
  if (operators.includes(expression.slice(-1))) {
    expression = expression.slice(0, -1);
  }
  if (/\/0+(\.0+)?($|[+\-*/])/.test(expression)) {
    expression = 'Cannot divide by 0';
    justEvaluated = true;
    render();
    return;
  }
  try {
    const result = Function('"use strict"; return (' + expression + ')')();
    if (!Number.isFinite(result)) throw new Error('Invalid');
    expression = String(Math.round(result * 1e10) / 1e10);
  } catch (err) {
    expression = 'Error';
  }
  justEvaluated = true;
  render();
}

document.querySelectorAll('.calc-key').forEach(button => {
  button.addEventListener('click', () => pressKey(button.dataset.key));
});
```
**Output example:** press `1 2 + 8 =` → display shows `20`; `C` clears to `0`.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q33.html

---

## Question 34 · Analog Clock

**Question:** Create analog clock using HTML, CSS and JavaScript.

**Introduction:** A circular clock is built using CSS with hour, minute and second hands. JavaScript generates the 12 numbers and minute ticks around the clock and uses `setInterval()` to rotate the hands every second based on the current time.

**Syntax & Format:**
```js
const now = new Date();
secondDeg = now.getSeconds() * 6;
minuteDeg = (now.getMinutes() + now.getSeconds() / 60) * 6;
hourDeg = ((now.getHours() % 12) + now.getMinutes() / 60) * 30;
hand.style.transform = 'translateX(-50%) rotate(' + deg + 'deg)';
```

**Code (core):**
```html
<div class="clock" id="clock">
  <div class="hand hour" id="hourHand"></div>
  <div class="hand minute" id="minuteHand"></div>
  <div class="hand second" id="secondHand"></div>
  <div class="center-dot"></div>
</div>
```
```css
.clock { position: relative; width: 292px; height: 292px; background: #fff;
  border: 11px solid #1f2937; border-radius: 50%; }
.hand { position: absolute; left: 50%; bottom: 50%; transform-origin: 50% 100%;
  border-radius: 999px; transform: translateX(-50%) rotate(0deg); }
.hour { width: 7px; height: 76px; background: #111827; }
.minute { width: 5px; height: 106px; background: #111827; }
.second { width: 2px; height: 120px; background: #dc2626; }
```
```js
const clock = document.getElementById('clock');

// Add 12 numbers around the clock
for (let n = 1; n <= 12; n++) {
  const number = document.createElement('span');
  number.className = 'number';
  number.textContent = n;
  const angle = n * 30;
  number.style.transform =
    'rotate(' + angle + 'deg) translateY(-107px) rotate(-' + angle + 'deg)';
  clock.appendChild(number);
}

function updateClock() {
  const now = new Date();
  const seconds = now.getSeconds();
  const minutes = now.getMinutes() + seconds / 60;
  const hours = (now.getHours() % 12) + minutes / 60;

  document.getElementById('hourHand').style.transform =
    'translateX(-50%) rotate(' + (hours * 30) + 'deg)';
  document.getElementById('minuteHand').style.transform =
    'translateX(-50%) rotate(' + (minutes * 6) + 'deg)';
  document.getElementById('secondHand').style.transform =
    'translateX(-50%) rotate(' + (seconds * 6) + 'deg)';
}
updateClock();
setInterval(updateClock, 1000);
```
**Output:** Blue stage with white analog clock showing real time, updating every second.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q34.html

---

## Question 35 · Digital Clock

**Question:** Create a digital clock using HTML, CSS and JavaScript.

**Introduction:** Three white boxes display hours, minutes and seconds in 24-hour format. JavaScript gets the current time from a `Date` object, pads each value to two digits using `padStart()` and updates the display every second with `setInterval()`.

**Syntax & Format:**
```js
String(value).padStart(2, '0')
setInterval(updateDigitalClock, 1000);
```

**Code:**
```html
<div class="digital-stage">
  <h2>Digital Clock</h2>
  <div class="digital-time">
    <div class="digit-box" id="hours">00</div><span>:</span>
    <div class="digit-box" id="minutes">00</div><span>:</span>
    <div class="digit-box" id="seconds">00</div>
  </div>
</div>
```
```css
.digital-stage { background: linear-gradient(135deg, #e100ff, #7f00ff);
  color: #fff; text-align: center; border-radius: 16px; padding: 28px; }
.digit-box { background: #fff; color: #1f2937; border-radius: 14px;
  font-family: Consolas, monospace; font-size: 74px; font-weight: 900; }
```
```js
function updateDigitalClock() {
  const now = new Date();
  const pad = value => String(value).padStart(2, '0');
  document.getElementById('hours').textContent = pad(now.getHours());
  document.getElementById('minutes').textContent = pad(now.getMinutes());
  document.getElementById('seconds').textContent = pad(now.getSeconds());
}
updateDigitalClock();
setInterval(updateDigitalClock, 1000);
```
**Output:** Magenta/purple digital clock with heading “DIGITAL CLOCK” showing current time as HH : MM : SS.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q35.html

---

## Question 36 · Cookie Operations

**Question:** Write a JavaScript Program to perform: (a) accept Key and Values from user and store into cookie, (b) read cookie according to key entered from user, (c) display all cookies into tabular format with key : values, (d) delete cookie according to key entered from user, (e) delete all the cookies.

**Introduction:** Cookies are stored in `document.cookie` as `key=value` strings. Helper functions encode values, set an expiry date, read a cookie by key, list all cookies, delete one cookie by setting a past expiry date, and delete every cookie by looping over all stored keys.

**Syntax & Format:**
```js
document.cookie = encodeURIComponent(key) + '=' + encodeURIComponent(value) +
  '; expires=' + expires + '; path=/';
document.cookie.split('; ');
```

**Code:**
```js
function setCookie(name, value, days) {
  const expires = new Date(Date.now() + (days || 1) * 24 * 60 * 60 * 1000).toUTCString();
  document.cookie = encodeURIComponent(name) + '=' + encodeURIComponent(value) +
    '; expires=' + expires + '; path=/; SameSite=Lax';
}

function getCookie(name) {
  const target = encodeURIComponent(name) + '=';
  const parts = document.cookie ? document.cookie.split('; ') : [];
  for (let i = 0; i < parts.length; i++) {
    if (parts[i].indexOf(target) === 0) {
      return decodeURIComponent(parts[i].substring(target.length));
    }
  }
  return null;
}

function getAllCookies() {
  if (!document.cookie) return [];
  return document.cookie.split('; ').map(part => {
    const index = part.indexOf('=');
    return {
      key: decodeURIComponent(part.substring(0, index)),
      value: decodeURIComponent(part.substring(index + 1))
    };
  });
}

function deleteCookie(name) {
  document.cookie = encodeURIComponent(name) +
    '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; SameSite=Lax';
}

function deleteAllCookies() {
  getAllCookies().forEach(cookie => deleteCookie(cookie.key));
}

// a. Store cookie
setCookie('theme', 'dark', 1);
// b. Read cookie
console.log('theme = ' + getCookie('theme'));
// c. Display all cookies in a table
getAllCookies().forEach(c => console.log(c.key + ' : ' + c.value));
// d. Delete one cookie
deleteCookie('theme');
// e. Delete all cookies
deleteAllCookies();
```
**Output:** Table shows sample cookies `theme : dark`, `language : en`, `student : Rupesh`; read shows `theme = dark`; delete removes the selected cookie; delete all empties the table.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q36.html

---

## Question 37 · Clone and Remove Table Rows

**Question:** Write JavaScript program to clone element and remove element from table. (a) If user clicks on add new button, new row must be added as a last row. (b) If user clicks on trash icon, remove related row from DOM.

**Introduction:** A table displays rows with a trash icon in each row. Clicking “Add New Row” clones the last row using `cloneNode(true)`, updates its content and appends it as the last row. Clicking a trash icon finds the related row using `closest('tr')` and removes it using `remove()`.

**Syntax & Format:**
```js
const clone = row.cloneNode(true);
tableBody.appendChild(clone);
event.target.closest('tr').remove();
```

**Code:**
```js
const tbody = document.getElementById('tableBody');

function addNewRow() {
  const original = tbody.lastElementChild;
  const clone = original.cloneNode(true);          // clone element
  const newIndex = tbody.children.length + 1;
  clone.querySelector('.row-index').textContent = newIndex;
  clone.querySelector('.row-name').textContent = 'New Person ' + newIndex;
  clone.querySelector('.row-role').textContent = 'New Role ' + newIndex;
  tbody.appendChild(clone);                         // add as last row
}

tbody.addEventListener('click', function (event) {
  const trashButton = event.target.closest('.trash');
  if (!trashButton) return;
  const row = trashButton.closest('tr');
  row.remove();                                      // remove related row
});
```
**Output:** Initially 3 rows; “Add New Row” adds cloned row 4 at the end; clicking trash icon removes that row from DOM.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q37.html

---

## Question 38 · Button Event Actions on a Paragraph

**Question:** Write JavaScript program with different buttons and paragraph and perform events: Change Background, Change Paragraph Background, Hide Paragraph, Show Paragraph, Increase font size by 2pt, Decrease font size by 2pt, Reset font into 12pt, Change Text Color.

**Introduction:** A paragraph and eight buttons are placed on the page. Each button calls a JavaScript function that changes the relevant style property of the body or paragraph: background color, paragraph background, `display`, `fontSize` (by ±2pt, reset 12pt) and text color.

**Syntax & Format:**
```js
document.body.style.background = color;
para.style.backgroundColor = color;
para.style.display = 'none' | 'block';
para.style.fontSize = fontSize + 'pt';
para.style.color = color;
```

**Code:**
```js
const para = document.getElementById('targetPara');
let fontSize = 12;

function changeBackground() {
  document.body.style.background = '#fef3c7';
}
function changeParagraphBackground() {
  para.style.backgroundColor = '#dbeafe';
}
function hideParagraph() {
  para.style.display = 'none';
}
function showParagraph() {
  para.style.display = 'block';
}
function increaseFont() {
  fontSize += 2;
  para.style.fontSize = fontSize + 'pt';
}
function decreaseFont() {
  fontSize = Math.max(2, fontSize - 2);
  para.style.fontSize = fontSize + 'pt';
}
function resetFont() {
  fontSize = 12;
  para.style.fontSize = '12pt';
}
function changeTextColor() {
  para.style.color = '#b91c1c';
}
```
**Output:** Paragraph changes background, visibility, font size (12pt → 14pt → 12pt etc.) and text color according to the button clicked.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q38.html

---

## Question 39 · Form Validation

**Question:** Design and validate form with conditions using HTML, CSS and JavaScript: fields Name, Address, Username, Email, Password, Website, Phone, Gender (Radio), Course (Dropdown). Validation: Name not empty and no numbers; Username not empty, no spaces and no special characters except underscore; Phone not empty, digits only and starts with 98/97/96; Gender not empty; Address not empty; Email not empty and includes “@”; Password not empty, at least 8 characters with at least one digit, uppercase, lowercase and special character; Course selected.

**Introduction:** The form uses JavaScript validation on submit. Each field is checked against its rule using regular expressions and conditions; invalid fields get red borders and error messages, while a valid form shows a green success message. Input values are trimmed before validation.

**Syntax & Format:**
```js
/[0-9]/.test(name)                    // contains number
/^[A-Za-z0-9_]+$/.test(username)      // letters, numbers, underscore only
/^[0-9]+$/.test(phone) && /^(98|97|96)/.test(phone)
password.length >= 8 && /[0-9]/.test(password) && /[A-Z]/.test(password) &&
/[a-z]/.test(password) && /[^A-Za-z0-9]/.test(password)
```

**Code (validation logic):**
```js
function validateForm(event) {
  event.preventDefault();
  const errors = {};

  const name = document.getElementById('name').value.trim();
  const username = document.getElementById('username').value.trim();
  const address = document.getElementById('address').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const password = document.getElementById('password').value;
  const course = document.getElementById('course').value;
  const gender = document.querySelector('input[name="gender"]:checked');

  // b. Name: not empty and no numbers
  if (!name) errors.name = 'Name is required.';
  else if (/[0-9]/.test(name)) errors.name = 'Name must not contain any numbers.';

  // c. Username: not empty, no spaces, only letters/numbers/underscore
  if (!username) errors.username = 'Username is required.';
  else if (!/^[A-Za-z0-9_]+$/.test(username))
    errors.username = 'Only letters, numbers and underscore are allowed.';

  // f. Address: not empty
  if (!address) errors.address = 'Address is required.';

  // g. Email: not empty and includes @
  if (!email) errors.email = 'Email is required.';
  else if (!email.includes('@')) errors.email = 'Email must include "@".';

  // d. Phone: not empty, digits only, starts with 98/97/96
  if (!phone) errors.phone = 'Phone number is required.';
  else if (!/^[0-9]+$/.test(phone)) errors.phone = 'Phone must contain digits only.';
  else if (!/^(98|97|96)/.test(phone)) errors.phone = 'Phone must start with 98, 97 or 96.';

  // h. Password: 8+ chars, digit, uppercase, lowercase, special character
  if (!password) errors.password = 'Password is required.';
  else if (password.length < 8 || !/[0-9]/.test(password) ||
           !/[A-Z]/.test(password) || !/[a-z]/.test(password) ||
           !/[^A-Za-z0-9]/.test(password)) {
    errors.password = 'Password needs 8+ characters with digit, uppercase, lowercase and special character.';
  }

  // i. Course
  if (!course) errors.course = 'Please select a course.';

  // e. Gender
  if (!gender) errors.gender = 'Please select a gender.';

  // Display errors / success
  const keys = Object.keys(errors);
  if (keys.length > 0) {
    console.log('Validation failed', errors);
  } else {
    console.log('Form validated successfully!');
  }
}
```
**Output (valid sample):** Name `Rupesh Karki`, Username `rupesh_123`, Address `Kathmandu, Nepal`, Email `rupesh@example.com`, Phone `9812345678`, Password `Pass@1234`, Gender Male, Course BCA, Website `https://example.com` → green success message. Invalid sample shows 8 highlighted errors.

**Output URL:** https://rupeshkarki1.github.io/ScriptingLanguageLab/lab1/q39.html

---

## Printing Outputs

Open `docs/Lab1_Outputs.pdf` and print the pages for the lab file. Every output page includes a browser bar with the full GitHub Pages URL of that question. Individual PNG screenshots are in `docs/outputs/`.
