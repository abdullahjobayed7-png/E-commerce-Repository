<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (current_user() !== null) {
    redirect('index.php');
}

$errors = [];
$identifier = '';
$next = safe_next($_GET['next'] ?? $_POST['next'] ?? null);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    start_session();

    $lockedUntil = (int)($_SESSION['login_locked_until'] ?? 0);
    if ($lockedUntil > time()) {
        $errors[] = 'Too many failed attempts. Please wait a few minutes and try again.';
    } else {
        $identifier = trim((string)($_POST['identifier'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = db()->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, (string)$user['password_hash'])) {
            unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            flash('Welcome back, ' . $user['username'] . '!');
            redirect($next);
        }

        $_SESSION['login_attempts'] = (int)($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= 5) {
            $_SESSION['login_locked_until'] = time() + 300;
            $_SESSION['login_attempts'] = 0;
            $errors[] = 'Too many failed attempts. Login is locked for 5 minutes.';
        } else {
            $errors[] = 'Invalid username/email or password.';
        }
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card fade-in">
  <h1>Login</h1>
  <?php if ($errors): ?>
    <div class="form-errors"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" action="login.php">
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <div class="field"><label for="identifier">Username or email</label><input type="text" id="identifier" name="identifier" value="<?= e($identifier) ?>" required autocomplete="username"></div>
    <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" required autocomplete="current-password"></div>
    <button class="btn btn-primary" type="submit" style="width:100%">Login</button>
  </form>
  <p class="help">New here? <a href="register.php">Create an account</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
