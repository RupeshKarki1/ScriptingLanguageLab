<?php
require_once __DIR__ . '/common.php';
page_start(9, 'jQuery Registration Form Validation', <<<'HTML'
Create a web page that has a registration form and validate it according to following rules using jQuery:<br>
<strong>Fields:</strong> Name, Address, Username, Email, Password, Website, Phone, Gender (Radio), Course (Dropdown).<br>
<strong>b.</strong> Name: not empty and no numbers. &nbsp;
<strong>c.</strong> Username: not empty, no spaces/special characters except underscore (_). &nbsp;
<strong>d.</strong> Phone: not empty, digits only, starts with 98/97/96.<br>
<strong>e.</strong> Gender: not empty. &nbsp;
<strong>f.</strong> Address: not empty. &nbsp;
<strong>g.</strong> Email: not empty and includes “@”. &nbsp;
<strong>h.</strong> Password: not empty, at least 8 characters with at least one digit, uppercase, lowercase and special character. &nbsp;
<strong>i.</strong> Course: selected from dropdown.
HTML, 'page-wide');
demo_start();
?>
<style>
  .jq-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px 16px; }
  .jq-grid .full { grid-column: 1 / -1; }
  .jq-grid label { font-size: 12px; font-weight: 700; color: var(--muted); display: block; margin-bottom: 4px; }
  .jq-grid .error-msg { color: var(--bad); font-size: 12px; font-weight: 600; min-height: 15px; }
  .jq-grid .invalid input, .jq-grid .invalid select { border-color: #ef4444; background: #fff7f7; }
  .jq-grid .valid input, .jq-grid .valid select { border-color: #86efac; }
  .jq-grid .invalid .radio-row { outline: 1px solid #ef4444; border-radius: 8px; }
</style>

<form id="jqRegForm" novalidate>
  <div class="jq-grid">
    <div class="field" id="f-name">
      <label for="name">Name *</label>
      <input type="text" id="name" name="name" value="Rupesh Karki">
      <div class="error-msg" id="e-name"></div>
    </div>
    <div class="field" id="f-username">
      <label for="username">Username *</label>
      <input type="text" id="username" name="username" value="rupesh_123">
      <div class="error-msg" id="e-username"></div>
    </div>
    <div class="field" id="f-email">
      <label for="email">Email *</label>
      <input type="text" id="email" name="email" value="rupesh@example.com">
      <div class="error-msg" id="e-email"></div>
    </div>
    <div class="field full" id="f-address">
      <label for="address">Address *</label>
      <input type="text" id="address" name="address" value="Kathmandu, Nepal">
      <div class="error-msg" id="e-address"></div>
    </div>
    <div class="field" id="f-password">
      <label for="password">Password *</label>
      <input type="text" id="password" name="password" value="Pass@1234">
      <div class="error-msg" id="e-password"></div>
    </div>
    <div class="field" id="f-website">
      <label for="website">Website <span class="muted">(optional)</span></label>
      <input type="text" id="website" name="website" value="https://example.com">
      <div class="error-msg" id="e-website"></div>
    </div>
    <div class="field" id="f-phone">
      <label for="phone">Phone *</label>
      <input type="text" id="phone" name="phone" value="9812345678">
      <div class="error-msg" id="e-phone"></div>
    </div>
    <div class="field" id="f-gender">
      <label>Gender *</label>
      <div class="radio-row" style="padding:7px 0">
        <label><input type="radio" name="gender" value="Male" checked> Male</label>
        <label><input type="radio" name="gender" value="Female"> Female</label>
        <label><input type="radio" name="gender" value="Other"> Other</label>
      </div>
      <div class="error-msg" id="e-gender"></div>
    </div>
    <div class="field" id="f-course">
      <label for="course">Course *</label>
      <select id="course" name="course">
        <option value="">-- Select Course --</option>
        <option value="BCA" selected>BCA</option>
        <option value="BCS">BCS</option>
        <option value="BIT">BIT</option>
        <option value="BSc CSIT">BSc CSIT</option>
        <option value="BIM">BIM</option>
      </select>
      <div class="error-msg" id="e-course"></div>
    </div>
    <div class="field" style="align-content:end">
      <div class="actions">
        <button type="submit" class="btn primary" id="validateBtn">Validate Form</button>
        <button type="button" class="btn ghost" id="invalidBtn">Load Invalid Sample</button>
        <button type="button" class="btn ghost" id="validBtn">Load Valid Sample</button>
      </div>
    </div>
  </div>
</form>
<div id="jqMessage" class="alert hidden"></div>

<div class="output">
  <h3>jQuery Validation Log</h3>
  <div class="log" id="jqLog"><div class="line">Form ready. Validation runs on submit using jQuery.</div></div>
</div>

<script src="js/jquery.min.js"></script>
<script>
$(function () {
  const fields = ['name', 'username', 'address', 'email', 'password', 'website', 'phone', 'gender', 'course'];
  const courseList = ['BCA', 'BCS', 'BIT', 'BSc CSIT', 'BIM'];
  let attempted = false;

  function log(msg) {
    $('#jqLog').prepend($('<div class="line"></div>').text(msg));
  }

  function setError(field, message) {
    const $wrap = $('#f-' + field);
    $wrap.removeClass('valid invalid');
    $('#e-' + field).text('');
    if (message) {
      $wrap.addClass('invalid');
      $('#e-' + field).text(message);
    } else {
      $wrap.addClass('valid');
    }
  }

  function validate() {
    const v = {};
    fields.forEach(function (f) {
      if (f === 'gender') v.gender = $('input[name="gender"]:checked').val() || '';
      else v[f] = $('#' + f).val().trim();
    });
    const password = $('#password').val();
    const errors = {};

    // b. Name: not empty and no numbers
    if (v.name === '') errors.name = 'Name is required.';
    else if (/[0-9]/.test(v.name)) errors.name = 'Name must not contain numbers.';

    // c. Username: letters, numbers and underscore only
    if (v.username === '') errors.username = 'Username is required.';
    else if (!/^[A-Za-z0-9_]+$/.test(v.username)) errors.username = 'No spaces or special characters allowed except underscore (_).';

    // d. Phone: digits only and starts with 98/97/96
    if (v.phone === '') errors.phone = 'Phone is required.';
    else if (!/^[0-9]+$/.test(v.phone)) errors.phone = 'Phone must contain digits only.';
    else if (!/^(98|97|96)/.test(v.phone)) errors.phone = 'Phone must start with 98, 97 or 96.';

    // e. Gender: not empty
    if (v.gender === '') errors.gender = 'Please select a gender.';

    // f. Address: not empty
    if (v.address === '') errors.address = 'Address is required.';

    // g. Email: not empty and includes @
    if (v.email === '') errors.email = 'Email is required.';
    else if (v.email.indexOf('@') === -1) errors.email = 'Email must include the @ symbol.';

    // h. Password: 8+ chars, digit, uppercase, lowercase, special character
    if (password === '') errors.password = 'Password is required.';
    else if (password.length < 8 || !/[0-9]/.test(password) || !/[A-Z]/.test(password) ||
             !/[a-z]/.test(password) || !/[^A-Za-z0-9]/.test(password)) {
      errors.password = 'Password needs 8+ characters with digit, uppercase, lowercase and special character.';
    }

    // i. Course: selected from dropdown
    if (v.course === '' || courseList.indexOf(v.course) === -1) errors.course = 'Please select a course.';

    fields.forEach(function (field) {
      setError(field, errors[field] || '');
    });

    const $msg = $('#jqMessage');
    const count = Object.keys(errors).length;
    if (count > 0) {
      $msg.removeClass('hidden success').addClass('alert error')
          .text('Validation failed: please fix the ' + count + ' highlighted field(s).');
      log('Validation failed — ' + count + ' error(s) found.');
      return false;
    }
    $msg.removeClass('hidden error').addClass('alert success')
        .text('✓ Form validated successfully! All fields meet the validation rules.');
    log('Validation passed — all fields are valid.');
    return true;
  }

  function fillValid() {
    $('#name').val('Rupesh Karki');
    $('#username').val('rupesh_123');
    $('#address').val('Kathmandu, Nepal');
    $('#email').val('rupesh@example.com');
    $('#password').val('Pass@1234');
    $('#website').val('https://example.com');
    $('#phone').val('9812345678');
    $('input[name="gender"][value="Male"]').prop('checked', true);
    $('#course').val('BCA');
    fields.forEach(function (f) { setError(f, ''); $('#f-' + f).removeClass('valid invalid'); });
    $('#jqMessage').addClass('hidden').removeClass('success error').text('');
    attempted = false;
  }

  function fillInvalid() {
    $('#name').val('Rupesh 123');
    $('#username').val('rupesh karki!');
    $('#address').val('');
    $('#email').val('rupesh.example.com');
    $('#password').val('pass1234');
    $('#website').val('https://example.com');
    $('#phone').val('9123456780');
    $('input[name="gender"]').prop('checked', false);
    $('#course').val('');
    attempted = true;
    validate();
  }

  $('#jqRegForm').on('submit', function (e) {
    e.preventDefault();
    attempted = true;
    validate();
  });
  $('#jqRegForm').on('input change', function () {
    if (attempted) validate();
  });
  $('#validBtn').on('click', fillValid);
  $('#invalidBtn').on('click', fillInvalid);
});
</script>
<?php
demo_end();
page_end(9, 'jQuery Registration Form Validation');
