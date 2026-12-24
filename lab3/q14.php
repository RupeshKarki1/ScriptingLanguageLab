<?php
require_once __DIR__ . '/common.php';

$countries = ['Nepal', 'India', 'China', 'Japan', 'United States', 'United Kingdom', 'Australia'];

page_start(14, 'AJAX Country & City Dropdown (XMLHttpRequest)', <<<'HTML'
Create a webpage that has country and city dropdown boxes. When the user selects a country, the system must list city names according to the country using AJAX with the <span class="mono">XMLHttpRequest</span> object.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>Select Location</h3>
    <div class="form-compact" style="grid-template-columns:1fr 1fr">
      <div>
        <label for="country">Country</label>
        <select id="country">
          <?php foreach ($countries as $country): ?>
            <option value="<?= e($country) ?>"><?= e($country) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="city">City</label>
        <select id="city">
          <option value="">-- Loading cities... --</option>
        </select>
      </div>
    </div>
    <div class="note" id="cityCount">Cities will load with XMLHttpRequest from get_cities.php.</div>
    <pre class="result-pre" id="locationXhrLog" style="margin-top:10px;font-size:12px;color:var(--muted)"></pre>
  </div>

  <div class="mini-card">
    <h3>Selected Location</h3>
    <div class="result-highlight" style="padding:14px 16px">
      <div class="small-muted">Country</div>
      <div id="selectedCountry" style="font-size:22px;font-weight:800;color:var(--brand)">Nepal</div>
      <div class="small-muted" style="margin-top:8px">City</div>
      <div id="selectedCity" style="font-size:22px;font-weight:800;color:var(--ok)">—</div>
    </div>
    <div class="note">Backend endpoint: <span class="mono">get_cities.php?country=Nepal</span> returns a JSON object with a <span class="mono">cities</span> array. The browser uses <span class="mono">XMLHttpRequest</span> to fetch cities whenever the country changes.</div>
  </div>
</div>

<script>
(function () {
  var countrySelect = document.getElementById('country');
  var citySelect = document.getElementById('city');
  var log = document.getElementById('locationXhrLog');

  function updateSelectedCity() {
    document.getElementById('selectedCountry').textContent = countrySelect.value;
    document.getElementById('selectedCity').textContent = citySelect.value || '—';
  }

  function loadCities(country) {
    var xhr = new XMLHttpRequest();
    var url = 'get_cities.php?country=' + encodeURIComponent(country);
    xhr.open('GET', url, true);
    citySelect.innerHTML = '<option value="">Loading...</option>';
    log.textContent = 'XMLHttpRequest → GET ' + url;

    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4) {
        if (xhr.status === 200) {
          try {
            var data = JSON.parse(xhr.responseText);
            citySelect.innerHTML = '';
            data.cities.forEach(function (city) {
              var opt = document.createElement('option');
              opt.value = city;
              opt.textContent = city;
              citySelect.appendChild(opt);
            });
            document.getElementById('cityCount').textContent = '✓ ' + data.cities.length + ' cities loaded for ' + data.country + ' using XMLHttpRequest.';
            log.textContent = 'XMLHttpRequest DONE (status 200)\n' + url + '\nResponse: ' + xhr.responseText;
            updateSelectedCity();
          } catch (err) {
            citySelect.innerHTML = '<option value="">Error loading cities</option>';
            log.textContent = 'JSON parse error: ' + err.message;
          }
        } else {
          citySelect.innerHTML = '<option value="">Request failed</option>';
          log.textContent = 'Request failed with status ' + xhr.status;
        }
      }
    };
    xhr.send();
  }

  countrySelect.addEventListener('change', function () {
    loadCities(countrySelect.value);
  });
  citySelect.addEventListener('change', updateSelectedCity);

  loadCities(countrySelect.value);
})();
</script>
<?php
demo_end();
page_end(14, 'AJAX Country & City Dropdown (XMLHttpRequest)');
