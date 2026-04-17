<?php
require_once 'includes/db.php';
$error   = '';
$message = '';

if (isset($_SESSION['login_message'])) {
    $message = $_SESSION['login_message'];
    unset($_SESSION['login_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt  = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
        unset($_SESSION['redirect_after_login']);
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Invalid email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — JerseyStore</title>
  <link rel="stylesheet" href="/jerseystore/assets/css/style.css">
  <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="page-loader" id="pageLoader"><div class="loader-ring"></div></div>
<div class="auth-wrap">
  <div class="auth-box">
    <div class="auth-logo">
      <a href="/jerseystore/" class="logo">
        <i class="fas fa-futbol"></i> Jersey<span class="logo-dot">Store</span>
      </a>
      <p>Sign in to your account</p>
    </div>
    <div class="auth-tabs">
      <a href="user_login.php" class="auth-tab active">Sign In</a>
      <a href="register.php" class="auth-tab">Create Account</a>
    </div>
    <?php if ($message): ?>
      <div class="alert alert-error"><i class="fas fa-circle-info"></i> <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="form-card">
      <form action="user_login.php" method="POST">
        <div class="form-group">
          <label class="form-label"><i class="fas fa-envelope"></i> Email Address</label>
          <input type="email" name="email" class="form-control" required placeholder="you@example.com" autofocus
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label"><i class="fas fa-lock"></i> Password</label>
          <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">
          Sign In <i class="fas fa-arrow-right" style="margin-left:.5rem;"></i>
        </button>
      </form>
    </div>
    <p class="auth-footer">Don't have an account? <a href="register.php">Create one</a></p>
    <p style="text-align:center;margin-top:.5rem;">
      <a href="/jerseystore/" style="color:var(--clr-text-muted);font-size:.82rem;">
        <i class="fas fa-chevron-left" style="font-size:.7rem;margin-right:.4rem;"></i> Return to Store
      </a>
    </p>
  </div>
</div>
<script>
window.addEventListener('load', () => {
  const l = document.getElementById('pageLoader');
  if (l) setTimeout(() => l.classList.add('hidden'), 300);
});
</script>
</body>
</html>
