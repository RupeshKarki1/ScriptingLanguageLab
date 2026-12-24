<?php
require_once __DIR__ . '/common.php';
page_start(12, 'AJAX · Movies API Table', <<<'HTML'
Write program to display content from <span class="mono">https://freetestapi.com/api/v1/movies</span> URL using AJAX based on JavaScript with following design:<br>
<strong>ID · Title · Poster · Year · Genre · Rating · Director · Country · Language · Actors</strong>
HTML, 'page-wide');
demo_start();
?>
<style>
  .movies-table { width: 100%; border-collapse: collapse; font-size: 12px; }
  .movies-table th { background: #334155; color: #fff; padding: 8px 6px; text-align: left; font-size: 10px; letter-spacing: .05em; text-transform: uppercase; }
  .movies-table td { padding: 7px 6px; border-bottom: 1px solid #e8edf5; vertical-align: top; }
  .movies-table tr:nth-child(even) td { background: #f8fafd; }
  .movies-table img.poster { width: 44px; height: 62px; object-fit: cover; border-radius: 6px; border: 1px solid var(--line); background: #eef2f7; }
  .movies-table .title { font-weight: 700; color: var(--ink); }
  .movies-table .rating { display: inline-block; font-weight: 800; color: #b45309; background: #fef3c7; padding: 1px 7px; border-radius: 999px; }
</style>

<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
  <div class="small-muted" id="moviesStatus">Loading movies from API...</div>
  <button type="button" class="btn primary" id="reloadMovies">Reload from API</button>
</div>

<div class="table-wrap" style="margin-top:0">
  <table class="movies-table" id="moviesTable">
    <thead>
      <tr>
        <th>ID</th><th>Title</th><th>Poster</th><th>Year</th><th>Genre</th><th>Rating</th>
        <th>Director</th><th>Country</th><th>Language</th><th>Actors</th>
      </tr>
    </thead>
    <tbody id="moviesBody">
      <tr><td colspan="10" class="muted" style="padding:18px;text-align:center">Fetching data using AJAX...</td></tr>
    </tbody>
  </table>
</div>
<div class="note" id="moviesNote">The page requests <span class="mono">https://freetestapi.com/api/v1/movies</span> using JavaScript AJAX (XMLHttpRequest). If the external API is unreachable from this network, a cached sample response with the same fields is shown so the table can still be demonstrated.</div>

<script>
// Fallback sample response with the same fields returned by freetestapi movies endpoint.
const fallbackMovies = [
  { id: 1, title: 'Inception', poster: 'assets/posters/movie1.png', year: 2010, genre: ['Sci-Fi', 'Action', 'Thriller'], rating: 8.8, director: 'Christopher Nolan', country: 'United States', language: 'English', actors: ['Leonardo DiCaprio', 'Joseph Gordon-Levitt', 'Elliot Page'] },
  { id: 2, title: 'Interstellar', poster: 'assets/posters/movie2.png', year: 2014, genre: ['Sci-Fi', 'Adventure', 'Drama'], rating: 8.7, director: 'Christopher Nolan', country: 'United States', language: 'English', actors: ['Matthew McConaughey', 'Anne Hathaway', 'Jessica Chastain'] },
  { id: 3, title: 'The Dark Knight', poster: 'assets/posters/movie3.png', year: 2008, genre: ['Action', 'Crime', 'Drama'], rating: 9.0, director: 'Christopher Nolan', country: 'United States', language: 'English', actors: ['Christian Bale', 'Heath Ledger', 'Aaron Eckhart'] },
  { id: 4, title: '3 Idiots', poster: 'assets/posters/movie4.png', year: 2009, genre: ['Comedy', 'Drama'], rating: 8.4, director: 'Rajkumar Hirani', country: 'India', language: 'Hindi', actors: ['Aamir Khan', 'R. Madhavan', 'Sharman Joshi'] },
  { id: 5, title: 'Spider-Man', poster: 'assets/posters/movie5.png', year: 2002, genre: ['Action', 'Adventure', 'Sci-Fi'], rating: 7.4, director: 'Sam Raimi', country: 'United States', language: 'English', actors: ['Tobey Maguire', 'Willem Dafoe', 'Kirsten Dunst'] },
  { id: 6, title: 'Avatar', poster: 'assets/posters/movie6.png', year: 2009, genre: ['Action', 'Adventure', 'Fantasy'], rating: 7.9, director: 'James Cameron', country: 'United States', language: 'English', actors: ['Sam Worthington', 'Zoe Saldana', 'Sigourney Weaver'] }
];

function esc(value) {
  return String(value === null || value === undefined ? '' : value)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function listValue(value) {
  if (Array.isArray(value)) return value.join(', ');
  return value || '—';
}

function renderMovies(movies) {
  const tbody = document.getElementById('moviesBody');
  tbody.innerHTML = '';
  movies.forEach(function (movie) {
    const tr = document.createElement('tr');
    const poster = movie.poster
      ? '<img class="poster" src="' + esc(movie.poster) + '" alt="' + esc(movie.title) + ' poster" onerror="this.replaceWith(Object.assign(document.createElement(\'div\'),{className:\'poster\',textContent:\'No image\'}))">'
      : '<span class="muted">—</span>';
    tr.innerHTML =
      '<td class="mono">' + esc(movie.id) + '</td>' +
      '<td class="title">' + esc(movie.title) + '</td>' +
      '<td>' + poster + '</td>' +
      '<td class="mono">' + esc(movie.year) + '</td>' +
      '<td>' + esc(listValue(movie.genre)) + '</td>' +
      '<td><span class="rating">' + esc(movie.rating) + '</span></td>' +
      '<td>' + esc(movie.director) + '</td>' +
      '<td>' + esc(movie.country) + '</td>' +
      '<td>' + esc(movie.language) + '</td>' +
      '<td>' + esc(listValue(movie.actors)) + '</td>';
    tbody.appendChild(tr);
  });
}

function loadMovies() {
  const status = document.getElementById('moviesStatus');
  const apiUrl = 'https://freetestapi.com/api/v1/movies';
  status.textContent = 'AJAX request → ' + apiUrl + ' ...';

  const xhr = new XMLHttpRequest();
  xhr.open('GET', apiUrl, true);
  xhr.timeout = 8000;

  xhr.onreadystatechange = function () {
    if (xhr.readyState !== 4) return;
    if (xhr.status === 200) {
      try {
        const data = JSON.parse(xhr.responseText);
        const movies = Array.isArray(data) ? data : (data.data || []);
        if (!movies.length) throw new Error('Empty response');
        renderMovies(movies);
        status.textContent = '✓ Live API loaded: ' + movies.length + ' movies from ' + apiUrl;
      } catch (err) {
        renderMovies(fallbackMovies);
        status.textContent = 'API response could not be parsed — showing cached sample data (' + fallbackMovies.length + ' movies).';
      }
    }
  };

  xhr.onerror = function () {
    renderMovies(fallbackMovies);
    status.textContent = 'Live API unreachable from this network (DNS/offline) — showing cached sample response with the same fields (' + fallbackMovies.length + ' movies).';
  };

  xhr.ontimeout = function () {
    renderMovies(fallbackMovies);
    status.textContent = 'API request timed out — showing cached sample response (' + fallbackMovies.length + ' movies).';
  };

  xhr.send();
}

document.getElementById('reloadMovies').addEventListener('click', loadMovies);
loadMovies();
</script>
<?php
demo_end();
page_end(12, 'AJAX · Movies API Table');
