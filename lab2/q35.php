<?php
require_once __DIR__ . '/common.php';

$baseDir = __DIR__ . '/data/files';
if (!is_dir($baseDir)) {
    mkdir($baseDir, 0775, true);
}

$filename = basename(trim((string)($_POST['filename'] ?? 'lab_file.txt'))) ?: 'lab_file.txt';
$newFilename = basename(trim((string)($_POST['newfilename'] ?? 'lab_file_renamed.txt'))) ?: 'lab_file_renamed.txt';
$text = (string)($_POST['text'] ?? "Hello, this is a sample text file for PHP file handling operations.\nSecond line of the file.");
$permissions = trim((string)($_POST['permissions'] ?? '0444'));
$action = $_POST['action'] ?? '';
$logs = [];
$displayContent = null;

function permsText(string $path): string
{
    clearstatcache(true, $path);
    return str_pad(decoct(fileperms($path) & 0777), 4, '0', STR_PAD_LEFT);
}

function addLog(array &$logs, string $step, string $message, ?string $content = null): void
{
    $logs[] = ['step' => $step, 'message' => $message, 'content' => $content];
}

$path = $baseDir . '/' . $filename;
$newPath = $baseDir . '/' . $newFilename;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== '') {
    if ($action === 'demo') {
        // Start a clean demo run
        foreach ([$path, $newPath] as $p) {
            if (file_exists($p)) {
                @chmod($p, 0644);
                @unlink($p);
            }
        }

        // a. Check File (before writing)
        addLog($logs, 'a', 'Check File: "' . $filename . '" ' . (file_exists($path) ? 'exists.' : 'does NOT exist yet.'));

        // b. Open File with fopen()
        $handle = @fopen($path, 'w');
        if ($handle === false) {
            addLog($logs, 'b', 'Open File: fopen("' . $filename . '", "w") failed.');
        } else {
            addLog($logs, 'b', 'Open File: fopen("' . $filename . '", "w") → file opened in write mode.');

            // c. Write File with fwrite()
            $bytes = fwrite($handle, $text);
            addLog($logs, 'c', 'Write File: fwrite() wrote ' . $bytes . ' bytes to "' . $filename . '".');

            // e. Close File with fclose()
            if (fclose($handle)) {
                addLog($logs, 'e', 'Close File: fclose() closed the file handle after writing.');
            }

            // a. Check File (after writing)
            addLog($logs, 'a', 'Check File: "' . $filename . '" now exists (' . filesize($path) . ' bytes).');

            // d. Read File with fread()
            $reader = fopen($path, 'r');
            $data = fread($reader, filesize($path));
            fclose($reader);
            addLog($logs, 'd', 'Read File: fread() read ' . strlen($data) . ' bytes from "' . $filename . '".', $data);

            // g. Check Permissions with fileperms()
            addLog($logs, 'g', 'Check Permissions: current permissions of "' . $filename . '" = ' . permsText($path) . '.');

            // h. Change Permissions with chmod()
            $mode = octdec($permissions);
            @chmod($path, $mode);
            addLog($logs, 'h', 'Change Permissions: chmod("' . $filename . '", ' . $permissions . ') → updated permissions = ' . permsText($path) . '.');

            // f. Rename File with rename()
            @chmod($path, 0644);
            if (@rename($path, $newPath)) {
                addLog($logs, 'f', 'Rename File: rename("' . $filename . '", "' . $newFilename . '") → renamed successfully. New file exists: ' . (file_exists($newPath) ? 'yes' : 'no') . '.');
            } else {
                addLog($logs, 'f', 'Rename File: rename() failed.');
            }
        }
    } elseif ($action === 'check') {
        addLog($logs, 'a', file_exists($path)
            ? 'Check File: "' . $filename . '" exists (' . filesize($path) . ' bytes).'
            : 'Check File: "' . $filename . '" does not exist.');
    } elseif ($action === 'open') {
        $handle = @fopen($path, file_exists($path) ? 'r+' : 'w');
        addLog($logs, 'b', $handle ? 'Open File: fopen("' . $filename . '") succeeded in ' . (file_exists($path) ? 'r+' : 'w') . ' mode.' : 'Open File: fopen() failed.');
        if ($handle) fclose($handle);
    } elseif ($action === 'write') {
        $handle = @fopen($path, 'w');
        if ($handle) {
            $bytes = fwrite($handle, $text);
            fclose($handle);
            addLog($logs, 'c', 'Write File: fwrite() wrote ' . $bytes . ' bytes to "' . $filename . '".');
            addLog($logs, 'e', 'Close File: fclose() closed the file.');
        } else {
            addLog($logs, 'c', 'Write File: could not open file for writing.');
        }
    } elseif ($action === 'read') {
        if (!file_exists($path)) {
            addLog($logs, 'd', 'Read File: "' . $filename . '" does not exist.');
        } else {
            $handle = fopen($path, 'r');
            $data = fread($handle, filesize($path));
            fclose($handle);
            addLog($logs, 'd', 'Read File: fread() read ' . strlen($data) . ' bytes from "' . $filename . '".', $data);
        }
    } elseif ($action === 'close') {
        if (file_exists($path)) {
            $handle = fopen($path, 'r');
            addLog($logs, 'b', 'Open File: fopen("' . $filename . '", "r") succeeded.');
            fclose($handle);
            addLog($logs, 'e', 'Close File: fclose() closed the file handle.');
        } else {
            addLog($logs, 'e', 'Close File: file does not exist to open.');
        }
    } elseif ($action === 'rename') {
        if (!file_exists($path)) {
            addLog($logs, 'f', 'Rename File: "' . $filename . '" does not exist.');
        } elseif (@rename($path, $newPath)) {
            addLog($logs, 'f', 'Rename File: renamed "' . $filename . '" to "' . $newFilename . '".');
        } else {
            addLog($logs, 'f', 'Rename File: rename() failed.');
        }
    } elseif ($action === 'permissions') {
        addLog($logs, 'g', file_exists($path)
            ? 'Check Permissions: "' . $filename . '" has permissions ' . permsText($path) . '.'
            : 'Check Permissions: file does not exist.');
    } elseif ($action === 'chmod') {
        if (file_exists($path)) {
            @chmod($path, octdec($permissions));
            addLog($logs, 'h', 'Change Permissions: chmod("' . $filename . '", ' . $permissions . ') → updated permissions = ' . permsText($path) . '.');
        } else {
            addLog($logs, 'h', 'Change Permissions: file does not exist.');
        }
    }
}

