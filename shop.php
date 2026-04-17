<?php require_once 'includes/header.php'; ?>

<section class="section" style="padding-top:110px;">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-eyebrow">Professional Kits</div>
      <h2 class="section-title">The Anthology</h2>
      <p class="section-sub">Discover the complete collection of match-grade apparel.</p>
    </div>

    <!-- Search Bar -->
    <form action="shop.php" method="GET" style="margin-bottom:1.75rem;display:flex;gap:.65rem;max-width:480px;">
      <?php if (!empty($_GET['cat'])): ?>
        <input type="hidden" name="cat" value="<?= htmlspecialchars($_GET['cat']) ?>">
      <?php endif; ?>
      <input type="text" name="search" class="form-control" placeholder="Search jerseys, clubs, teams..."
             value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" style="flex:1;" aria-label="Search products">
      <button type="submit" class="btn btn-primary btn-sm" aria-label="Search"><i class="fas fa-search"></i></button>
      <?php if (!empty($_GET['search'])): ?>
        <a href="shop.php<?= !empty($_GET['cat']) ? '?cat='.urlencode($_GET['cat']) : '' ?>" class="btn btn-ghost btn-sm" aria-label="Clear search"><i class="fas fa-times"></i></a>
      <?php endif; ?>
    </form>

    <!-- Filter Bar -->
    <div class="filter-bar" role="navigation" aria-label="Product categories">
      <a href="shop.php" class="filter-btn <?= empty($_GET['cat']) ? 'active' : '' ?>">All Collections</a>
      <?php
      $cats = $pdo->query("SELECT * FROM categories ORDER BY name");
      foreach ($cats as $cat):
        $active = (($_GET['cat'] ?? '') === $cat['name']) ? 'active' : '';
      ?>
        <a href="shop.php?cat=<?= urlencode($cat['name']) ?>" class="filter-btn <?= $active ?>">
          <?= htmlspecialchars($cat['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Products -->
    <?php
    $where  = "WHERE 1=1";
    $params = [];
    if (!empty($_GET['cat'])) {
        $where   .= " AND category = ?";
        $params[] = $_GET['cat'];
    }
    if (!empty($_GET['search'])) {
        $where   .= " AND (name LIKE ? OR club LIKE ? OR description LIKE ?)";
        $s        = '%' . $_GET['search'] . '%';
        $params[] = $s; $params[] = $s; $params[] = $s;
    }
    if (!empty($_GET['featured'])) {
        $where .= " AND featured = 1";
    }
    $stmt = $pdo->prepare("SELECT * FROM products $where ORDER BY featured DESC, created_at DESC");
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    ?>

    <?php if (empty($products)): ?>
      <div style="text-align:center;padding:5rem 2rem;">
        <i class="fas fa-search" style="font-size:2.75rem;color:var(--clr-border2);margin-bottom:1.25rem;display:block;"></i>
        <p style="color:var(--clr-muted);margin-bottom:1.75rem;">No products found. Try a different search or category.</p>
        <a href="shop.php" class="btn btn-primary">View All Products</a>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $p):
          $discount = ($p['original_price'] && $p['original_price'] > $p['price'])
              ? round((($p['original_price'] - $p['price']) / $p['original_price']) * 100) : 0;
        ?>
          <div class="product-card">
            <a href="product.php?id=<?= $p['id'] ?>" class="product-img">
              <?php if ($discount >= 5): ?><div class="product-badge">-<?= $discount ?>%</div><?php endif; ?>
              <?php if ($p['image']): ?>
                <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
              <?php else: ?>
                <div class="placeholder-img"><i class="fas fa-shirt"></i></div>
              <?php endif; ?>
            </a>
            <div class="product-info">
              <div class="product-club"><?= htmlspecialchars($p['club']) ?></div>
              <a href="product.php?id=<?= $p['id'] ?>" class="product-name"><?= htmlspecialchars($p['name']) ?></a>
              <div class="product-price">
                <span class="price-current">&#8377;<?= number_format($p['price']) ?></span>
                <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
                  <span class="price-original">&#8377;<?= number_format($p['original_price']) ?></span>
                <?php endif; ?>
              </div>
              <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm w-100">
                <i class="fas fa-shopping-bag"></i> Select &amp; Buy
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
