<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$pdo = db();
$errors = [];
$message = '';

$courseForm = ['id' => '', 'title' => '', 'duration' => '', 'status' => 'Active'];
$studentForm = [
    'id' => '', 'name' => '', 'course_id' => '', 'fee' => '', 'rollno' => '',
    'phone' => '', 'address' => '', 'dob' => '', 'status' => 'Active',
];

// Master course rows for dropdown
$courseRows = $pdo->query('SELECT * FROM courses ORDER BY id ASC')->fetchAll();

// Delete course (GET)
if (isset($_GET['delete_course']) && ctype_digit((string)$_GET['delete_course'])) {
    try {
        $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
        $stmt->execute([(int)$_GET['delete_course']]);
        $message = $stmt->rowCount() ? 'Course deleted successfully.' : 'Course not found.';
    } catch (PDOException $ex) {
        $errors[] = 'Cannot delete this course: students are enrolled in it (foreign key constraint). Delete or move those students first.';
    }
    $courseRows = $pdo->query('SELECT * FROM courses ORDER BY id ASC')->fetchAll();
}

// Delete student (GET)
if (isset($_GET['delete_student']) && ctype_digit((string)$_GET['delete_student'])) {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([(int)$_GET['delete_student']]);
    $message = $stmt->rowCount() ? 'Student deleted successfully.' : 'Student not found.';
}

// Load course for editing
if (isset($_GET['edit_course']) && ctype_digit((string)$_GET['edit_course'])) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
    $stmt->execute([(int)$_GET['edit_course']]);
    $row = $stmt->fetch();
    if ($row) {
        $courseForm = [
            'id' => $row['id'], 'title' => $row['title'],
            'duration' => $row['duration'], 'status' => $row['status'],
        ];
    }
}

