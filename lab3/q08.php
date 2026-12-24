<?php
require_once __DIR__ . '/common.php';
page_start(8, 'jQuery Effects', <<<'HTML'
Create a webpage that has different buttons to implement different jQuery effect methods:
<span class="mono">hide, show, toggle, fadeIn, fadeOut, fadeToggle, slideUp, slideDown, slideToggle, animate</span>.
HTML);
demo_start();
?>
<style>
  .effects-buttons { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
  .effects-buttons .btn { padding: 7px 12px; font-size: 13px; }
  .effects-stage { background: linear-gradient(135deg, #eef2ff 0%, #e0f2fe 100%); border: 1px dashed #b6c4e3; border-radius: 14px; padding: 24px; min-height: 300px; display: flex; align-items: center; justify-content: center; }
  #effectBox { width: 300px; height: 150px; display: flex; align-items: center; justify-content: center; text-align: center; border-radius: 16px; background: linear-gradient(135deg, #3152c9, #0f766e); color: #fff; font-size: 18px; font-weight: 800; box-shadow: 0 12px 26px rgba(49,82,201,.28); padding: 12px; }
</style>

<div class="effects-buttons">
  <button type="button" class="btn" id="btnHide">hide()</button>
  <button type="button" class="btn" id="btnShow">show()</button>
  <button type="button" class="btn" id="btnToggle">toggle()</button>
  <button type="button" class="btn" id="btnFadeIn">fadeIn()</button>
  <button type="button" class="btn" id="btnFadeOut">fadeOut()</button>
  <button type="button" class="btn" id="btnFadeToggle">fadeToggle()</button>
  <button type="button" class="btn" id="btnSlideUp">slideUp()</button>
  <button type="button" class="btn" id="btnSlideDown">slideDown()</button>
  <button type="button" class="btn" id="btnSlideToggle">slideToggle()</button>
  <button type="button" class="btn primary" id="btnAnimate">animate()</button>
</div>

<div class="effects-stage">
  <div id="effectBox">jQuery Effects Box</div>
</div>

<div class="output">
  <h3>Effect Log</h3>
  <div class="log" id="effectLog"><div class="line">Ready. Click any button to run a jQuery effect.</div></div>
</div>

<script src="js/jquery.min.js"></script>
<script>
$(function () {
  const $box = $('#effectBox');
  const $stage = $('.effects-stage');
  let toggled = false;

  function log(msg) {
    $('#effectLog').prepend($('<div class="line"></div>').text(msg));
  }

  $('#btnHide').on('click', function () { $box.hide('slow', function () { log('hide() completed'); }); });
  $('#btnShow').on('click', function () { $box.show('slow', function () { log('show() completed'); }); });
  $('#btnToggle').on('click', function () { $box.toggle('slow', function () { log('toggle() completed'); }); });
  $('#btnFadeIn').on('click', function () { $box.fadeIn('slow', function () { log('fadeIn() completed'); }); });
  $('#btnFadeOut').on('click', function () { $box.fadeOut('slow', function () { log('fadeOut() completed'); }); });
  $('#btnFadeToggle').on('click', function () { $box.fadeToggle('slow', function () { log('fadeToggle() completed'); }); });
  $('#btnSlideUp').on('click', function () { $box.slideUp('slow', function () { log('slideUp() completed'); }); });
  $('#btnSlideDown').on('click', function () { $box.slideDown('slow', function () { log('slideDown() completed'); }); });
  $('#btnSlideToggle').on('click', function () { $box.slideToggle('slow', function () { log('slideToggle() completed'); }); });
  $('#btnAnimate').on('click', function () {
    toggled = !toggled;
    $box.animate({
      width: toggled ? '380px' : '300px',
      height: toggled ? '180px' : '150px',
      borderRadius: toggled ? '60px' : '16px',
      opacity: toggled ? 0.85 : 1,
      marginLeft: toggled ? '40px' : '0px'
    }, 700, function () { log('animate() completed (' + (toggled ? 'expanded' : 'restored') + ')'); });
  });
});
</script>
<?php
demo_end();
page_end(8, 'jQuery Effects');
