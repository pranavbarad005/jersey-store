<?php
require_once '../includes/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']             ?? '');
    $desc     = trim($_POST['description']      ?? '');
    $price    = max(0, (float)($_POST['price']           ?? 0));
    $orig     = max(0, (float)($_POST['original_price']  ?? 0));
    $cat      = trim($_POST['category']         ?? '');
    $club     = trim($_POST['club']             ?? '');
    $stock    = max(0, (int)($_POST['stock']    ?? 0));
    $featured = isset($_POST['featured']) ? 1 : 0;
    // Simple free-text size field — store exactly as typed
    $sizeAvailable = trim($_POST['size_available'] ?? '');

    if (!$name || $price <= 0) {
        $error = 'Product name and a valid price are required.';
    } else {
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($ext, ['jpg','jpeg','png','webp']) &&
                in_array($mime, ['image/jpeg','image/png','image/webp'])) {
                $image = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/' . $image);
            } else {
                $error = 'Only JPG, PNG, WEBP images allowed.';
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("
                INSERT INTO products
                    (name, description, price, original_price, category, club,
                     size_available, stock, featured, image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $name, $desc, $price, $orig, $cat, $club,
                $sizeAvailable, $stock, $featured, $image
            ]);
            $success = 'Product added successfully!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product — JerseyStore Admin</title>
  <link rel="stylesheet" href="/jerseystore/assets/css/style.css">
  <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-layout">

<?php include '_sidebar.php'; ?>

<main class="admin-main">
  <header class="admin-header">
    <div>
      <h1>Add Product</h1>
      <p>Expand your inventory with new gear.</p>
    </div>
    <a href="products.php" class="btn btn-outline btn-sm">
      <i class="fas fa-arrow-left"></i> Back to Products
    </a>
  </header>

  <?php if ($success): ?>
    <div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
  <?php endif; ?>

  <div class="form-card" style="max-width:860px;">
    <form action="add_product.php" method="POST" enctype="multipart/form-data">

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Product Name *</label>
          <input type="text" name="name" class="form-control" required
                 placeholder="e.g. FC Barcelona Home Jersey 2024">
        </div>
        <div class="form-group">
          <label class="form-label">Club / Team</label>
          <input type="text" name="club" class="form-control" placeholder="e.g. Barcelona">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"
                  placeholder="Describe the product..."></textarea>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Selling Price (₹) *</label>
          <input type="number" name="price" class="form-control" required
                 step="0.01" placeholder="2499">
        </div>
        <div class="form-group">
          <label class="form-label">Original / MRP (₹)</label>
          <input type="number" name="original_price" class="form-control"
                 step="0.01" placeholder="3200">
        </div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Category</label>
          <select name="category" class="form-control">
            <option value="Club">Club Team</option>
            <option value="National">National Team</option>
            <option value="Retro">Retro</option>
            <option value="Footwear">Footwear</option>
            <option value="Equipment">Equipment</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control" value="10" min="0">
        </div>
      </div>

      <!-- ── AVAILABLE SIZES ────────────────────────────────── -->
      <div class="form-group">
        <label class="form-label">Available Sizes</label>
        <input type="text" name="size_available" class="form-control"
               placeholder="e.g. S, M, L, XL  or  XL x 2, XXL x 3  or  Free Size">
        
      </div>

      <div class="form-group">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control" accept="image/*"
               style="padding:.75rem;">
      </div>

      <div class="form-group"
           style="display:flex;align-items:center;gap:.9rem;
                  background:rgba(201,169,110,.04);padding:1.2rem;
                  border-radius:var(--r-sm);border:1px solid var(--clr-border);">
        <input type="checkbox" name="featured" id="featured"
               style="width:18px;height:18px;accent-color:var(--clr-gold);">
        <label for="featured"
               style="margin:0;cursor:pointer;font-weight:600;
                      color:var(--clr-white);font-size:.875rem;">
          Mark as Featured on Homepage
        </label>
      </div>

      <button type="submit" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
        <i class="fas fa-plus"></i> Create Product
      </button>
    </form>
  </div>
</main>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
