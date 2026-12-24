<?php
require_once __DIR__ . '/common.php';
page_start(17, 'CMS Report · Create Post and Page (WordPress & Joomla)', <<<'HTML'
Prepare a report that shows the steps of creating <strong>post</strong> and <strong>page</strong> into <strong>WordPress</strong> and <strong>Joomla CMS</strong>. <span class="muted">(Print-ready report)</span>
HTML, 'page-wide report-page');
?>
<style>
  .report-body { line-height: 1.6; font-size: 14px; }
  .report-body h2 { margin: 18px 0 8px; font-size: 20px; color: var(--brand); border-bottom: 2px solid #dbe4f5; padding-bottom: 4px; }
  .steps { margin: 8px 0 0; padding-left: 0; list-style: none; counter-reset: step; display: grid; gap: 7px; }
  .steps li { position: relative; padding: 8px 12px 8px 42px; background: #f8fafd; border: 1px solid var(--line); border-radius: 9px; }
  .steps li::before { counter-increment: step; content: counter(step); position: absolute; left: 10px; top: 8px; width: 22px; height: 22px; display: grid; place-items: center; background: var(--brand); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 800; }
  .code-line { font-family: "Cascadia Code", Consolas, monospace; background: #eef2ff; padding: 1px 6px; border-radius: 5px; font-size: 12.5px; }
  .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .report-figure { margin: 8px 0 0; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; background: #fff; }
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

  <h2>1. WordPress — Creating a Post</h2>
  <p>Posts are time-based articles shown on the blog home page and category/tag archives.</p>
  <ol class="steps">
    <li>Log in to the WordPress admin panel at <span class="code-line">http://localhost/wordpress/wp-admin</span>.</li>
    <li>From the left menu, go to <strong>Posts → Add New Post</strong> (or click <strong>New → Post</strong> in the top bar).</li>
    <li>Enter the post <strong>Title</strong> in the title field, e.g. “Learning PHP Object-Oriented Programming”.</li>
    <li>Add the content in the block editor using paragraphs, headings, lists, images and links.</li>
    <li>In the <strong>Post</strong> settings panel choose a <strong>Category</strong> (e.g. Programming), add optional <strong>Tags</strong>, and set a <strong>Featured image</strong>.</li>
    <li>Use <strong>Save draft</strong> / <strong>Preview</strong> to check, then click <strong>Publish</strong>.</li>
    <li>Click <strong>View Post</strong> to see the published post on the website.</li>
  </ol>
  <div class="report-grid">
    <figure class="report-figure">
      <img src="cms-assets/wp_posts.png" alt="WordPress Posts list">
      <figcaption>Figure 1: Posts list (Posts → All Posts).</figcaption>
    </figure>
    <figure class="report-figure">
      <img src="cms-assets/wp_post_new.png" alt="WordPress Add New Post editor">
      <figcaption>Figure 2: Add New Post editor with title, content and publish controls.</figcaption>
    </figure>
  </div>

  <h2>2. WordPress — Creating a Page</h2>
  <p>Pages are static, timeless content such as About, Contact or Courses.</p>
  <ol class="steps">
    <li>Go to <strong>Pages → Add New Page</strong>.</li>
    <li>Enter the page <strong>Title</strong>, e.g. “About” or “Courses”.</li>
    <li>Add the page content in the block editor.</li>
    <li>In <strong>Page Attributes</strong>, optionally choose a <strong>Parent</strong> page and an <strong>Order</strong> number.</li>
    <li>Set a featured image if needed.</li>
    <li>Click <strong>Publish</strong>, then <strong>View Page</strong> to see the page on the site.</li>
  </ol>
  <div class="report-grid">
    <figure class="report-figure">
      <img src="cms-assets/wp_pages.png" alt="WordPress Pages list">
      <figcaption>Figure 3: Pages list (Pages → All Pages).</figcaption>
    </figure>
    <figure class="report-figure">
      <img src="cms-assets/wp_page_new.png" alt="WordPress Add New Page editor">
      <figcaption>Figure 4: Add New Page editor.</figcaption>
    </figure>
  </div>

  <h2>3. Joomla — Creating an Article (Post)</h2>
  <p>In Joomla, posts are called <strong>Articles</strong>. They are organised into categories and can be shown as featured articles or blog layouts.</p>
  <ol class="steps">
    <li>Log in to the Joomla administrator panel at <span class="code-line">http://localhost/joomla/administrator</span>.</li>
    <li>Go to <strong>Content → Articles</strong> and click <strong>New</strong> (or <strong>Content → Articles → Add New Article</strong>).</li>
    <li>Enter the article <strong>Title</strong>, optional <strong>Alias</strong>, and choose a <strong>Category</strong>.</li>
    <li>Set <strong>Featured</strong> to “Yes” if the article should appear in featured/blog layouts.</li>
    <li>Write the article content in the editor (TinyMCE); add images using the <strong>Images and Links</strong> tab if required.</li>
    <li>In <strong>Publishing</strong> set status to Published, select access level (Public) and language.</li>
    <li>Click <strong>Save &amp; Close</strong>; open <strong>Content → Articles</strong> to see the article in the list and view it on the site.</li>
    <li>Create a menu item for the article (Menus → Main Menu → New → Articles → Single Article) so visitors can open it from the site menu.</li>
  </ol>

  <h2>4. Joomla — Creating a Page</h2>
  <p>Joomla does not separate “pages” from content in the same way as WordPress. A static page is normally created as an <strong>Article</strong> and displayed through a menu item such as <em>Single Article</em>, or as a <em>Category Blog</em> listing.</p>
  <ol class="steps">
    <li>Go to <strong>Content → Articles → New</strong> and create an article for the page content (e.g. “About Us” or “Courses”).</li>
    <li>Choose a category such as <strong>Uncategorised</strong> or create a new category under <strong>Content → Categories</strong>.</li>
    <li>Write the page content and set status to <strong>Published</strong>; click <strong>Save &amp; Close</strong>.</li>
    <li>Go to <strong>Menus → Main Menu → New</strong> (or the menu where the page should appear).</li>
    <li>Select <strong>Menu Item Type → Articles → Single Article</strong> (or <strong>Articles → Category Blog</strong> for a blog page).</li>
    <li>Enter the menu <strong>Title</strong>, select the article/category, and click <strong>Save &amp; Close</strong>.</li>
    <li>Open the website front end and click the new menu item to view the page.</li>
  </ol>

  <h2>5. Summary</h2>
  <table class="data compact-table">
    <thead><tr><th>Content type</th><th>WordPress</th><th>Joomla</th></tr></thead>
    <tbody>
      <tr><td>Post / article</td><td>Posts → Add New Post; publish with category, tags and featured image.</td><td>Content → Articles → New; choose category, featured option and publish.</td></tr>
      <tr><td>Static page</td><td>Pages → Add New Page; supports parent and order attributes.</td><td>Article displayed with a Single Article menu item (or Category Blog).</td></tr>
    </tbody>
  </table>
</div>
<?php
page_end(17, 'CMS Report · Create Post and Page (WordPress & Joomla)');
