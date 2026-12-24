<?php
require_once __DIR__ . '/common.php';

function calculatePoints(int $wins, int $draws, int $losses): int
{
    return ($wins * 3) + ($draws * 1) + ($losses * 0);
}

function totalGames(int $wins, int $draws, int $losses): int
{
    return $wins + $draws + $losses;
}

$wins = $_POST['wins'] ?? '5';
$draws = $_POST['draws'] ?? '3';
$losses = $_POST['losses'] ?? '2';
$errors = [];
$points = null;
$games = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['wins' => 'Wins', 'draws' => 'Draws', 'losses' => 'Losses'] as $key => $label) {
        $value = trim((string)($_POST[$key] ?? ''));
        if ($value === '' || !preg_match('/^\d+$/', $value)) {
            $errors[] = $label . ' must be a non-negative integer.';
        }
    }
    if (!$errors) {
        $wins = (int)$wins;
        $draws = (int)$draws;
        $losses = (int)$losses;
        $points = calculatePoints($wins, $draws, $losses);
        $games = totalGames($wins, $draws, $losses);
    }
} else {
    $points = calculatePoints(5, 3, 2);
    $games = totalGames(5, 3, 2);
}

page_start(7, 'Football Team Points', <<<'HTML'
Write a PHP program to calculate the total points obtained by a football team based on wins, draws and losses. Create a user-defined function that accepts the number of wins, draws and losses as parameters.<br>
<strong>Win:</strong> 3 points &nbsp; <strong>Draw:</strong> 1 point &nbsp; <strong>Loss:</strong> 0 points<br>
Create an HTML form to accept the number of wins, draws and losses. On submission, process the input using PHP, call the user-defined function and display total games played and total points. Apply validation to prevent invalid or negative values.
HTML);
demo_start();
?>
<form method="post" class="form-compact" style="max-width:760px">
  <div>
    <label for="wins">Wins</label>
    <input type="number" min="0" step="1" id="wins" name="wins" value="<?= e($wins) ?>">
  </div>
  <div>
    <label for="draws">Draws</label>
    <input type="number" min="0" step="1" id="draws" name="draws" value="<?= e($draws) ?>">
  </div>
  <div>
    <label for="losses">Losses</label>
    <input type="number" min="0" step="1" id="losses" name="losses" value="<?= e($losses) ?>">
  </div>
  <div style="align-self:end">
    <button type="submit" class="btn primary">Calculate Points</button>
  </div>
</form>

<?php if ($errors): ?>
  <div class="alert error"><?= e(implode(' ', $errors)) ?></div>
<?php else: ?>
  <div class="grid-3 mt-18">
    <?php stat_box('Total Games Played', e($games), 'mono'); ?>
    <?php stat_box('Total Points', e($points), 'brand'); ?>
    <?php stat_box('Points Breakdown', e("{$wins}×3 + {$draws}×1 + {$losses}×0"), 'mono'); ?>
  </div>
  <div class="output">
    <h3>Program Output</h3>
    <pre class="result-pre"><?= e("Wins = {$wins}, Draws = {$draws}, Losses = {$losses}\nTotal games played = {$wins} + {$draws} + {$losses} = {$games}\nTotal points = ({$wins} × 3) + ({$draws} × 1) + ({$losses} × 0) = {$points}") ?></pre>
  </div>
<?php endif; ?>
<?php
demo_end();
page_end(7, 'Football Team Points');
