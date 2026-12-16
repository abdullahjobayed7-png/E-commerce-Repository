<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$user = require_login();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $current = (string)($_POST['current_password'] ?? '');
    $new = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['new_password_confirm'] ?? '');

    $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([(int)$user['id']]);
    $hash = (string)$stmt->fetchColumn();

    if (!password_verify($current, $hash)) {
        $errors[] = 'Your current password is incorrect.';
    }
    if (strlen($new) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }
    if ($new !== $confirm) {
        $errors[] = 'New passwords do not match.';
    }

    if (!$errors) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), (int)$user['id']]);
        flash('Your password has been changed.');
        redirect('profile.php');
    }
}

$pageTitle = 'Profile';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card wide fade-in">
  <h1>My Profile</h1>
  <dl class="detail-list">
    <dt>Username</dt><dd><?= e($user['username']) ?></dd>
    <dt>Email</dt><dd><?= e($user['email']) ?></dd>
    <dt>Role</dt><dd><?= e(ucfirst((string)$user['role'])) ?></dd>
    <dt>Member since</dt><dd><?= e(format_date($user['created_at'])) ?></dd>
  </dl>

  <h2 class="section-title">Change password</h2>
  <?php if ($errors): ?>
    <div class="form-errors"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" action="profile.php">
    <?= csrf_field() ?>
    <div class="field"><label for="current_password">Current password</label><input type="password" id="current_password" name="current_password" required autocomplete="current-password"></div>
    <div class="field"><label for="new_password">New password</label><input type="password" id="new_password" name="new_password" required autocomplete="new-password"></div>
    <div class="field"><label for="new_password_confirm">Confirm new password</label><input type="password" id="new_password_confirm" name="new_password_confirm" required autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit">Change Password</button>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
