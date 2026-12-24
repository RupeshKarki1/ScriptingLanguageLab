<?php
require_once __DIR__ . '/common.php';
page_start(19, 'Blog Website Using WordPress', <<<'HTML'
Create a <strong>blog website</strong> using WordPress or Joomla.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>BCA Tech Blog · WordPress</h3>
    <p style="margin:0 0 10px">A complete blog website created with <strong>WordPress</strong> running locally on XAMPP:</p>
    <div class="stack small-muted">
      <div><strong>CMS:</strong> WordPress 7.2</div>
      <div><strong>Theme:</strong> Twenty Twenty-One</div>
      <div><strong>Database:</strong> MySQL · <span class="mono">wordpress_lab3</span></div>
      <div><strong>Posts:</strong> 4 published posts with categories and featured images</div>
      <div><strong>Pages:</strong> About, Courses, Contact</div>
      <div><strong>Menu:</strong> Main Menu (Home, About, Courses, Contact)</div>
      <div><strong>Site URL:</strong> <a href="wordpress/" target="_blank">http://localhost:8000/lab3/wordpress/</a></div>
    </div>
    <div class="btn-row">
      <a class="btn primary" href="wordpress/" target="_blank">Open Blog Website →</a>
      <a class="btn ghost" href="wordpress/wp-admin/" target="_blank">WordPress Admin</a>
    </div>
  </div>
  <div class="mini-card">
    <h3>Blog Features</h3>
    <table class="data compact-table">
      <tbody>
        <tr><th style="width:42%">Blog home</th><td>Latest posts with featured images and excerpts</td></tr>
        <tr><th>Categories</th><td>Technology · Programming · College Life</td></tr>
        <tr><th>Pages</th><td>About · Courses · Contact</td></tr>
        <tr><th>Navigation</th><td>Primary menu in header</td></tr>
        <tr><th>Custom styling</th><td>Custom header spacing and compact featured images</td></tr>
        <tr><th>Setup files</th><td class="mono">lab3/wordpress-setup/</td></tr>
      </tbody>
    </table>
    <div class="note">The WordPress core folder <span class="mono">lab3/wordpress/</span> is kept locally (ignored by Git); the setup script, database export and screenshots are committed in the repository.</div>
  </div>
</div>
<div class="output">
  <h3>Blog Home Preview</h3>
  <img src="cms-assets/wp_front.png" alt="BCA Tech Blog home page" style="display:block;max-width:100%;border-radius:10px;border:1px solid var(--line)">
</div>
<?php
demo_end();
page_end(19, 'Blog Website Using WordPress');
