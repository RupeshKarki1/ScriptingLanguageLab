<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$pdo = db();
$errors = [];
$success = false;
$form = [
    'username' => 'rupesh_karki',
    'email' => 'rupesh@example.com',
    'dob' => '2005-05-15',
    'phone' => '9812345678',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $default) {
        $form[$key] = trim((string)($_POST[$key] ?? ''));
    }

    // a. Username with minimum 8 characters
    if ($form['username'] === '') {
        $errors['username'] = 'Username is required.';
    } elseif (strlen($form['username']) < 8) {
        $errors['username'] = 'Username must be at least 8 characters long.';
    } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $form['username'])) {
        $errors['username'] = 'Username may contain only letters, numbers and underscore.';
    }

    // b. Valid email address
    if ($form['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // c. Validate Date of Birth
    if ($form['dob'] === '') {
        $errors['dob'] = 'Date of birth is required.';
    } else {
        $dobDate = DateTime::createFromFormat('Y-m-d', $form['dob']);
        $dobErrors = DateTime::getLastErrors();
        $validFormat = $dobDate && $dobDate->format('Y-m-d') === $form['dob'];
        if (!$validFormat) {
            $errors['dob'] = 'Date of birth must be a valid date (YYYY-MM-DD).';
        } elseif ($form['dob'] > date('Y-m-d')) {
            $errors['dob'] = 'Date of birth cannot be in the future.';
        }
    }

    // d. Valid phone length (10 digits)
    if ($form['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\d{10}$/', $form['phone'])) {
        $errors['phone'] = 'Phone number must be exactly 10 digits.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO registered_users (username, email, dob, phone) VALUES (?, ?, ?, ?)');
        $stmt->execute([$form['username'], $form['email'], $form['dob'], $form['phone']]);
        $success = true;
    }
}

$users = $pdo->query('SELECT * FROM registered_users ORDER BY id DESC LIMIT 6')->fetchAll();

page_start(29, 'Validate and Register User', <<<'HTML'
Write a PHP script to validate and register (store) user with following data:<br>
<strong>a.</strong> Username with minimum 8 characters &nbsp;
<strong>b.</strong> Valid email address &nbsp;
<strong>c.</strong> Validate Date of Birth &nbsp;
<strong>d.</strong> Valid phone length
HTML, 'page-wide');
demo_start();
?>
<div class="two-col" style="grid-template-columns:minmax(0,.9fr) minmax(0,1.3fr)">
  <div class="mini-card">
    <h3>Registration Form</h3>
    <form method="post" class="form-compact">
      <div class="full">
        <label for="username">Username (min 8 characters)</label>
        <input type="text" id="username" name="username" value="<?= e($form['username']) ?>">
      </div>
      <div class="full">
        <label for="email">Email Address</label>
        <input type="text" id="email" name="email" value="<?= e($form['email']) ?>">
      </div>
      <div>
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" value="<?= e($form['dob']) ?>">
      </div>
      <div>
        <label for="phone">Phone (10 digits)</label>
        <input type="text" id="phone" name="phone" value="<?= e($form['phone']) ?>">
      </div>
      <div class="full">
        <button type="submit" class="btn primary">Validate &amp; Register User</button>
      </div>
    </form>

    <?php if ($success): ?>
      <div class="alert success">✓ User registered successfully and record stored in MySQL table <span class="mono">registered_users</span>.</div>
    <?php elseif ($errors): ?>
      <div class="alert error">Validation failed: please fix the highlighted field(s).</div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="mt-10">
        <?php foreach ($errors as $field => $message): ?>
          <div class="error-msg">• <?= e($message) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="mini-card">
    <h3>Stored Users (MySQL · registered_users)</h3>
    <div class="table-wrap" style="margin-top:0">
      <table class="data compact-table">
        <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Date of Birth</th><th>Phone</th><th>Created At</th></tr></thead>
        <tbody>
        <?php if (!$users): ?>
          <tr><td colspan="6" class="muted">No users stored yet. Submit the form to insert a record.</td></tr>
        <?php else: ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= e($user['id']) ?></td>
              <td class="mono" style="font-weight:700"><?= e($user['username']) ?></td>
              <td><?= e($user['email']) ?></td>
              <td class="mono"><?= e($user['dob']) ?></td>
              <td class="mono"><?= e($user['phone']) ?></td>
              <td class="mono" style="font-size:11.5px"><?= e($user['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="note">Validation rules: username length ≥ 8, valid email format, valid date of birth (not in the future), phone exactly 10 digits. Records are stored in MySQL database <span class="mono">scripting_lab2</span>.</div>
  </div>
</div>
<?php
demo_end();
page_end(29, 'Validate and Register User');
