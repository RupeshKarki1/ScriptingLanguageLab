<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$pdo = db3();
$users = $pdo->query('SELECT id, name, username, email FROM users ORDER BY id ASC')->fetchAll();

page_start(13, 'AJAX Username Availability (XMLHttpRequest)', <<<'HTML'
Create a webpage that asks username for password reset. When the user types a username, the page must display whether the username is available or not from the database table, using AJAX with the <span class="mono">XMLHttpRequest</span> object.
HTML, 'page-wide');
demo_start();
?>
<div class="two-col" style="grid-template-columns:minmax(0,1fr) minmax(0,1.2fr)">
  <div class="mini-card">
    <h3>Check Username for Password Reset</h3>
    <div class="field">
      <label for="username">Enter username</label>
      <input type="text" id="username" value="new_user_2026" autocomplete="off" placeholder="Type a username...">
    </div>
    <div class="btn-row" style="margin-top:10px">
      <button type="button" class="btn ghost" data-sample="rupesh_karki">Try existing: rupesh_karki</button>
      <button type="button" class="btn ghost" data-sample="new_user_2026">Try new: new_user_2026</button>
    </div>
    <div id="usernameResult" class="alert hidden" style="margin-top:14px"></div>
    <pre class="result-pre" id="xhrLog" style="margin-top:10px;font-size:12px;color:var(--muted)">XMLHttpRequest log will appear here.</pre>
  </div>

  <div class="mini-card">
    <h3>Users in MySQL database (scripting_lab3.users)</h3>
    <div class="table-wrap" style="margin-top:0">
      <table class="data compact-table">
        <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= e($u['id']) ?></td>
              <td><?= e($u['name']) ?></td>
              <td class="mono" style="font-weight:700"><?= e($u['username']) ?></td>
              <td><?= e($u['email']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="note">AJAX endpoint: <span class="mono">check_username.php?username=...</span> uses a MySQL <span class="mono">SELECT</span> query on the <span class="mono">users</span> table and returns JSON. The browser sends the request with a raw <span class="mono">XMLHttpRequest</span> object.</div>
  </div>
</div>

<script>
(function () {
  var input = document.getElementById('username');
  var result = document.getElementById('usernameResult');
  var log = document.getElementById('xhrLog');
  var timer = null;
  var xhr = null;

  function checkUsername(username) {
    if (xhr && xhr.readyState !== 4) {
      xhr.abort();
    }
    if (username === '') {
      result.className = 'alert warn hidden';
      result.textContent = '';
      log.textContent = 'Please type a username.';
      return;
    }

    xhr = new XMLHttpRequest();
    var url = 'check_username.php?username=' + encodeURIComponent(username);
    xhr.open('GET', url, true);
    log.textContent = 'XMLHttpRequest → GET ' + url + ' (readyState ' + xhr.readyState + ')';

    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4) {
        if (xhr.status === 200) {
          try {
            var data = JSON.parse(xhr.responseText);
            if (data.available) {
              result.className = 'alert success';
              result.textContent = '✓ ' + data.message;
            } else {
              result.className = 'alert error';
              result.textContent = '✗ ' + data.message;
            }
            log.textContent = 'XMLHttpRequest DONE (readyState 4, status 200)\nURL: ' + url + '\nResponse: ' + xhr.responseText;
          } catch (err) {
            result.className = 'alert error';
            result.textContent = 'Invalid response from server.';
            log.textContent = 'Response parse error: ' + err.message;
          }
        } else {
          result.className = 'alert error';
          result.textContent = 'Request failed with status ' + xhr.status;
        }
      }
    };
    xhr.send();
  }

  input.addEventListener('input', function () {
    clearTimeout(timer);
    var value = input.value.trim();
    timer = setTimeout(function () { checkUsername(value); }, 250);
  });

  document.querySelectorAll('[data-sample]').forEach(function (button) {
    button.addEventListener('click', function () {
      input.value = button.getAttribute('data-sample');
      clearTimeout(timer);
      checkUsername(input.value.trim());
    });
  });

  // Initial check for the default value
  checkUsername(input.value.trim());
})();
</script>
<?php
demo_end();
page_end(13, 'AJAX Username Availability (XMLHttpRequest)');
