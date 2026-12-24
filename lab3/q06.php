<?php
require_once __DIR__ . '/common.php';

class User6
{
    protected string $name;
    protected string $surname;
    protected string $username;
    protected bool $is_admin = false;

    public function __construct(string $name, string $surname, string $username)
    {
        $this->name = $name;
        $this->surname = $surname;
        $this->username = $username;
    }

    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public function printFullName(): string
    {
        $full = $this->name . ' ' . $this->surname;
        if ($this->is_admin) {
            $full .= ' (admin)';
        }
        return $full;
    }
}

class AdminUser extends User6
{
    public function __construct(string $name, string $surname, string $username)
    {
        parent::__construct($name, $surname, $username);
        $this->is_admin = true;
    }
}

class Customer extends User6
{
    private string $city = '';
    private string $state = '';
    private string $country = '';

    public function __construct(string $name, string $surname, string $username)
    {
        parent::__construct($name, $surname, $username);
    }

    public function setCity(string $city): void { $this->city = $city; }
    public function getCity(): string { return $this->city; }
    public function setState(string $state): void { $this->state = $state; }
    public function getState(): string { return $this->state; }
    public function setCountry(string $country): void { $this->country = $country; }
    public function getCountry(): string { return $this->country; }

    public function location(): string
    {
        return "{$this->city}, {$this->state}, {$this->country}";
    }
}

$user = new User6('Rupesh', 'Karki', 'rupesh');
$admin = new AdminUser('Admin', 'User', 'admin');
$customer = new Customer('Sita', 'Sharma', 'sita');
$customer->setCity('Kathmandu');
$customer->setState('Bagmati');
$customer->setCountry('Nepal');

page_start(6, 'User, AdminUser & Customer Classes', <<<'HTML'
Create 3 classes – <strong>User, AdminUser, Customer</strong>.<br>
<strong>User:</strong> protected <span class="mono">$name, $surname, $username</span> set in constructor; protected <span class="mono">$is_admin = false</span>; a method to check if user is admin; a method that prints the user’s full name (adds <span class="mono">(admin)</span> at the end if admin).<br>
<strong>Customer</strong> extends User: private <span class="mono">$city, $state, $country</span> with setters/getters; constructor same parameters as parent; <span class="mono">location()</span> returns <span class="mono">'$city, $state, $country'</span>.<br>
<strong>AdminUser</strong> extends User: same constructor parameters; sets <span class="mono">$is_admin = true</span>. Create objects from each class; print full name and <span class="mono">is_admin</span> for each, and location for Customer only.
HTML);
demo_start();
?>
<div class="table-wrap" style="margin-top:0">
  <table class="data compact-table">
    <thead><tr><th>Object</th><th>Class</th><th>Full Name</th><th>is_admin</th><th>Location</th></tr></thead>
    <tbody>
      <tr>
        <td>User</td>
        <td class="mono">User</td>
        <td style="font-weight:700"><?= e($user->printFullName()) ?></td>
        <td><span class="badge <?= $user->isAdmin() ? 'ok' : 'bad' ?>"><?= $user->isAdmin() ? 'true' : 'false' ?></span></td>
        <td class="muted">—</td>
      </tr>
      <tr>
        <td>AdminUser</td>
        <td class="mono">AdminUser</td>
        <td style="font-weight:700"><?= e($admin->printFullName()) ?></td>
        <td><span class="badge <?= $admin->isAdmin() ? 'ok' : 'bad' ?>"><?= $admin->isAdmin() ? 'true' : 'false' ?></span></td>
        <td class="muted">—</td>
      </tr>
      <tr>
        <td>Customer</td>
        <td class="mono">Customer</td>
        <td style="font-weight:700"><?= e($customer->printFullName()) ?></td>
        <td><span class="badge <?= $customer->isAdmin() ? 'ok' : 'bad' ?>"><?= $customer->isAdmin() ? 'true' : 'false' ?></span></td>
        <td><?= e($customer->location()) ?></td>
      </tr>
    </tbody>
  </table>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e(
    "User       : " . $user->printFullName() . " | is_admin = " . ($user->isAdmin() ? 'true' : 'false') . "\n" .
    "AdminUser  : " . $admin->printFullName() . " | is_admin = " . ($admin->isAdmin() ? 'true' : 'false') . "\n" .
    "Customer   : " . $customer->printFullName() . " | is_admin = " . ($customer->isAdmin() ? 'true' : 'false') . "\n" .
    "Customer location: " . $customer->location()
  ) ?></pre>
</div>
<?php
demo_end();
page_end(6, 'User, AdminUser & Customer Classes');
