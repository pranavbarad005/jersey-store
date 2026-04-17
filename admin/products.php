<?php
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $allProducts = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Exception $e) {
    $allProducts = [];
}

$latestProducts = array_slice($allProducts, 0, 5);
$previousProducts = array_slice($allProducts, 5);

function renderProductRow($p) {
    $imgHtml = !empty($p['image']) 
        ? '<img src="/jerseystore/assets/uploads/'.htmlspecialchars($p['image']).'" style="width:100%;height:100%;object-fit:contain;">'
        : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--clr-surface2);"><i class="fas fa-shirt" style="color:var(--clr-border2);"></i></div>';

    $name = htmlspecialchars($p['name'] ?? 'Unknown Product');
    $cat = htmlspecialchars($p['category'] ?? 'N/A');
    $club = htmlspecialchars($p['club'] ?? '-');
    $price = number_format($p['price'] ?? 0);
    $stock = (int)($p['stock'] ?? 0);
    $stockColor = $stock <= 5 ? 'var(--clr-red)' : 'var(--clr-text-muted)';
    
    $statusHtml = !empty($p['featured'])
        ? '<span style="color:var(--clr-accent);font-size:.65rem;font-weight:900;text-transform:uppercase;letter-spacing:.08em;background:rgba(212,175,55,.1);padding:4px 10px;border-radius:var(--r-full);border:1px solid var(--clr-border2);"><i class="fas fa-star"></i> Featured</span>'
        : '<span style="color:var(--clr-text-muted);font-size:.7rem;font-weight:700;text-transform:uppercase;">Standard</span>';

    $date = !empty($p['created_at']) ? date('M j, Y', strtotime($p['created_at'])) : '-';
    $id = htmlspecialchars($p['id'] ?? '');

    echo '<tr>';
    echo '<td><div style="width:52px;height:52px;border-radius:var(--r-sm);overflow:hidden;border:1px solid var(--clr-border);background:#fff;padding:4px;flex-shrink:0;">'.$imgHtml.'</div></td>';
    echo '<td><div style="font-weight:700;color:var(--clr-white);margin-bottom:.2rem;font-size:.9rem;">'.$name.'</div><div style="font-size:.65rem;color:var(--clr-accent);font-weight:800;text-transform:uppercase;letter-spacing:.05em;">'.$cat.'</div></td>';
    echo '<td style="font-weight:600;font-size:.85rem;color:var(--clr-text);">'.$club.'</td>';
    echo '<td style="font-weight:800;color:var(--clr-white);font-size:.9rem;">&#8377;'.$price.'</td>';
    echo '<td style="font-weight:600;color:'.$stockColor.';">'.$stock.'</td>';
    echo '<td>'.$statusHtml.'</td>';
    echo '<td style="font-size:.8rem;color:var(--clr-text-muted);">'.$date.'</td>';
    echo '<td><div style="display:flex;gap:.5rem;"><a href="edit_product.php?id='.$id.'" class="btn btn-primary btn-sm" style="padding:0.4rem 0.6rem;"><i class="fas fa-pen"></i></a><a href="delete_product.php?id='.$id.'" class="btn btn-outline btn-sm" style="padding:0.4rem 0.6rem;color:var(--clr-red);border-color:rgba(220,38,38,.3);" onclick="return confirm(\'Delete this product permanently?\')"><i class="fas fa-trash"></i></a></div></td>';
    echo '</tr>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <title>Products — JerseyStore Admin</title>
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
    <a href="index.php" class="admin-nav-link"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
    <a href="products.php" class="admin-nav-link active"><i class="fas fa-shirt"></i> <span>Products</span></a>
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
    <div>
      <h1>Products</h1>
      <p>Manage your complete jersey inventory.</p>
    </div>
    <a href="add_product.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
  </header>

  <?php if(empty($allProducts)): ?>
    <div class="reveal" style="padding: 4rem 2rem; text-align: center; background: rgba(255,255,255,0.02); border: 1px dashed var(--clr-border2); border-radius: var(--r-md); margin-top: 2rem;">
      <div style="background:rgba(212,175,55,.1); width:80px; height:80px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:1px solid rgba(212,175,55,.2);">
        <i class="fas fa-box-open" style="font-size: 2.2rem; color: var(--clr-accent);"></i>
      </div>
      <h3 style="color: var(--clr-white); font-size: 1.5rem; font-family: var(--ff-head); margin-bottom: 0.5rem;">No Products Found</h3>
      <p style="color: var(--clr-muted); margin-bottom: 2rem; max-width: 400px; margin-inline: auto;">It looks like your inventory is empty. Start adding your premium football gear to launch the store.</p>
      <a href="add_product.php" class="btn btn-primary"><i class="fas fa-plus"></i> Create First Product</a>
    </div>
  <?php else: ?>

    <?php if(count($latestProducts) > 0): ?>
      <div style="margin-bottom: 1.2rem; margin-top: 2rem; display: flex; align-items: center; gap: .7rem;" class="reveal">
        <span style="display:inline-block; width:8px; height:8px; background:var(--clr-accent); border-radius:50%; animation:pulse 1.5s infinite; box-shadow: 0 0 10px rgba(212,175,55,.5);"></span>
        <h2 style="font-size: 1.25rem; font-family:var(--ff-head); color: var(--clr-white); text-transform: uppercase; letter-spacing: 0.05em;">Latest Products</h2>
      </div>
      <div class="table-container reveal" style="margin-bottom: 3.5rem;">
        <table>
          <thead>
            <tr>
              <th>Image</th>
              <th>Product Details</th>
              <th>Club</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th>Added On</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($latestProducts as $p) renderProductRow($p); ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <?php if(count($previousProducts) > 0): ?>
      <div style="margin-bottom: 1.2rem; display: flex; align-items: center; gap: .7rem;" class="reveal">
        <i class="fas fa-layer-group" style="color:var(--clr-text-muted); font-size: 1.1rem;"></i>
        <h2 style="font-size: 1.25rem; font-family:var(--ff-head); color: var(--clr-white); text-transform: uppercase; letter-spacing: 0.05em;">All Previous Products</h2>
      </div>
      <div class="table-container reveal">
        <table>
          <thead>
            <tr>
              <th>Image</th>
              <th>Product Details</th>
              <th>Club</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th>Added On</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($previousProducts as $p) renderProductRow($p); ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  <?php endif; ?>

</main>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
