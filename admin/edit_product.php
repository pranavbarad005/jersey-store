<?php
require_once '../includes/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: products.php'); exit; }

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['name']             ?? '');
    $desc          = trim($_POST['description']      ?? '');
    $price         = max(0, (float)($_POST['price']          ?? 0));
    $orig          = max(0, (float)($_POST['original_price'] ?? 0));
    $cat           = trim($_POST['category']         ?? '');
    $club          = trim($_POST['club']             ?? '');
    $stock         = max(0, (int)($_POST['stock']    ?? 0));
    $featured      = isset($_POST['featured']) ? 1 : 0;
    $sizeAvailable = trim($_POST['size_available']   ?? '');

    // Handle image upload
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    $image    = $existing['image'] ?? '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);
        if (in_array($ext, ['jpg','jpeg','png','webp']) &&
            in_array($mime, ['image/jpeg','image/png','image/webp'])) {
            if ($image) @unlink('../assets/uploads/' . $image);
            $image = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/' . $image);
        } else {
            $error = 'Only JPG, PNG, WEBP images allowed.';
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("
            UPDATE products
            SET name=?, description=?, price=?, original_price=?,
                category=?, club=?, size_available=?, stock=?, featured=?, image=?
            WHERE id=?
        ");
        $stmt->execute([
            $name, $desc, $price, $orig, $cat, $club,
            $sizeAvailable, $stock, $featured, $image, $id
        ]);
        $success = 'Product updated successfully!';
        // Refresh product data after save
        $p['size_available'] = $sizeAvailable;
        $p['name']  = $name;  $p['description'] = $desc;
        $p['price'] = $price; $p['original_price'] = $orig;
        $p['category'] = $cat; $p['club'] = $club;
        $p['stock'] = $stock; $p['featured'] = $featured;
        $p['image'] = $image;
    }
}

// Load product (or use refreshed data from POST above)
if (!isset($p)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if (!$p) { header('Location: products.php'); exit; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product — JerseyStore Admin</title>
  <link rel="stylesheet" href="/jerseystore/assets/css/style.css">
  <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-layout">

<?php include '_sidebar.php'; ?>

<main class="admin-main">
  <header class="admin-header">
    <div>
      <h1>Edit Product</h1>
      <p>Editing: <strong style="color:var(--clr-white);"><?= htmlspecialchars($p['name']) ?></strong></p>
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
    <form action="edit_product.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Product Name *</label>
          <input type="text" name="name" class="form-control" required
                 value="<?= htmlspecialchars($p['name']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Club / Team</label>
          <input type="text" name="club" class="form-control"
                 value="<?= htmlspecialchars($p['club']) ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"
                  rows="3"><?= htmlspecialchars($p['description']) ?></textarea>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Selling Price (₹) *</label>
          <input type="number" name="price" class="form-control" required
                 step="0.01" value="<?= $p['price'] ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Original / MRP (₹)</label>
          <input type="number" name="original_price" class="form-control"
                 step="0.01" value="<?= $p['original_price'] ?>">
        </div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Category</label>
          <select name="category" class="form-control">
            <?php foreach (['Club','National','Retro','Footwear','Equipment'] as $c): ?>
              <option value="<?= $c ?>" <?= $p['category'] === $c ? 'selected' : '' ?>>
                <?= $c ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control"
                 value="<?= $p['stock'] ?>" min="0">
        </div>
      </div>

      <!-- ── AVAILABLE SIZES ────────────────────────────────── -->
      <div class="form-group">
        <label class="form-label">Available Sizes</label>
        <input type="text" name="size_available" class="form-control"
               value="<?= htmlspecialchars($p['size_available'] ?? '') ?>"
               placeholder="e.g. S, M, L, XL  or  XL x 2, XXL x 3  or  Free Size">
        <p class="size-field-hint">
          <i class="fas fa-circle-info"></i>
          Edit sizes exactly as you want them shown. Examples:
          <span>S, M, L, XL</span> &nbsp;·&nbsp;
          <span>XL x 2, XXL x 3</span> &nbsp;·&nbsp;
          <span>28, 30, 32</span> &nbsp;·&nbsp;
          <span>Free Size</span>
        </p>
      </div>

      <!-- ── IMAGE ─────────────────────────────────────────── -->
      <div class="form-group"
           style="display:flex;gap:2rem;align-items:flex-end;flex-wrap:wrap;">
        <div style="flex:1;min-width:200px;">
          <label class="form-label">Update Product Image</label>
          <input type="file" name="image" class="form-control"
                 accept="image/*" style="padding:.75rem;">
        </div>
        <?php if ($p['image']): ?>
          <div style="text-align:center;flex-shrink:0;">
            <p style="font-size:.68rem;color:var(--clr-muted);margin-bottom:.5rem;
                      text-transform:uppercase;letter-spacing:.08em;">Current</p>
            <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                 style="width:72px;height:72px;border-radius:var(--r-sm);
                        border:1px solid var(--clr-border);background:#f5f0eb;
                        object-fit:contain;padding:4px;">
          </div>
        <?php endif; ?>
      </div>

      <div class="form-group"
           style="display:flex;align-items:center;gap:.9rem;
                  background:rgba(201,169,110,.04);padding:1.2rem;
                  border-radius:var(--r-sm);border:1px solid var(--clr-border);">
        <input type="checkbox" name="featured" id="featured"
               style="width:18px;height:18px;accent-color:var(--clr-gold);"
               <?= $p['featured'] ? 'checked' : '' ?>>
        <label for="featured"
               style="margin:0;cursor:pointer;font-weight:600;
                      color:var(--clr-white);font-size:.875rem;">
          Featured on Homepage
        </label>
      </div>

      <button type="submit" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
        <i class="fas fa-save"></i> Save Changes
      </button>
    </form>
  </div>
</main>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
