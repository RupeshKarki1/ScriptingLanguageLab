<?php
require_once __DIR__ . '/common.php';
page_start(18, 'CMS Report · Create and Manage Menus (WordPress & Joomla)', <<<'HTML'
Prepare a report that shows the steps to create and manage menus in <strong>WordPress</strong> and <strong>Joomla CMS</strong>. <span class="muted">(Print-ready report)</span>
HTML, 'page-wide report-page');
?>
<style>
  .report-body { line-height: 1.6; font-size: 14px; }
  .report-body h2 { margin: 18px 0 8px; font-size: 20px; color: var(--brand); border-bottom: 2px solid #dbe4f5; padding-bottom: 4px; }
  .steps { margin: 8px 0 0; padding-left: 0; list-style: none; counter-reset: step; display: grid; gap: 7px; }
  .steps li { position: relative; padding: 8px 12px 8px 42px; background: #f8fafd; border: 1px solid var(--line); border-radius: 9px; }
  .steps li::before { counter-increment: step; content: counter(step); position: absolute; left: 10px; top: 8px; width: 22px; height: 22px; display: grid; place-items: center; background: var(--brand); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 800; }
  .code-line { font-family: "Cascadia Code", Consolas, monospace; background: #eef2ff; padding: 1px 6px; border-radius: 5px; font-size: 12.5px; }
  .report-figure { margin: 8px 0 0; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; background: #fff; max-width: 820px; }
  .report-figure img { display: block; width: 100%; height: auto; }
  .report-figure figcaption { padding: 5px 9px; font-size: 11.5px; color: var(--muted); background: #f8fafd; }
  @media print {
    .topbar, .footer, .print-btn, .no-print { display: none !important; }
    body { background: #fff !important; }
    .page { max-width: none; padding: 0; gap: 8px; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .question-card { border-left: 0; background: #fff !important; padding: 0 0 8px; border-bottom: 2px solid #3152c9; margin-bottom: 8px; }
    .report-body h2 { break-after: avoid; }
    .steps li, .report-figure { break-inside: avoid; background: #fff; }
  }
</style>

<div class="card demo report-body">
  <button type="button" class="btn primary print-btn no-print" onclick="window.print()">🖨 Print this report</button>

  <h2>1. WordPress — Create and Manage Menus</h2>
  <ol class="steps">
    <li>Log in to WordPress admin and go to <strong>Appearance → Menus</strong>.</li>
    <li>Enter a <strong>Menu Name</strong> (e.g. “Main Menu”) and click <strong>Create Menu</strong>.</li>
    <li>From the left panel, expand <strong>Pages</strong>, <strong>Posts</strong>, <strong>Categories</strong> or <strong>Custom Links</strong> and tick the items to add (e.g. Home, About, Courses, Contact).</li>
    <li>Click <strong>Add to Menu</strong>. The selected items appear in the <strong>Menu Structure</strong> panel.</li>
    <li>Drag and drop items to change their order, or create sub-items by dropping them slightly to the right under a parent item.</li>
    <li>Click an item to edit its navigation label, title attribute, target or CSS classes; click <strong>Remove</strong> to delete an item.</li>
    <li>Under <strong>Menu Settings → Display location</strong>, tick <strong>Primary menu</strong> (and/or Footer menu).</li>
    <li>Click <strong>Save Menu</strong> and open the website to verify the menu.</li>
    <li>To manage menus later, use <strong>Appearance → Menus → Manage Locations</strong> to assign menus to theme locations, or delete a menu from the menu selector at the top.</li>
    <li>Note: in block themes (e.g. Twenty Twenty-Four), menus are managed with the <strong>Navigation block</strong> inside the Site Editor (<strong>Appearance → Editor → Navigation</strong>).</li>
  </ol>
  <figure class="report-figure">
    <img src="cms-assets/wp_menus.png" alt="WordPress Menus screen">
    <figcaption>Figure 1: WordPress Appearance → Menus screen showing the “Main Menu” with Home, About, Courses and Contact assigned to Primary and Secondary menu locations.</figcaption>
  </figure>

  <h2>2. Joomla — Create and Manage Menus</h2>
  <h3>2.1 Create a New Menu</h3>
  <ol class="steps">
    <li>Log in to the Joomla administrator panel and go to <strong>Menus → Manage</strong> (or <strong>Menus → Main Menu</strong>).</li>
    <li>Click <strong>New</strong> to create a new menu.</li>
    <li>Enter the <strong>Title</strong> (e.g. “Top Menu”), a unique <strong>Menu Type</strong> name (e.g. <span class="code-line">topmenu</span>), a description and click <strong>Save &amp; Close</strong>.</li>
    <li>Joomla automatically creates a associated <strong>mod_menu</strong> module. Open <strong>Content → Site Modules</strong> (or Extensions → Modules), publish the module and assign it to a template position such as <strong>menu</strong>.</li>
  </ol>

  <h3>2.2 Add and Manage Menu Items</h3>
  <ol class="steps">
    <li>Go to <strong>Menus → [Menu Name] → New</strong> (e.g. Menus → Main Menu → New).</li>
    <li>Choose a <strong>Menu Item Type</strong>: <em>Single Article</em>, <em>Category Blog</em>, <em>Category List</em>, <em>List All Categories</em>, <em>Featured Articles</em>, or <em>System Links → URL / Heading / Separator</em>.</li>
    <li>Enter the <strong>Menu Title</strong> and optional <strong>Alias</strong>.</li>
    <li>In the right panel choose the <strong>Menu</strong> (Main Menu), <strong>Parent Item</strong> (for dropdowns), <strong>Ordering</strong> and <strong>Status</strong> (Published).</li>
    <li>Set <strong>Link Type</strong> / target window options on the <strong>Link Type</strong> tab if required.</li>
    <li>On the <strong>Page Display</strong> tab choose the template style and browser page title.</li>
    <li>Click <strong>Save &amp; Close</strong>. The item appears in <strong>Menus → Main Menu</strong> list.</li>
    <li>Drag the ordering handle or edit <strong>Ordering</strong> to change the position; use the checkboxes and <strong>Unpublish</strong>, <strong>Trash</strong> or <strong>Rebuild</strong> to manage items.</li>
    <li>To change where the menu appears on the site, open <strong>Content → Site Modules → Main Menu</strong>, change <strong>Position</strong>, <strong>Menu Assignment</strong>, <strong>Ordering</strong> and <strong>Status</strong>, then click <strong>Save</strong>.</li>
    <li>Open the Joomla front end to verify the menu and dropdown items.</li>
  </ol>

  <h2>3. Comparison Table</h2>
  <table class="data compact-table">
    <thead><tr><th>Task</th><th>WordPress</th><th>Joomla</th></tr></thead>
    <tbody>
      <tr><td>Menu management screen</td><td>Appearance → Menus / Site Editor Navigation block</td><td>Menus → Manage / Menus → Main Menu</td></tr>
      <tr><td>Add item</td><td>Select pages/posts/custom links → Add to Menu</td><td>Menus → [Menu] → New → choose Menu Item Type</td></tr>
      <tr><td>Sub-menu</td><td>Drag item to the right under parent</td><td>Set Parent Item for the menu item</td></tr>
      <tr><td>Display location</td><td>Menu Settings → Display location</td><td>Site Modules → Menu module → Position</td></tr>
      <tr><td>Remove/reorder</td><td>Remove link; drag and drop order</td><td>Trash/Unpublish; drag ordering or set Ordering</td></tr>
    </tbody>
  </table>
</div>
<?php
page_end(18, 'CMS Report · Create and Manage Menus (WordPress & Joomla)');
