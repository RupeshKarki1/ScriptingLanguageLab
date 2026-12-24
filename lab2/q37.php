<?php
require_once __DIR__ . '/common.php';

$validCourseList = ['BCA', 'BCS', 'BIT', 'BSc CSIT', 'BIM'];
$validGenders = ['Male', 'Female', 'Other'];

$validSample = [
    'name' => 'Rupesh Karki',
    'address' => 'Kathmandu, Nepal',
    'username' => 'rupesh_123',
    'email' => 'rupesh@example.com',
    'password' => 'Pass@1234',
    'website' => 'https://example.com',
    'phone' => '9812345678',
    'gender' => 'Male',
    'course' => 'BCA',
];
$invalidSample = [
    'name' => 'Rupesh 123',
    'address' => '',
    'username' => 'rupesh karki!',
    'email' => 'rupesh.example.com',
    'password' => 'pass1234',
    'website' => 'not-a-url',
    'phone' => '9123456780',
    'gender' => '',
    'course' => '',
];

$form = $validSample;
$errors = [];
$submitted = false;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;
    $action = $_POST['action'] ?? 'validate';

    if ($action === 'invalid') {
        $form = $invalidSample;
    } elseif ($action === 'valid') {
        $form = $validSample;
    } else {
        $form = [
            'name' => trim((string)($_POST['name'] ?? '')),
            'address' => trim((string)($_POST['address'] ?? '')),
            'username' => trim((string)($_POST['username'] ?? '')),
            'email' => trim((string)($_POST['email'] ?? '')),
            'password' => (string)($_POST['password'] ?? ''),
            'website' => trim((string)($_POST['website'] ?? '')),
            'phone' => trim((string)($_POST['phone'] ?? '')),
            'gender' => trim((string)($_POST['gender'] ?? '')),
            'course' => trim((string)($_POST['course'] ?? '')),
        ];
    }

    // Name: not empty, only alphabetic characters and spaces
    if ($form['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (!preg_match('/^[A-Za-z ]+$/', $form['name'])) {
        $errors['name'] = 'Name must contain only alphabetic characters and spaces (no numbers or special characters).';
    }

    // Address: not empty
    if ($form['address'] === '') {
        $errors['address'] = 'Address is required.';
    }

    // Username: not empty, only letters, numbers and underscore
    if ($form['username'] === '') {
        $errors['username'] = 'Username is required.';
    } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $form['username'])) {
        $errors['username'] = 'Username must contain only letters, numbers and underscores (no spaces or special characters).';
    }

    // Email: not empty and valid email format
    if ($form['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Password: >= 8 chars with uppercase, lowercase, digit and special character
    $pwd = $form['password'];
    if ($pwd === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($pwd) < 8 || !preg_match('/[A-Z]/', $pwd) || !preg_match('/[a-z]/', $pwd) ||
              !preg_match('/[0-9]/', $pwd) || !preg_match('/[^A-Za-z0-9]/', $pwd)) {
        $errors['password'] = 'Password must be at least 8 characters with one uppercase, one lowercase, one digit and one special character.';
    }

    // Website: valid URL
    if ($form['website'] === '') {
        $errors['website'] = 'Website is required.';
    } elseif (!filter_var($form['website'], FILTER_VALIDATE_URL)) {
        $errors['website'] = 'Please enter a valid website URL (e.g. https://example.com).';
    }

    // Phone: not empty, digits only and starts with 96, 97 or 98
    if ($form['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\d+$/', $form['phone'])) {
        $errors['phone'] = 'Phone must contain digits only.';
    } elseif (!preg_match('/^(96|97|98)/', $form['phone'])) {
        $errors['phone'] = 'Phone must start with 96, 97 or 98.';
    }

    // Gender: one selected
    if (!in_array($form['gender'], $validGenders, true)) {
        $errors['gender'] = 'Please select a gender.';
    }

    // Course: valid course from dropdown
    if (!in_array($form['course'], $validCourseList, true)) {
        $errors['course'] = 'Please select a valid course.';
    }

    $success = !$errors;
}

function fieldClass(array $errors, string $field, bool $submitted): string
{
    if (!$submitted) return '';
    return isset($errors[$field]) ? 'invalid' : 'valid';
}

page_start(37, 'Server-side Form Validation', <<<'HTML'
Design an HTML form and develop a PHP program to process and validate the submitted form data using server-side validation. Fields: Name, Address, Username, Email, Password, Website, Phone, Gender, Course.<br>
<strong>Rules:</strong> Name alphabetic + spaces only; Address required; Username letters/numbers/underscore only; Email valid format; Password 8+ with upper, lower, digit, special; Website valid URL; Phone digits only starting 96/97/98; Gender selected; Course selected from dropdown.
HTML, 'page-wide');
demo_start();
?>
<form method="post" novalidate>
  <div class="form-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));gap:10px 16px">
    <div class="field <?= fieldClass($errors, 'name', $submitted) ?>">
      <label for="name">Name *</label>
      <input type="text" id="name" name="name" value="<?= e($form['name']) ?>">
      <div class="error-msg"><?= e($errors['name'] ?? '') ?></div>
    </div>
    <div class="field <?= fieldClass($errors, 'username', $submitted) ?>">
      <label for="username">Username *</label>
      <input type="text" id="username" name="username" value="<?= e($form['username']) ?>">
      <div class="error-msg"><?= e($errors['username'] ?? '') ?></div>
    </div>
    <div class="field <?= fieldClass($errors, 'email', $submitted) ?>">
      <label for="email">Email *</label>
      <input type="text" id="email" name="email" value="<?= e($form['email']) ?>">
      <div class="error-msg"><?= e($errors['email'] ?? '') ?></div>
    </div>
    <div class="field full" style="grid-column:1/-1">
      <div class="field <?= fieldClass($errors, 'address', $submitted) ?>">
        <label for="address">Address *</label>
        <input type="text" id="address" name="address" value="<?= e($form['address']) ?>">
        <div class="error-msg"><?= e($errors['address'] ?? '') ?></div>
      </div>
    </div>
    <div class="field <?= fieldClass($errors, 'password', $submitted) ?>">
      <label for="password">Password *</label>
      <input type="text" id="password" name="password" value="<?= e($form['password']) ?>">
      <div class="error-msg"><?= e($errors['password'] ?? '') ?></div>
    </div>
    <div class="field <?= fieldClass($errors, 'website', $submitted) ?>">
      <label for="website">Website *</label>
      <input type="text" id="website" name="website" value="<?= e($form['website']) ?>">
      <div class="error-msg"><?= e($errors['website'] ?? '') ?></div>
    </div>
    <div class="field <?= fieldClass($errors, 'phone', $submitted) ?>">
      <label for="phone">Phone *</label>
      <input type="text" id="phone" name="phone" value="<?= e($form['phone']) ?>">
      <div class="error-msg"><?= e($errors['phone'] ?? '') ?></div>
    </div>
    <div class="field <?= fieldClass($errors, 'gender', $submitted) ?>">
      <label>Gender *</label>
      <div class="radio-row" style="padding:9px 0">
        <?php foreach ($validGenders as $g): ?>
          <label><input type="radio" name="gender" value="<?= e($g) ?>" <?= $form['gender'] === $g ? 'checked' : '' ?>> <?= e($g) ?></label>
        <?php endforeach; ?>
      </div>
      <div class="error-msg"><?= e($errors['gender'] ?? '') ?></div>
    </div>
    <div class="field <?= fieldClass($errors, 'course', $submitted) ?>">
      <label for="course">Course *</label>
      <select id="course" name="course">
        <option value="">-- Select Course --</option>
        <?php foreach ($validCourseList as $c): ?>
          <option value="<?= e($c) ?>" <?= $form['course'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="error-msg"><?= e($errors['course'] ?? '') ?></div>
    </div>
    <div class="field" style="align-content:end">
      <div class="actions">
        <button type="submit" name="action" value="validate" class="btn primary">Validate Form</button>
        <button type="submit" name="action" value="valid" class="btn ghost">Load Valid Sample</button>
        <button type="submit" name="action" value="invalid" class="btn ghost">Load Invalid Sample</button>
      </div>
    </div>
  </div>
</form>

<?php if ($submitted && $success): ?>
  <div class="alert success">✓ Server-side validation passed! All fields meet the validation rules.</div>
<?php elseif ($submitted && $errors): ?>
  <div class="alert error">Validation failed: please fix the <?= count($errors) ?> highlighted field(s).</div>
<?php endif; ?>
<?php
demo_end();
page_end(37, 'Server-side Form Validation');
