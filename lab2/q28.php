<?php
require_once __DIR__ . '/common.php';

$uploadDir = __DIR__ . '/uploads/profiles';
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['profile']) || $_FILES['profile']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Please choose a profile image to upload.';
    } else {
        $file = $_FILES['profile'];
        $originalName = $file['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['png', 'jpg', 'jpeg'];
        $maxSize = 500 * 1024; // 500 KB

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowedMimes = ['image/png', 'image/jpeg'];

        if (!in_array($extension, $allowedExtensions, true)) {
            $errors[] = 'Invalid file type. Only PNG and JPEG images are allowed.';
        } elseif ($file['size'] >= $maxSize) {
            $errors[] = 'Image size must be less than 500 KB.';
        } elseif (!in_array($mime, $allowedMimes, true)) {
            $errors[] = 'File content is not a valid PNG or JPEG image.';
        } else {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $safeName = 'profile_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $extension;
            $destination = $uploadDir . '/' . $safeName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $success = [
                    'original' => $originalName,
                    'stored' => 'uploads/profiles/' . $safeName,
                    'type' => $mime,
                    'size' => $file['size'],
                ];
            } else {
                $errors[] = 'Could not save the uploaded image.';
            }
        }
    }
}

page_start(28, 'Upload Profile Image (PNG & JPEG)', <<<'HTML'
Write PHP script to upload Profile Image with following details:<br>
<strong>a.</strong> File type: PNG &amp; JPEG &nbsp; <strong>b.</strong> File size less than 500 KB
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>Upload Profile Image</h3>
    <form method="post" enctype="multipart/form-data" class="stack">
      <div>
        <label for="profile" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px">Choose image file</label>
        <input type="file" id="profile" name="profile" accept=".png,.jpg,.jpeg,image/png,image/jpeg">
      </div>
      <button type="submit" class="btn primary">Upload Profile Image</button>
    </form>
    <div class="note" style="margin-top:14px">Allowed types: <strong>PNG, JPG, JPEG</strong> · Maximum size: <strong>less than 500 KB</strong> (512,000 bytes).</div>
  </div>
  <div class="mini-card">
    <h3>Upload Result</h3>
    <?php if ($errors): ?>
      <div class="alert error" style="margin-top:0"><?= e(implode(' ', $errors)) ?></div>
    <?php elseif ($success): ?>
      <div class="alert success" style="margin-top:0">✓ Profile image uploaded successfully!</div>
      <div style="display:flex;gap:18px;align-items:flex-start;margin-top:14px;min-width:0">
        <img src="<?= e($success['stored']) ?>" alt="Uploaded profile image" style="flex:0 0 auto;width:160px;height:160px;object-fit:cover;border-radius:16px;border:1px solid var(--line);box-shadow:0 8px 20px rgba(23,32,51,.12)">
        <div style="flex:1;min-width:0">
          <table class="data compact-table" style="width:100%;table-layout:fixed">
            <tbody>
              <tr><th style="width:36%">Original file name</th><td class="mono" style="word-break:break-word"><?= e($success['original']) ?></td></tr>
              <tr><th>Detected MIME type</th><td class="mono"><?= e($success['type']) ?></td></tr>
              <tr><th>File size</th><td><?= e(number_format($success['size'] / 1024, 2)) ?> KB (<?= e($success['size']) ?> bytes)</td></tr>
              <tr><th>Stored path</th><td class="mono" style="word-break:break-all;font-size:11px"><?= e($success['stored']) ?></td></tr>
              <tr><th>Status</th><td><span class="badge ok">Uploaded &amp; validated</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    <?php else: ?>
      <p class="muted mb-0">Choose a PNG or JPEG image (less than 500 KB) and click <strong>Upload Profile Image</strong>.</p>
    <?php endif; ?>
  </div>
</div>
<?php
demo_end();
page_end(28, 'Upload Profile Image (PNG & JPEG)');
