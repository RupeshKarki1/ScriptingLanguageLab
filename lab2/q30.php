<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$pdo = db();
$errors = [];
$message = '';
$editing = null;
$imageDir = __DIR__ . '/uploads/records';

// Delete record (GET)
if (isset($_GET['delete']) && ctype_digit((string)$_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM records WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    $message = $stmt->rowCount() ? 'Record deleted successfully.' : 'Record not found.';
}

// Edit record (GET)
if (isset($_GET['edit']) && ctype_digit((string)$_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM records WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editing = $stmt->fetch() ?: null;
}

// Save record (POST: insert or update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : null;
    $name = trim((string)($_POST['name'] ?? ''));
    $rank = trim((string)($_POST['rank'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'Active'));

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($rank === '') {
        $errors[] = 'Rank is required.';
    }
    if (!in_array($status, ['Active', 'Inactive'], true)) {
        $errors[] = 'Status must be Active or Inactive.';
    }

    // Optional image upload (PNG/JPEG, < 1 MB)
    $imagePath = null;
    $hasUpload = isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK;
    if ($hasUpload) {
        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($ext, ['png', 'jpg', 'jpeg'], true) || !in_array($mime, ['image/png', 'image/jpeg'], true)) {
            $errors[] = 'Image must be a valid PNG or JPEG file.';
        } elseif ($file['size'] >= 1024 * 1024) {
            $errors[] = 'Image size must be less than 1 MB.';
        } else {
            if (!is_dir($imageDir)) {
                mkdir($imageDir, 0775, true);
            }
            $safeName = 'record_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $imageDir . '/' . $safeName)) {
                $imagePath = 'uploads/records/' . $safeName;
            }
        }
    }

    if (!$errors) {
        $now = date('Y-m-d H:i:s');
        if ($id) {
            $oldStmt = $pdo->prepare('SELECT image FROM records WHERE id = ?');
            $oldStmt->execute([$id]);
            $old = $oldStmt->fetch();
            if (!$old) {
                $errors[] = 'Record to update was not found.';
            } else {
                $newImage = $imagePath ?? $old['image'];
                $stmt = $pdo->prepare('UPDATE records SET name = ?, `rank` = ?, status = ?, image = ?, updated_by = ?, updated_at = ? WHERE id = ?');
                $stmt->execute([$name, $rank, $status, $newImage, 'admin', $now, $id]);
                $message = 'Record updated successfully.';
                $editing = null;
            }
        } else {
            $stmt = $pdo->prepare('INSERT INTO records (name, `rank`, status, image, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$name, $rank, $status, $imagePath, 'admin', 'admin', $now, $now]);
            $message = 'Record added successfully.';
        }
    }
}

$records = $pdo->query('SELECT * FROM records ORDER BY id DESC')->fetchAll();

page_start(30, 'MySQL CRUD · Records', <<<'HTML'
Write a PHP script to validate, store, list, update and delete record from database using MySQL database with following fields:<br>
<span class="mono">id, name, rank, status, image, created_by, updated_by, created_at, updated_at</span>
HTML, 'page-wide');
demo_start();
?>
<?php if ($message): ?><div class="alert success" style="margin-top:0;margin-bottom:12px"><?= e($message) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert error" style="margin-top:0;margin-bottom:12px"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<div class="two-col" style="grid-template-columns:minmax(300px,.78fr) minmax(0,1.75fr)">
  <div class="mini-card">
    <h3><?= $editing ? 'Edit Record #' . e($editing['id']) : 'Add New Record' ?></h3>
    <form method="post" enctype="multipart/form-data" class="form-compact">
      <?php if ($editing): ?><input type="hidden" name="id" value="<?= e($editing['id']) ?>"><?php endif; ?>
      <div class="full">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= e($editing['name'] ?? '') ?>" placeholder="Full name">
      </div>
      <div>
        <label for="rank">Rank</label>
        <input type="text" id="rank" name="rank" value="<?= e($editing['rank'] ?? '') ?>" placeholder="e.g. Captain">
      </div>
      <div>
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="Active" <?= ($editing['status'] ?? 'Active') === 'Active' ? 'selected' : '' ?>>Active</option>
          <option value="Inactive" <?= ($editing['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
      <div class="full">
        <label for="image">Image (optional · PNG/JPG &lt; 1 MB)</label>
        <input type="file" id="image" name="image" accept=".png,.jpg,.jpeg,image/png,image/jpeg">
      </div>
      <div class="full actions">
        <button type="submit" class="btn primary"><?= $editing ? 'Update Record' : 'Add Record' ?></button>
        <?php if ($editing): ?><a class="btn ghost" href="q30.php">Cancel</a><?php endif; ?>
      </div>
    </form>
    <div class="note" style="font-size:12px">Created by / updated by are recorded as <span class="mono">admin</span> with current timestamps. Image is optional; on update the old image is kept if no new file is selected.</div>
  </div>

  <div class="mini-card">
    <h3>Records List (MySQL table: records)</h3>
    <div class="table-wrap" style="margin-top:0">
      <table class="data compact-table">
        <thead>
          <tr>
            <th>ID</th><th>Image</th><th>Name</th><th>Rank</th><th>Status</th>
            <th>Created By / At</th><th>Updated By / At</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$records): ?>
          <tr><td colspan="8" class="muted">No records found.</td></tr>
        <?php else: ?>
          <?php foreach ($records as $record): ?>
            <tr>
              <td><?= e($record['id']) ?></td>
              <td>
                <?php if ($record['image']): ?>
                  <img class="thumb" src="<?= e($record['image']) ?>" alt="Record image" style="width:36px;height:36px">
                <?php else: ?>
                  <span class="muted">—</span>
                <?php endif; ?>
              </td>
              <td style="font-weight:700"><?= e($record['name']) ?></td>
              <td><?= e($record['rank']) ?></td>
              <td><span class="badge <?= $record['status'] === 'Active' ? 'ok' : 'warn' ?>"><?= e($record['status']) ?></span></td>
              <td class="mono" style="font-size:11px"><?= e($record['created_by']) ?><br><?= e($record['created_at']) ?></td>
              <td class="mono" style="font-size:11px"><?= e($record['updated_by']) ?><br><?= e($record['updated_at']) ?></td>
              <td>
                <div class="actions">
                  <a class="btn ghost" href="q30.php?edit=<?= e($record['id']) ?>">Edit</a>
                  <a class="btn danger" href="q30.php?delete=<?= e($record['id']) ?>" onclick="return confirm('Delete this record?')">Delete</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="note" style="font-size:12px">CRUD operations: <strong>Create</strong> with the Add Record form, <strong>Read/List</strong> in the table, <strong>Update</strong> with Edit, and <strong>Delete</strong> with the Delete button.</div>
  </div>
</div>
<?php
demo_end();
page_end(30, 'MySQL CRUD · Records');
