<?php
require_once 'includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$pass) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($pass !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $hash]);
            session_regenerate_id(true);
            $_SESSION['user_id']    = $pdo->lastInsertId();
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $redirect);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account — JerseyStore</title>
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
      <p>Create Your Elite Account</p>
    </div>
    <div class="auth-tabs">
      <a href="user_login.php" class="auth-tab">Sign In</a>
      <a href="register.php" class="auth-tab active">Create Account</a>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="form-card">
      <form action="register.php" method="POST">
        <div class="form-group">
          <label class="form-label"><i class="fas fa-user"></i> Full Name *</label>
          <input type="text" name="name" class="form-control" required placeholder="Your full name"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" autofocus>
        </div>
        <div class="form-group">
          <label class="form-label"><i class="fas fa-envelope"></i> Email Address *</label>
          <input type="email" name="email" class="form-control" required placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label"><i class="fas fa-phone"></i> Phone Number</label>
          <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label"><i class="fas fa-lock"></i> Password *</label>
          <input type="password" name="password" class="form-control" required placeholder="Min. 6 characters">
        </div>
        <div class="form-group">
          <label class="form-label"><i class="fas fa-lock"></i> Confirm Password *</label>
          <input type="password" name="confirm_password" class="form-control" required placeholder="Repeat password">
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">
          Create Account <i class="fas fa-arrow-right" style="margin-left:.5rem;"></i>
        </button>
      </form>
    </div>
    <p class="auth-footer">Already have an account? <a href="user_login.php">Sign in</a></p>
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
