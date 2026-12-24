<?php
require_once __DIR__ . '/common.php';
page_start(16, 'CMS Report · WordPress & Joomla Installation', <<<'HTML'
Prepare a report that shows the steps of installation of <strong>WordPress</strong> and <strong>Joomla CMS</strong>. <span class="muted">(Print-ready report)</span>
HTML, 'page-wide report-page');
?>
<style>
  .report-body { line-height: 1.6; font-size: 14px; }
  .report-body h2 { margin: 18px 0 8px; font-size: 20px; color: var(--brand); border-bottom: 2px solid #dbe4f5; padding-bottom: 4px; }
  .report-body h3 { margin: 14px 0 6px; font-size: 15px; color: #1f2937; }
  .steps { margin: 8px 0 0; padding-left: 0; list-style: none; counter-reset: step; display: grid; gap: 7px; }
  .steps li { position: relative; padding: 8px 12px 8px 42px; background: #f8fafd; border: 1px solid var(--line); border-radius: 9px; }
  .steps li::before { counter-increment: step; content: counter(step); position: absolute; left: 10px; top: 8px; width: 22px; height: 22px; display: grid; place-items: center; background: var(--brand); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 800; }
  .code-line { font-family: "Cascadia Code", Consolas, monospace; background: #eef2ff; padding: 1px 6px; border-radius: 5px; font-size: 12.5px; }
  .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .report-figure { margin: 10px 0 0; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; background: #fff; }
  .report-figure img { display: block; width: 100%; height: auto; }
  .report-figure figcaption { padding: 6px 10px; font-size: 11.5px; color: var(--muted); background: #f8fafd; }
  .print-btn { margin-bottom: 10px; }
  @media print {
    .topbar, .footer, .print-btn, .no-print { display: none !important; }
    body { background: #fff !important; }
    .page { max-width: none; padding: 0; gap: 8px; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .question-card { border-left: 0; background: #fff !important; padding: 0 0 8px; border-bottom: 2px solid #3152c9; margin-bottom: 8px; }
    .report-body h2 { break-after: avoid; }
    .steps li { break-inside: avoid; background: #fff; }
    .report-figure { break-inside: avoid; }
  }
</style>

<div class="card demo report-body">
  <button type="button" class="btn primary print-btn no-print" onclick="window.print()">🖨 Print this report</button>

  <h2>1. Introduction</h2>
  <p><strong>WordPress</strong> and <strong>Joomla</strong> are two popular open-source Content Management Systems (CMS) used to build and manage websites and blogs. Both are written in PHP and store their content in a MySQL/MariaDB database.</p>
  <table class="data compact-table">
    <thead><tr><th>Requirement</th><th>WordPress</th><th>Joomla</th></tr></thead>
    <tbody>
      <tr><td>Server software</td><td>Apache / Nginx (XAMPP Apache)</td><td>Apache / Nginx (XAMPP Apache)</td></tr>
      <tr><td>Programming language</td><td>PHP 7.4 or higher (8.x recommended)</td><td>PHP 8.1 or higher (Joomla 5)</td></tr>
      <tr><td>Database</td><td>MySQL 5.7+ or MariaDB 10.4+</td><td>MySQL 8+ / MariaDB 10.4+</td></tr>
      <tr><td>Download</td><td>wordpress.org/download</td><td>joomla.org/download</td></tr>
      <tr><td>Admin panel URL</td><td>/wp-admin</td><td>/administrator</td></tr>
    </tbody>
  </table>

  <h2>2. Steps to Install WordPress (Localhost / XAMPP)</h2>
  <ol class="steps">
    <li>Start <strong>Apache</strong> and <strong>MySQL</strong> from the XAMPP Control Panel.</li>
    <li>Download the latest WordPress ZIP from <span class="code-line">https://wordpress.org/latest.zip</span>.</li>
    <li>Extract the ZIP inside the web root, for example <span class="code-line">C:\xampp\htdocs\wordpress</span>.</li>
    <li>Open <span class="code-line">http://localhost/phpmyadmin</span> and create a new database named <span class="code-line">wordpress_db</span> with collation <span class="code-line">utf8mb4_unicode_ci</span>.</li>
    <li>Copy <span class="code-line">wp-config-sample.php</span> to <span class="code-line">wp-config.php</span> in the WordPress folder.</li>
    <li>Edit <span class="code-line">wp-config.php</span> and set database details: <span class="code-line">DB_NAME = wordpress_db</span>, <span class="code-line">DB_USER = root</span>, <span class="code-line">DB_PASSWORD = (empty for XAMPP)</span>, <span class="code-line">DB_HOST = localhost</span>.</li>
    <li>Open <span class="code-line">http://localhost/wordpress/wp-admin/install.php</span> in a browser.</li>
    <li>Choose the site language (for example <strong>English (United States)</strong>) and click <strong>Continue</strong>.</li>
    <li>Fill the installation form: <strong>Site Title</strong> (e.g. BCA Tech Blog), <strong>Username</strong>, <strong>Password</strong> and <strong>Email</strong>. Click <strong>Install WordPress</strong>.</li>
    <li>After the success screen, click <strong>Log In</strong> and sign in at <span class="code-line">http://localhost/wordpress/wp-login.php</span>.</li>
    <li>From <strong>Settings → General</strong> set the site title and tagline; from <strong>Settings → Permalinks</strong> choose a URL structure (Post name or Plain).</li>
    <li>Open <span class="code-line">http://localhost/wordpress/</span> to view the installed website.</li>
  </ol>
  <figure class="report-figure" style="max-width:760px">
    <img src="cms-assets/wp_dashboard.png" alt="WordPress admin dashboard after installation">
    <figcaption>Figure 1: WordPress admin dashboard after successful installation (local XAMPP installation used for this lab).</figcaption>
  </figure>

  <h2>3. Steps to Install Joomla (Localhost / XAMPP)</h2>
  <ol class="steps">
    <li>Start <strong>Apache</strong> and <strong>MySQL</strong> from the XAMPP Control Panel.</li>
    <li>Download the latest Joomla ZIP package from <span class="code-line">https://downloads.joomla.org/</span>.</li>
    <li>Extract the package into the web root, for example <span class="code-line">C:\xampp\htdocs\joomla</span>.</li>
    <li>Open <span class="code-line">http://localhost/phpmyadmin</span> and create an empty database named <span class="code-line">joomla_db</span> with collation <span class="code-line">utf8mb4_unicode_ci</span>.</li>
    <li>Open <span class="code-line">http://localhost/joomla</span> in a browser. The Joomla Installation wizard starts.</li>
    <li><strong>Main Configuration:</strong> enter the site name, administrator email, admin username and password, and optionally mark the site offline.</li>
    <li><strong>Database Configuration:</strong> select <strong>MySQLi</strong> as database type, host <span class="code-line">localhost</span>, database name <span class="code-line">joomla_db</span>, username <span class="code-line">root</span>, empty password, and a table prefix (e.g. <span class="code-line">jos_</span>). Click <strong>Next</strong>.</li>
    <li><strong>Overview:</strong> check that all server requirements are satisfied (PHP version, database connection, writable folders).</li>
    <li>Click <strong>Install</strong> and wait until the installation completes successfully.</li>
    <li>On the final screen, click <strong>Remove installation folder</strong> (or manually delete the <span class="code-line">installation</span> directory from the Joomla folder) for security.</li>
    <li>Click <strong>Administrator</strong> and log in at <span class="code-line">http://localhost/joomla/administrator</span>.</li>
    <li>Open <span class="code-line">http://localhost/joomla/</span> to view the Joomla website.</li>
  </ol>

  <h2>4. Conclusion</h2>
  <p>WordPress installation is completed through the simple five-minute web installer after creating <span class="code-line">wp-config.php</span>. Joomla uses a multi-step browser installation wizard that collects main configuration, database details and requirements overview before installing tables. Both CMS applications require Apache, PHP and MySQL to be running.</p>
</div>
<?php
page_end(16, 'CMS Report · WordPress & Joomla Installation');
