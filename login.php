<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$error = '';

try {
    $pdo = new PDO("mysql:host=localhost;dbname=jerseystore_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$user]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    if($admin && password_verify($pass, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $admin['username'];
        header('Location: /jerseystore/admin/index.php');
        exit;
    } else {
        $error = 'Invalid credentials!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — JerseyStore</title>
    <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #111827, #0B0F19);
            display: flex; align-items: center; justify-content: center; min-height: 100vh;
        }
        .login-card {
            background: var(--clr-secondary); border: 1px solid var(--clr-border);
            border-radius: var(--radius-lg); padding: 3.5rem 3rem; width: 420px;
            box-shadow: var(--shadow-lg);
        }
        .login-logo { text-align: center; margin-bottom: 2.5rem; }
        .login-logo .logo { font-size: 2rem; justify-content: center; }
        .error-msg {
            background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444; padding: 1rem; border-radius: var(--radius-sm);
            margin-bottom: 2rem; font-size: 0.875rem; display: flex; align-items: center; gap: 0.75rem;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        <a href="/jerseystore/" class="logo">
            <i class="fas fa-futbol"></i>
            Jersey<span class="logo-dot">Store</span>
        </a>
        <div style="color:var(--clr-text-muted); font-size:0.75rem; margin-top:0.5rem; text-transform:uppercase; letter-spacing:2px; font-weight:700;">Admin Secure Access</div>
    </div>

    <?php if($error): ?>
    <div class="error-msg">
        <i class="fas fa-circle-exclamation"></i> <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter admin username" required autofocus>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" style="margin-top:1rem; padding:1rem;">
            Sign In <i class="fas fa-arrow-right" style="margin-left:0.5rem;"></i>
        </button>
    </form>
    
    <div style="text-align:center; margin-top:2.5rem;">
        <a href="/jerseystore/" style="color:var(--clr-text-muted); font-size:0.85rem; font-weight:500;">
            <i class="fas fa-chevron-left" style="font-size:0.7rem; margin-right:0.4rem;"></i> Back to Storefront
        </a>
    </div>
</div>
</body>
</html>