<?php
require_once __DIR__ . '/common.php';
page_start(15, 'AJAX · Display bca.txt Content (jQuery AJAX)', <<<'HTML'
Write program to display content from <span class="mono">bca.txt</span> (description related to BCA) file into webpage using AJAX based on JavaScript.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>AJAX Request Details</h3>
    <div class="stack small-muted">
      <div><strong>File requested:</strong> <span class="mono">bca.txt</span></div>
      <div><strong>Method:</strong> <span class="mono">jQuery $.ajax(&#123; url: 'bca.txt', dataType: 'text' &#125;)</span></div>
      <div><strong>Purpose:</strong> Load a description of the BCA program from a text file without reloading the page.</div>
    </div>
    <div class="btn-row">
      <button type="button" class="btn primary" id="reloadBcaJq">Reload with jQuery AJAX</button>
    </div>
    <div class="note" id="jqBcaStatus">Preparing jQuery AJAX request...</div>
  </div>

  <div class="mini-card">
    <h3>BCA Description (loaded from bca.txt)</h3>
    <div id="jqBcaContent" style="white-space:pre-line;font-size:14.5px;line-height:1.65;color:#263548">Loading content...</div>
  </div>
</div>

<script src="js/jquery.min.js"></script>
<script>
$(function () {
  function loadWithJQuery() {
    $('#jqBcaStatus').text('jQuery $.ajax() → GET bca.txt ...');
    $.ajax({
      url: 'bca.txt',
      method: 'GET',
      dataType: 'text',
      cache: false,
      success: function (data) {
        $('#jqBcaContent').text(data);
        $('#jqBcaStatus').text('✓ jQuery AJAX request completed successfully. Loaded ' + data.length + ' characters from bca.txt.');
      },
      error: function (xhr, status, error) {
        $('#jqBcaContent').text('Error loading bca.txt: ' + status + ' — ' + error);
        $('#jqBcaStatus').text('✗ jQuery AJAX request failed.');
      }
    });
  }
  $('#reloadBcaJq').on('click', loadWithJQuery);
  loadWithJQuery();
});
</script>
<?php
demo_end();
page_end(15, 'AJAX · Display bca.txt Content (jQuery AJAX)');