// Load student for editing
if (isset($_GET['edit_student']) && ctype_digit((string)$_GET['edit_student'])) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([(int)$_GET['edit_student']]);
    $row = $stmt->fetch();
    if ($row) {
        $studentForm = [
            'id' => $row['id'], 'name' => $row['name'], 'course_id' => $row['course_id'],
            'fee' => $row['fee'], 'rollno' => $row['rollno'], 'phone' => $row['phone'],
            'address' => $row['address'], 'dob' => $row['dob'], 'status' => $row['status'],
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $now = date('Y-m-d H:i:s');

    if ($action === 'save_course') {
        $courseForm = [
            'id' => trim((string)($_POST['id'] ?? '')),
            'title' => trim((string)($_POST['title'] ?? '')),
            'duration' => trim((string)($_POST['duration'] ?? '')),
            'status' => trim((string)($_POST['status'] ?? 'Active')),
        ];
        if ($courseForm['title'] === '') $errors[] = 'Course title is required.';
        if ($courseForm['duration'] === '') $errors[] = 'Course duration is required.';
        if (!in_array($courseForm['status'], ['Active', 'Inactive'], true)) $errors[] = 'Course status must be Active or Inactive.';

        if (!$errors) {
            if ($courseForm['id'] !== '') {
                $stmt = $pdo->prepare('UPDATE courses SET title = ?, duration = ?, status = ?, updated_at = ? WHERE id = ?');
                $stmt->execute([$courseForm['title'], $courseForm['duration'], $courseForm['status'], $now, (int)$courseForm['id']]);
                $message = 'Course updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO courses (title, duration, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$courseForm['title'], $courseForm['duration'], $courseForm['status'], $now, $now]);
                $message = 'Course added successfully.';
            }
            $courseForm = ['id' => '', 'title' => '', 'duration' => '', 'status' => 'Active'];
        }
    } elseif ($action === 'save_student') {
        foreach ($studentForm as $k => $default) {
            $studentForm[$k] = trim((string)($_POST[$k] ?? $default));
        }
        if ($studentForm['name'] === '') $errors[] = 'Student name is required.';
        $cid = (int)$studentForm['course_id'];
        if ($cid <= 0 || !$pdo->query("SELECT id FROM courses WHERE id = {$cid}")->fetch()) {
            $errors[] = 'Please select a valid course.';
        }
        if ($studentForm['fee'] === '' || !is_numeric($studentForm['fee']) || (float)$studentForm['fee'] < 0) {
            $errors[] = 'Fee must be a non-negative number.';
        }
        if ($studentForm['rollno'] === '') {
            $errors[] = 'Roll number is required.';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM students WHERE rollno = ? AND id <> ?');
            $stmt->execute([$studentForm['rollno'], (int)($studentForm['id'] ?: 0)]);
            if ($stmt->fetch()) $errors[] = 'Roll number already exists.';
        }
        if (!preg_match('/^\d{10}$/', $studentForm['phone'])) $errors[] = 'Phone must be exactly 10 digits.';
        if ($studentForm['address'] === '') $errors[] = 'Address is required.';
        if ($studentForm['dob'] === '' || !DateTime::createFromFormat('Y-m-d', $studentForm['dob'])) $errors[] = 'Date of birth must be a valid date.';
        if (!in_array($studentForm['status'], ['Active', 'Inactive'], true)) $errors[] = 'Student status must be Active or Inactive.';

        if (!$errors) {
            if ($studentForm['id'] !== '') {
                $stmt = $pdo->prepare('UPDATE students SET name = ?, course_id = ?, fee = ?, rollno = ?, phone = ?, address = ?, dob = ?, status = ?, updated_at = ? WHERE id = ?');
                $stmt->execute([$studentForm['name'], $cid, $studentForm['fee'], $studentForm['rollno'], $studentForm['phone'], $studentForm['address'], $studentForm['dob'], $studentForm['status'], $now, (int)$studentForm['id']]);
                $message = 'Student updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$studentForm['name'], $cid, $studentForm['fee'], $studentForm['rollno'], $studentForm['phone'], $studentForm['address'], $studentForm['dob'], $studentForm['status'], $now, $now]);
                $message = 'Student added successfully.';
            }
            $studentForm = ['id' => '', 'name' => '', 'course_id' => '', 'fee' => '', 'rollno' => '', 'phone' => '', 'address' => '', 'dob' => '', 'status' => 'Active'];
        }
    }
}

$courseRows = $pdo->query('SELECT * FROM courses ORDER BY id ASC')->fetchAll();
$studentRows = $pdo->query('SELECT s.*, c.title AS course_title FROM students s JOIN courses c ON c.id = s.course_id ORDER BY s.id DESC')->fetchAll();

page_start(31, 'MySQL CRUD · Courses & Students', <<<'HTML'
Write PHP program to perform CRUD operation for the following tables.<br>
<strong>courses:</strong> <span class="mono">id, title, duration, status, created_at, updated_at</span><br>
<strong>students:</strong> <span class="mono">id, name, course_id (foreign key), fee, rollno, phone, address, dob, status, created_at, updated_at</span>
HTML, 'page-wide');
demo_start();
?>
<style>
  .page-wide .question-card { padding: 16px 22px; }
  .page-wide .question-card h1 { font-size: 24px; margin: 4px 0; }
  .page-wide .question { font-size: 14px; }
  .page-wide .demo { padding: 16px 18px; }
  .page-wide .demo h2 { margin-bottom: 10px; }
  .q31-col { display: grid; gap: 10px; }
  .q31-col .mini-card { padding: 10px 12px; }
  .q31-col .mini-card h3 { margin-bottom: 7px; font-size: 11px; }
  .q31-table { font-size: 11.5px; }
  .q31-table th, .q31-table td { padding: 5px 6px; }
  .q31-table .btn { padding: 3px 6px; font-size: 10.5px; border-radius: 6px; }
</style>

<?php if ($message): ?><div class="alert success" style="margin-top:0;margin-bottom:8px;padding:8px 12px"><?= e($message) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert error" style="margin-top:0;margin-bottom:8px;padding:8px 12px"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<div class="two-col even">
  <!-- COURSES -->
  <div class="q31-col">
    <div class="mini-card">
      <h3><?= $courseForm['id'] !== '' ? 'Edit Course #' . e($courseForm['id']) : 'Add Course' ?></h3>
      <form method="post" class="form-compact" style="grid-template-columns:1.4fr .9fr .8fr auto;gap:8px;align-items:end">
        <input type="hidden" name="action" value="save_course">
        <input type="hidden" name="id" value="<?= e($courseForm['id']) ?>">
        <div>
          <label for="title">Title</label>
          <input type="text" id="title" name="title" value="<?= e($courseForm['title']) ?>" placeholder="e.g. BCA">
        </div>
        <div>
          <label for="duration">Duration</label>
          <input type="text" id="duration" name="duration" value="<?= e($courseForm['duration']) ?>" placeholder="4 Years">
        </div>
        <div>
          <label for="course_status">Status</label>
          <select id="course_status" name="status">
            <option value="Active" <?= $courseForm['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
            <option value="Inactive" <?= $courseForm['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
        <div class="actions">
          <button type="submit" class="btn primary"><?= $courseForm['id'] !== '' ? 'Update' : 'Add Course' ?></button>
          <?php if ($courseForm['id'] !== ''): ?><a class="btn ghost" href="q31.php">Cancel</a><?php endif; ?>
        </div>
      </form>
    </div>
    <div class="mini-card">
      <h3>Courses Table</h3>
      <div class="table-wrap" style="margin-top:0">
        <table class="data compact-table q31-table">
          <thead><tr><th>ID</th><th>Title</th><th>Duration</th><th>Status</th><th>Created / Updated</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($courseRows as $c): ?>
            <tr>
              <td><?= e($c['id']) ?></td>
              <td style="font-weight:700"><?= e($c['title']) ?></td>
              <td><?= e($c['duration']) ?></td>
              <td><span class="badge <?= $c['status'] === 'Active' ? 'ok' : 'warn' ?>"><?= e($c['status']) ?></span></td>
              <td class="mono" style="font-size:10px"><?= e($c['created_at']) ?><br><?= e($c['updated_at']) ?></td>
              <td><div class="actions">
                <a class="btn ghost" href="q31.php?edit_course=<?= e($c['id']) ?>">Edit</a>
                <a class="btn danger" href="q31.php?delete_course=<?= e($c['id']) ?>" onclick="return confirm('Delete this course?')">Delete</a>
              </div></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- STUDENTS -->
  <div class="q31-col">
    <div class="mini-card">
      <h3><?= $studentForm['id'] !== '' ? 'Edit Student #' . e($studentForm['id']) : 'Add Student' ?></h3>
      <form method="post" class="form-compact" style="grid-template-columns:1.2fr 1fr .8fr .8fr;gap:7px">
        <input type="hidden" name="action" value="save_student">
        <input type="hidden" name="id" value="<?= e($studentForm['id']) ?>">
        <div><label for="s_name">Name</label><input type="text" id="s_name" name="name" value="<?= e($studentForm['name']) ?>" placeholder="Student name"></div>
        <div><label for="s_course">Course (FK)</label>
          <select id="s_course" name="course_id">
            <option value="">-- Select --</option>
            <?php foreach ($courseRows as $c): ?>
              <option value="<?= e($c['id']) ?>" <?= (string)$studentForm['course_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div><label for="s_fee">Fee</label><input type="number" step="0.01" min="0" id="s_fee" name="fee" value="<?= e($studentForm['fee']) ?>" placeholder="85000"></div>
        <div><label for="s_roll">Roll No</label><input type="text" id="s_roll" name="rollno" value="<?= e($studentForm['rollno']) ?>" placeholder="BCA-010"></div>
        <div><label for="s_phone">Phone</label><input type="text" id="s_phone" name="phone" value="<?= e($studentForm['phone']) ?>" placeholder="98xxxxxxxx"></div>
        <div><label for="s_dob">DOB</label><input type="date" id="s_dob" name="dob" value="<?= e($studentForm['dob']) ?>"></div>
        <div><label for="s_status">Status</label>
          <select id="s_status" name="status">
            <option value="Active" <?= $studentForm['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
            <option value="Inactive" <?= $studentForm['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
        <div><label for="s_address">Address</label><input type="text" id="s_address" name="address" value="<?= e($studentForm['address']) ?>" placeholder="City"></div>
        <div class="full actions">
          <button type="submit" class="btn primary"><?= $studentForm['id'] !== '' ? 'Update Student' : 'Add Student' ?></button>
          <?php if ($studentForm['id'] !== ''): ?><a class="btn ghost" href="q31.php">Cancel</a><?php endif; ?>
        </div>
      </form>
    </div>
    <div class="mini-card">
      <h3>Students Table</h3>
      <div class="table-wrap" style="margin-top:0">
        <table class="data compact-table q31-table">
          <thead><tr><th>ID</th><th>Name / Address / DOB</th><th>Course</th><th>Fee</th><th>Roll</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($studentRows as $s): ?>
            <tr>
              <td><?= e($s['id']) ?></td>
              <td style="font-weight:700"><?= e($s['name']) ?><div class="small-muted" style="font-weight:400;font-size:10px"><?= e($s['address']) ?> · <?= e($s['dob']) ?></div></td>
              <td><?= e($s['course_title']) ?></td>
              <td class="num"><?= e(number_format((float)$s['fee'], 0)) ?></td>
              <td class="mono"><?= e($s['rollno']) ?></td>
              <td class="mono"><?= e($s['phone']) ?></td>
              <td><span class="badge <?= $s['status'] === 'Active' ? 'ok' : 'warn' ?>"><?= e($s['status']) ?></span></td>
              <td><div class="actions">
                <a class="btn ghost" href="q31.php?edit_student=<?= e($s['id']) ?>">Edit</a>
                <a class="btn danger" href="q31.php?delete_student=<?= e($s['id']) ?>" onclick="return confirm('Delete this student?')">Delete</a>
              </div></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="note" style="font-size:11.5px;margin-top:8px">CRUD: add records with the forms, list records in the tables, update with Edit, delete with Delete. <span class="mono">students.course_id</span> is a foreign key referencing <span class="mono">courses.id</span> (a course with enrolled students cannot be deleted).</div>
<?php
demo_end();
page_end(31, 'MySQL CRUD · Courses & Students');
