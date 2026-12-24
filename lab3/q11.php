<?php
require_once __DIR__ . '/common.php';
page_start(11, 'AJAX · Display bca.txt Content (XMLHttpRequest)', <<<'HTML'
Write program to display content from <span class="mono">bca.txt</span> (description related to BCA) file into webpage using AJAX based on JavaScript.
HTML);
demo_start();
?>
<div class="mini-card">
  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
    <h3 style="margin:0">About BCA · loaded from bca.txt</h3>
    <button type="button" class="btn primary" id="reloadBca">Reload with XMLHttpRequest</button>
  </div>
  <div class="note" id="bcaStatus" style="margin-top:10px">Creating XMLHttpRequest...</div>
  <div class="output" style="background:#fff">
    <h3>Content of bca.txt</h3>
    <div id="bcaContent" style="white-space:pre-line;font-size:15px;line-height:1.7;color:#263548">Loading...</div>
  </div>
</div>

<script>
function loadBcaContent() {
  var status = document.getElementById('bcaStatus');
  var content = document.getElementById('bcaContent');
  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'bca.txt', true);
  status.textContent = 'XMLHttpRequest → GET bca.txt ...';

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        content.textContent = xhr.responseText;
        status.textContent = '✓ AJAX request completed (status 200). Response received using XMLHttpRequest from bca.txt (' + xhr.responseText.length + ' characters).';
      } else {
        content.textContent = 'Error: could not load bca.txt (status ' + xhr.status + ').';
        status.textContent = '✗ Request failed.';
      }
    }
  };
  xhr.send();
}

document.getElementById('reloadBca').addEventListener('click', loadBcaContent);
loadBcaContent();
</script>
<?php
demo_end();
page_end(11, 'AJAX · Display bca.txt Content (XMLHttpRequest)');
