<?php
require_once __DIR__ . '/common.php';

$to = $_POST['to'] ?? 'rupesh@example.com';
$subject = $_POST['subject'] ?? 'Lab 2 Email Notification Test';
$body = $_POST['message'] ?? "Hello,\nThis is a server-side email notification sent using PHP mail() from the Scripting Language Lab.\nRegards,\nRupesh Karki";
$errors = [];
$result = null;
$preview = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = trim($to);
    $subject = trim($subject);
    $body = trim($body);

    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid recipient email address.';
    }
    if ($subject === '') {
        $errors[] = 'Subject is required.';
    }
    if ($body === '') {
        $errors[] = 'Message body is required.';
    }

    if (!$errors) {
        $from = 'no-reply@scriptinglab.local';
        $headers = "From: Scripting Language Lab <{$from}>\r\n" .
                   "Reply-To: {$from}\r\n" .
                   "Content-Type: text/plain; charset=UTF-8\r\n";
        $preview = "To: {$to}\nSubject: {$subject}\n\n{$body}";

        // Try PHP mail(); on local XAMPP without an SMTP server, save to outbox as a fallback.
        $sent = @mail($to, $subject, $body, $headers);
        if ($sent) {
            $result = ['type' => 'success', 'message' => 'Email notification sent to ' . $to . ' using PHP mail().'];
        } else {
            $outbox = __DIR__ . '/outbox';
            if (!is_dir($outbox)) {
                mkdir($outbox, 0775, true);
            }
            $filename = 'email_' . date('Ymd_His') . '_' . bin2hex(random_bytes(2)) . '.eml';
            $eml = "To: {$to}\r\nSubject: {$subject}\r\n{$headers}\r\n{$body}\r\n";
            file_put_contents($outbox . '/' . $filename, $eml);
            $result = [
                'type' => 'success',
                'message' => 'Local SMTP is not configured, so the email notification was generated and saved to the outbox: outbox/' . $filename,
            ];
        }
    }
}

page_start(33, 'Send Email Notification', <<<'HTML'
Write a server-side script to send email notification for specified email address.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>Email Form</h3>
    <form method="post" class="stack">
      <div>
        <label for="to" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Recipient Email</label>
        <input type="email" id="to" name="to" value="<?= e($to) ?>">
      </div>
      <div>
        <label for="subject" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Subject</label>
        <input type="text" id="subject" name="subject" value="<?= e($subject) ?>">
      </div>
      <div>
        <label for="message" style="font-size:12.5px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">Message</label>
        <textarea id="message" name="message" rows="5"><?= e($body) ?></textarea>
      </div>
      <button type="submit" class="btn primary">Send Email Notification</button>
    </form>
  </div>
  <div class="mini-card">
    <h3>Server-side Result</h3>
    <?php if ($errors): ?>
      <div class="alert error" style="margin-top:0"><?= e(implode(' ', $errors)) ?></div>
    <?php elseif ($result): ?>
      <div class="alert success" style="margin-top:0">✓ <?= e($result['message']) ?></div>
      <table class="data compact-table mt-14">
        <tbody>
          <tr><th style="width:32%">To</th><td class="mono"><?= e($to) ?></td></tr>
          <tr><th>Subject</th><td><?= e($subject) ?></td></tr>
          <tr><th>Method</th><td class="mono">PHP mail() + local outbox fallback</td></tr>
          <tr><th>Headers</th><td class="mono" style="font-size:11px">From: no-reply@scriptinglab.local<br>Content-Type: text/plain; charset=UTF-8</td></tr>
        </tbody>
      </table>
      <div class="output">
        <h3>Email Preview</h3>
        <pre class="result-pre"><?= e($preview) ?></pre>
      </div>
    <?php else: ?>
      <p class="muted mb-0">Enter recipient email, subject and message, then click <strong>Send Email Notification</strong>. The script uses PHP <span class="mono">mail()</span>; if local SMTP is unavailable, it saves the email to the local outbox folder so delivery can be demonstrated.</p>
    <?php endif; ?>
  </div>
</div>
<?php
demo_end();
page_end(33, 'Send Email Notification');
