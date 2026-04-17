<?php
require_once '../includes/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$recentOrders  = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <title>Dashboard — JerseyStore Admin</title>
  <link rel="stylesheet" href="/jerseystore/assets/css/style.css">
  <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-layout">

<aside class="admin-sidebar" id="adminSidebar">
  <div class="admin-sidebar-logo">
    <a href="/jerseystore/" class="logo" style="font-size:1.4rem;">
      <i class="fas fa-futbol"></i>
      Jersey<span class="logo-dot">Store</span>
    </a>
    <div class="admin-sidebar-label">Elite Control</div>
  </div>
  <nav class="admin-nav">
    <a href="index.php" class="admin-nav-link active"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
    <a href="products.php" class="admin-nav-link"><i class="fas fa-shirt"></i> <span>Products</span></a>
    <a href="add_product.php" class="admin-nav-link"><i class="fas fa-plus-circle"></i> <span>Add Product</span></a>
    <a href="categories.php" class="admin-nav-link"><i class="fas fa-tags"></i> <span>Categories</span></a>
    <a href="orders.php" class="admin-nav-link"><i class="fas fa-receipt"></i> <span>Orders</span></a>
    <div class="admin-nav-spacer"></div>
    <a href="/jerseystore/" target="_blank" class="admin-nav-link"><i class="fas fa-eye"></i> <span>View Store</span></a>
    <a href="logout.php" class="admin-nav-link" style="color:var(--clr-red);"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
  </nav>
</aside>

<main class="admin-main">
  <header class="admin-header">
    <div style="display:flex;align-items:center;gap:1rem;">
      <button class="btn btn-ghost btn-sm" onclick="toggleAdminSidebar()" style="display:none;" id="adminMenuBtn">
        <i class="fas fa-bars"></i>
      </button>
      <div>
        <h1>Dashboard</h1>
        <p>Welcome back, <strong style="color:var(--clr-accent);"><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></p>
      </div>
    </div>
    <div class="admin-user-badge">
      <div class="admin-user-dot"></div>
      <span style="font-size:.78rem;font-weight:700;color:var(--clr-text-muted);text-transform:uppercase;letter-spacing:.08em;">Admin</span>
    </div>
  </header>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card reveal">
      <div class="stat-icon"><i class="fas fa-receipt"></i></div>
      <div class="stat-info">
        <h3><?= $totalOrders ?></h3>
        <p>Total Orders</p>
      </div>
    </div>
    <div class="stat-card reveal d1">
      <div class="stat-icon"><i class="fas fa-shirt"></i></div>
      <div class="stat-info">
        <h3><?= $totalProducts ?></h3>
        <p>Products</p>
      </div>
    </div>
    <div class="stat-card reveal d2">
      <div class="stat-icon"><i class="fas fa-users"></i></div>
      <div class="stat-info">
        <h3><?= $totalUsers ?></h3>
        <p>Registered Users</p>
      </div>
    </div>
    <div class="stat-card reveal d3">
      <div class="stat-icon"><i class="fas fa-indian-rupee-sign"></i></div>
      <div class="stat-info">
        <h3>&#8377;<?= number_format($totalRevenue) ?></h3>
        <p>Total Revenue</p>
      </div>
    </div>
    <div class="stat-card reveal d4">
      <div class="stat-icon" style="background:rgba(245,158,11,.1);border-color:rgba(245,158,11,.2);"><i class="fas fa-clock" style="color:#f59e0b;"></i></div>
      <div class="stat-info">
        <h3 style="color:#f59e0b;"><?= $pendingOrders ?></h3>
        <p>Pending Orders</p>
      </div>
    </div>
  </div>

  <!-- Recent Orders -->
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
    <h2 style="font-size:1.1rem;text-transform:uppercase;letter-spacing:.08em;color:var(--clr-white);">Recent Orders</h2>
    <a href="orders.php" class="btn btn-outline btn-sm">View All <i class="fas fa-arrow-right"></i></a>
  </div>
  <div class="table-container reveal">
    <table>
      <thead>
        <tr>
          <th>Order</th>
          <th>Customer</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($recentOrders)): ?>
        <tr><td colspan="6" style="text-align:center;padding:3rem;color:var(--clr-text-muted);">No orders yet.</td></tr>
      <?php else: ?>
        <?php foreach ($recentOrders as $o):
          $statusColors = ['delivered'=>'#22c55e','pending'=>'#f59e0b','shipped'=>'#60a5fa','processing'=>'#a78bfa','cancelled'=>'#ef4444'];
          $sc = $statusColors[$o['status']] ?? 'var(--clr-text-muted)';
        ?>
        <tr>
          <td><span style="font-weight:900;color:var(--clr-accent);">#<?= $o['id'] ?></span></td>
          <td>
            <div style="font-weight:700;color:var(--clr-white);"><?= htmlspecialchars($o['customer_name']) ?></div>
            <div style="font-size:.75rem;color:var(--clr-text-muted);"><?= htmlspecialchars($o['customer_phone']) ?></div>
          </td>
          <td style="font-weight:800;color:var(--clr-white);">&#8377;<?= number_format($o['total_price']) ?></td>
          <td>
            <span style="font-size:.65rem;padding:4px 12px;border-radius:var(--radius-full);font-weight:800;letter-spacing:.08em;color:<?= $sc ?>;border:1px solid <?= $sc ?>;text-transform:uppercase;background:rgba(0,0,0,.3);">
              <?= $o['status'] ?>
            </span>
          </td>
          <td style="font-size:.8rem;"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
          <td>
            <a href="orders.php" class="btn btn-edit btn-sm"><i class="fas fa-eye"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