page_start(35, 'File Handling Operations', <<<'HTML'
Write a PHP program to demonstrate different file-handling operations using a text file. Create an HTML form through which the user can enter a filename and perform the following operations:<br>
<strong>a.</strong> Check File (file_exists) &nbsp; <strong>b.</strong> Open File (fopen) &nbsp; <strong>c.</strong> Write File (fwrite) &nbsp; <strong>d.</strong> Read File (fread/fgets) &nbsp;
<strong>e.</strong> Close File (fclose) &nbsp; <strong>f.</strong> Rename File (rename) &nbsp; <strong>g.</strong> Check Permissions (fileperms) &nbsp; <strong>h.</strong> Change Permissions (chmod)
HTML, 'page-wide');
demo_start();
?>
<div class="two-col" style="grid-template-columns:minmax(0,1fr) minmax(0,1.35fr)">
  <div class="mini-card">
    <h3>File Operations Form</h3>
    <form method="post" class="form-compact">
      <div>
        <label for="filename">Filename</label>
        <input type="text" id="filename" name="filename" value="<?= e($filename) ?>">
      </div>
      <div>
        <label for="newfilename">New Filename (for rename)</label>
        <input type="text" id="newfilename" name="newfilename" value="<?= e($newFilename) ?>">
      </div>
      <div class="full">
        <label for="text">Text to Write</label>
        <textarea id="text" name="text" rows="3"><?= e($text) ?></textarea>
      </div>
      <div>
        <label for="permissions">Permissions (octal, e.g. 0444)</label>
        <input type="text" id="permissions" name="permissions" value="<?= e($permissions) ?>">
      </div>
      <div style="align-self:end">
        <button type="submit" name="action" value="demo" class="btn primary">Run All Operations (a–h)</button>
      </div>
      <div class="full actions">
        <button type="submit" name="action" value="check" class="btn">a. Check</button>
        <button type="submit" name="action" value="open" class="btn">b. Open</button>
        <button type="submit" name="action" value="write" class="btn">c. Write</button>
        <button type="submit" name="action" value="read" class="btn">d. Read</button>
        <button type="submit" name="action" value="close" class="btn">e. Close</button>
        <button type="submit" name="action" value="rename" class="btn">f. Rename</button>
        <button type="submit" name="action" value="permissions" class="btn">g. Permissions</button>
        <button type="submit" name="action" value="chmod" class="btn">h. chmod</button>
      </div>
    </form>
    <div class="note" style="font-size:12px">Files are stored in <span class="mono">lab2/data/files/</span>. Click <strong>Run All Operations</strong> to perform steps a–h in sequence in one click.</div>
  </div>

  <div class="mini-card">
    <h3>Operation Log</h3>
    <?php if (!$logs): ?>
      <p class="muted mb-0">Enter a filename and text, then click <strong>Run All Operations (a–h)</strong> or use an individual operation button.</p>
    <?php else: ?>
      <div class="log">
        <?php foreach ($logs as $entry): ?>
          <div class="line"><strong><?= e($entry['step']) ?>.</strong> <?= e($entry['message']) ?></div>
          <?php if ($entry['content'] !== null): ?>
            <pre class="result-pre" style="background:#fff;border:1px solid var(--line);border-radius:8px;padding:8px 10px;margin:6px 0 8px"><?= e($entry['content']) ?></pre>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php
demo_end();
page_end(35, 'File Handling Operations');
