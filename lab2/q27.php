<?php
require_once __DIR__ . '/common.php';

$uploadDir = __DIR__ . '/uploads/cv';
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Please choose a CV file to upload.';
    } else {
        $file = $_FILES['cv'];
        $originalName = $file['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['pdf', 'doc', 'docx'];
        $maxSize = 1 * 1024 * 1024; // 1 MB

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowedMimes = [
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword', 'application/vnd.ms-office', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
        ];

        if (!in_array($extension, $allowedExtensions, true)) {
            $errors[] = 'Invalid file type. Only PDF and DOC/DOCX files are allowed.';
        } elseif ($file['size'] >= $maxSize) {
            $errors[] = 'File size must be less than 1 MB.';
        } elseif (!in_array($mime, $allowedMimes[$extension] ?? [], true)) {
            $errors[] = 'File content does not match an allowed PDF/DOC/DOCX format.';
        } else {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $safeName = 'cv_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $extension;
            $destination = $uploadDir . '/' . $safeName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $success = [
                    'original' => $originalName,
                    'stored' => 'uploads/cv/' . $safeName,
                    'type' => $mime,
                    'size' => $file['size'],
                ];
            } else {
                $errors[] = 'Could not save the uploaded file.';
            }
        }
    }
}

page_start(27, 'Upload CV (PDF & DOCS)', <<<'HTML'
Write PHP script to upload CV with following details:<br>
<strong>a.</strong> File type: PDF &amp; DOCS &nbsp; <strong>b.</strong> File size less than 1 MB
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>Upload CV Form</h3>
    <form method="post" enctype="multipart/form-data" class="stack">
      <div>
        <label for="cv" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px">Choose CV file</label>
        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
      </div>
      <button type="submit" class="btn primary">Upload CV</button>
    </form>
    <div class="note" style="margin-top:14px">Allowed types: <strong>PDF, DOC, DOCX</strong> · Maximum size: <strong>less than 1 MB</strong> (1,048,576 bytes).</div>
  </div>
  <div class="mini-card">
    <h3>Upload Result</h3>
    <?php if ($errors): ?>
      <div class="alert error" style="margin-top:0"><?= e(implode(' ', $errors)) ?></div>
    <?php elseif ($success): ?>
      <div class="alert success" style="margin-top:0">✓ CV uploaded successfully!</div>
      <table class="data compact-table mt-14">
        <tbody>
          <tr><th style="width:36%">Original file name</th><td class="mono"><?= e($success['original']) ?></td></tr>
          <tr><th>Detected MIME type</th><td class="mono"><?= e($success['type']) ?></td></tr>
          <tr><th>File size</th><td><?= e(number_format($success['size'] / 1024, 2)) ?> KB (<?= e($success['size']) ?> bytes)</td></tr>
          <tr><th>Stored path</th><td class="mono"><?= e($success['stored']) ?></td></tr>
          <tr><th>Status</th><td><span class="badge ok">Uploaded &amp; validated</span></td></tr>
        </tbody>
      </table>
    <?php else: ?>
      <p class="muted mb-0">Choose a PDF or DOC/DOCX file (less than 1 MB) and click <strong>Upload CV</strong>.</p>
    <?php endif; ?>
  </div>
</div>
<?php
demo_end();
page_end(27, 'Upload CV (PDF & DOCS)');
