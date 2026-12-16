<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (current_user() !== null) {
    redirect('index.php');
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['password_confirm'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3–30 characters: letters, numbers, or underscore.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $errors[] = 'That username or email is already registered.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
        start_session();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)db()->lastInsertId();
        flash('Welcome to NeonPlay, ' . $username . '!');
        redirect('index.php');
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card fade-in">
  <h1>Create your account</h1>
  <?php if ($errors): ?>
    <div class="form-errors"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" action="register.php">
    <?= csrf_field() ?>
    <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= e($username) ?>" required autocomplete="username"></div>
    <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($email) ?>" required autocomplete="email"></div>
    <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" required autocomplete="new-password"><p class="help">At least 8 characters.</p></div>
    <div class="field"><label for="password_confirm">Confirm password</label><input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit" style="width:100%">Register</button>
  </form>
  <p class="help">Already have an account? <a href="login.php">Login</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
