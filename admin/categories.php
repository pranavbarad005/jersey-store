<?php
require_once '../includes/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

$success = $error = '';

// Add category
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        try {
            $pdo->prepare("INSERT INTO categories (name) VALUES (?)")->execute([$name]);
            $success = 'Category added successfully.';
        } catch (PDOException $e) {
            $error = 'Category already exists.';
        }
    } else {
        $error = 'Category name is required.';
    }
}

// Edit category
if (isset($_POST['edit_category'])) {
    $id   = (int)$_POST['cat_id'];
    $name = trim($_POST['name'] ?? '');
    if ($id && $name) {
        $pdo->prepare("UPDATE categories SET name=? WHERE id=?")->execute([$name, $id]);
        $success = 'Category updated.';
    }
}

// Delete category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
    header('Location: categories.php?deleted=1');
    exit;
}

if (isset($_GET['deleted'])) $success = 'Category deleted.';

$categories = $pdo->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON p.category = c.name GROUP BY c.id ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <title>Categories — JerseyStore Admin</title>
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
    <a href="products.php" class="admin-nav-link"><i class="fas fa-shirt"></i> <span>Products</span></a>
    <a href="add_product.php" class="admin-nav-link"><i class="fas fa-plus-circle"></i> <span>Add Product</span></a>
    <a href="categories.php" class="admin-nav-link active"><i class="fas fa-tags"></i> <span>Categories</span></a>
    <a href="orders.php" class="admin-nav-link"><i class="fas fa-receipt"></i> <span>Orders</span></a>
    <div class="admin-nav-spacer"></div>
    <a href="/jerseystore/" target="_blank" class="admin-nav-link"><i class="fas fa-eye"></i> <span>View Store</span></a>
    <a href="logout.php" class="admin-nav-link" style="color:var(--clr-red);"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
  </nav>
</aside>

<main class="admin-main">
  <header class="admin-header">
    <div>
      <h1>Categories</h1>
      <p>Manage product categories for the store.</p>
    </div>
  </header>

  <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:2.5rem;align-items:start;">

    <!-- Add Category -->
    <div class="form-card reveal">
      <h3 style="color:var(--clr-white);margin-bottom:1.75rem;font-size:.9rem;text-transform:uppercase;letter-spacing:.1em;">
        <i class="fas fa-plus" style="color:var(--clr-accent);margin-right:.5rem;"></i> Add New Category
      </h3>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Category Name *</label>
          <input type="text" name="name" class="form-control" required placeholder="e.g. Club Jerseys">
        </div>
        <button type="submit" name="add_category" class="btn btn-primary">
          <i class="fas fa-plus"></i> Add Category
        </button>
      </form>
    </div>

    <!-- Categories List -->
    <div class="table-container reveal">
      <table>
        <thead>
          <tr>
            <th>Category</th>
            <th>Products</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($categories)): ?>
          <tr><td colspan="3" style="text-align:center;padding:2rem;color:var(--clr-text-muted);">No categories yet.</td></tr>
        <?php else: ?>
          <?php foreach ($categories as $cat): ?>
          <tr>
            <td>
              <form method="POST" style="display:flex;gap:.5rem;align-items:center;">
                <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" style="padding:.5rem .75rem;font-size:.82rem;width:160px;">
                <button type="submit" name="edit_category" class="btn btn-edit btn-sm" title="Save"><i class="fas fa-save"></i></button>
              </form>
            </td>
            <td>
              <span style="font-weight:700;color:var(--clr-accent);"><?= $cat['product_count'] ?></span>
              <span style="font-size:.75rem;color:var(--clr-text-muted);"> products</span>
            </td>
            <td>
              <a href="categories.php?delete=<?= $cat['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete this category? Products in this category will not be deleted.')">
                <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
