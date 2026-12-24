<?php
require_once __DIR__ . '/common.php';

// Demo user records (username => password)
$users = [
    'admin' => 'Admin@123',
    'student' => 'Student@123',
];

$username = $_POST['username'] ?? 'admin';
$password = $_POST['password'] ?? 'Admin@123';
$errors = [];
$loggedInUser = null;
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    $username = trim($username);
    if ($username === '') {
        $errors['username'] = 'Username is required.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    if (!$errors) {
        if (isset($users[$username]) && $users[$username] === $password) {
            $loggedInUser = $username;
        } else {
            $errors['login'] = 'Invalid username or password. Please try again.';
        }
    }
}

page_start(25, 'Login Form Validation', <<<'HTML'
Write PHP script to create and validate login form with username and password.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>Login Form</h3>
    <form method="post" class="stack">
      <div>
        <label for="username" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>">
      </div>
      <div>
        <label for="password" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Password</label>
        <input type="password" id="password" name="password" value="<?= e($password) ?>">
      </div>
      <button type="submit" class="btn primary">Login</button>
    </form>
    <div class="note" style="margin-top:12px">Demo credentials: <span class="mono">admin / Admin@123</span> or <span class="mono">student / Student@123</span></div>
  </div>

  <div class="mini-card">
    <h3>Validation Result</h3>
    <?php if (!$submitted): ?>
      <p class="muted mb-0">Enter username and password and click <strong>Login</strong> to validate the form.</p>
    <?php elseif ($loggedInUser): ?>
      <div class="alert success" style="margin-top:0">✓ Login successful! Welcome, <strong><?= e($loggedInUser) ?></strong>.</div>
      <table class="data compact-table mt-14">
        <tbody>
          <tr><th style="width:40%">Username</th><td class="mono"><?= e($loggedInUser) ?></td></tr>
          <tr><th>Password check</th><td>Matched stored password</td></tr>
          <tr><th>Status</th><td><span class="badge ok">Authenticated</span></td></tr>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert error" style="margin-top:0">✗ <?= e($errors['login'] ?? implode(' ', $errors)) ?></div>
      <table class="data compact-table mt-14">
        <thead><tr><th>Field</th><th>Error</th></tr></thead>
        <tbody>
          <?php foreach ($errors as $field => $message): ?>
            <?php if ($field === 'login') continue; ?>
            <tr><td><?= e(ucfirst($field)) ?></td><td><?= e($message) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php
demo_end();
page_end(25, 'Login Form Validation');
