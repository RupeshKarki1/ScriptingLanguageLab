<?php
require_once __DIR__ . '/common.php';
session_start();

// Logout: destroy session and remember-me cookie
if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (isset($_COOKIE['remember_user'])) {
        setcookie('remember_user', '', time() - 3600, '/');
    }
    session_destroy();
    header('Location: q26.php');
    exit;
}

$users = [
    'student' => 'Student@123',
    'admin' => 'Admin@123',
];
$error = '';
$username = $_POST['username'] ?? ($_COOKIE['remember_user'] ?? 'student');
$password = $_POST['password'] ?? 'Student@123';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($username);
    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } elseif (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        setcookie('remember_user', $username, time() + 3600, '/'); // cookie valid for 1 hour
        header('Location: q26.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}

$isLoggedIn = isset($_SESSION['username']);
$remembered = $_COOKIE['remember_user'] ?? null;

page_start(26, 'Session and Cookie Login', <<<'HTML'
Write PHP script to create a login form to implement session and cookie.
HTML);
demo_start();
?>
<?php if ($isLoggedIn): ?>
  <div class="alert success" style="margin-top:0">✓ You are logged in as <strong><?= e($_SESSION['username']) ?></strong>.</div>
  <div class="two-col even mt-14">
    <div class="mini-card">
      <h3>Session Data ($_SESSION)</h3>
      <table class="data compact-table">
        <tbody>
          <tr><th style="width:42%">Session key</th><th>Value</th></tr>
          <tr><td class="mono">username</td><td class="mono"><?= e($_SESSION['username']) ?></td></tr>
          <tr><td class="mono">login_time</td><td class="mono"><?= e($_SESSION['login_time']) ?></td></tr>
          <tr><td class="mono">session_id()</td><td class="mono" style="word-break:break-all;font-size:11px"><?= e(session_id()) ?></td></tr>
        </tbody>
      </table>
    </div>
    <div class="mini-card">
      <h3>Cookie Data ($_COOKIE)</h3>
      <table class="data compact-table">
        <tbody>
          <tr><th style="width:42%">Cookie key</th><th>Value</th></tr>
          <tr><td class="mono">remember_user</td><td class="mono"><?= e($remembered ?? 'not set') ?></td></tr>
          <tr><td>Expires</td><td>1 hour from login</td></tr>
          <tr><td>Status</td><td><span class="badge ok">Session active</span></td></tr>
        </tbody>
      </table>
    </div>
  </div>
  <div class="btn-row">
    <a class="btn danger" href="q26.php?logout=1">Logout (destroy session &amp; cookie)</a>
    <button class="btn ghost" onclick="location.reload()">Refresh Page</button>
  </div>
<?php else: ?>
  <div class="two-col even">
    <div class="mini-card">
      <h3>Login Form</h3>
      <?php if ($error): ?><div class="alert error" style="margin-top:0"><?= e($error) ?></div><?php endif; ?>
      <form method="post" class="stack">
        <input type="hidden" name="login" value="1">
        <div>
          <label for="username" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Username</label>
          <input type="text" id="username" name="username" value="<?= e($username) ?>">
        </div>
        <div>
          <label for="password" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Password</label>
          <input type="password" id="password" name="password" value="<?= e($password) ?>">
        </div>
        <button type="submit" class="btn primary">Login &amp; Start Session</button>
      </form>
      <div class="note" style="margin-top:12px">Demo credentials: <span class="mono">student / Student@123</span></div>
    </div>
    <div class="mini-card">
      <h3>How it works</h3>
      <div class="stack small-muted">
        <div><strong>Session:</strong> <span class="mono">$_SESSION['username']</span> and login time are stored on the server after successful login.</div>
        <div><strong>Cookie:</strong> <span class="mono">setcookie('remember_user', ...)</span> stores the username in the browser for 1 hour.</div>
        <div><strong>Logout:</strong> clears <span class="mono">$_SESSION</span>, expires the cookie and destroys the session.</div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(26, 'Session and Cookie Login');
