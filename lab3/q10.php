<?php
require_once __DIR__ . '/common.php';
page_start(10, 'AJAX Login with jQuery & PHP', <<<'HTML'
Create a form asking users to enter userid and password. On submit, the page should submit the data to a backend page written in PHP (use AJAX). Note that you are submitting the form using jQuery so the page should not reload or redirect. If submitted data is valid then the login form should show a welcome message by hiding the input boxes, otherwise it should ask the user to try again.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card" id="loginBox">
    <h3>AJAX Login Form</h3>
    <form id="ajaxLoginForm" class="stack">
      <div>
        <label for="userid" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">User ID</label>
        <input type="text" id="userid" name="userid" value="admin" autocomplete="off">
      </div>
      <div>
        <label for="password" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Password</label>
        <input type="password" id="password" name="password" value="Admin@123">
      </div>
      <button type="submit" class="btn primary" id="loginBtn">Login (AJAX)</button>
    </form>
    <div id="loginMessage" class="alert hidden"></div>
    <div class="note" style="margin-top:12px">Demo credentials: <span class="mono">admin / Admin@123</span> or <span class="mono">student / Student@123</span> · Backend: <span class="mono">ajax_login.php</span></div>
  </div>

  <div class="mini-card">
    <h3>AJAX Response</h3>
    <div id="welcomeBox" class="alert success hidden" style="margin-top:0"></div>
    <div id="responseLog" class="log"><div class="line">Waiting for login submission...</div></div>
    <div class="note">The form is submitted with jQuery <span class="mono">$.ajax()</span> to <span class="mono">ajax_login.php</span>; the page does not reload or redirect. On success the input boxes are hidden and a welcome message is shown. On failure the form stays visible with a “try again” message.</div>
  </div>
</div>

<script src="js/jquery.min.js"></script>
<script>
$(function () {
  let requestCount = 0;

  function log(msg) {
    $('#responseLog').prepend($('<div class="line"></div>').text(msg));
  }

  $('#ajaxLoginForm').on('submit', function (event) {
    event.preventDefault();
    requestCount++;
    const userid = $('#userid').val().trim();
    const password = $('#password').val();
    $('#loginMessage').addClass('hidden').removeClass('success error').text('');

    log('#' + requestCount + ' $.ajax POST → ajax_login.php { userid: "' + userid + '" }');

    $.ajax({
      url: 'ajax_login.php',
      method: 'POST',
      dataType: 'json',
      data: { userid: userid, password: password },
      success: function (response) {
        if (response.success) {
          log('Response: success = true → ' + response.message);
          $('#loginBox').hide();                       // hide input boxes
          $('#loginBox').parent().css('grid-template-columns', '1fr');
          $('#welcomeBox').removeClass('hidden').text('✓ ' + response.message);
        } else {
          log('Response: success = false → ' + response.message);
          $('#loginMessage').removeClass('hidden').addClass('alert error')
              .text('✗ ' + response.message + ' Please try again.');
          $('#password').val('').trigger('focus');
        }
      },
      error: function () {
        log('AJAX request failed.');
        $('#loginMessage').removeClass('hidden').addClass('alert error')
            .text('Request failed. Please try again.');
      }
    });
  });
});
</script>
<?php
demo_end();
page_end(10, 'AJAX Login with jQuery & PHP');
