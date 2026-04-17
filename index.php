<?php require_once 'includes/header.php'; ?>

<!-- HERO -->
<section class="hero hero-warm">
  <div class="hero-overlay-spotlight"></div>
  <div class="container">
    <div class="hero-content">
      <div class="section-eyebrow-pill anim-fade-up">
        <span class="eyebrow-dot"></span>
        <?= htmlspecialchars($hero['eyebrow_text']) ?>
      </div>

      <h1 class="anim-fade-up d1">
        <?= nl2br(htmlspecialchars($hero['heading_line_1'])) ?><br>
        <span><?= htmlspecialchars($hero['heading_line_2']) ?></span>
      </h1>

      <p class="anim-fade-up d2">
        <?= htmlspecialchars($hero['paragraph_text']) ?>
      </p>

      <div class="hero-cta anim-fade-up d3">
        <a href="<?= htmlspecialchars($hero['primary_btn_link']) ?>" class="btn btn-primary btn-xl">
          <?= htmlspecialchars($hero['primary_btn_text']) ?> <i class="fas fa-arrow-right"></i>
        </a>
        <a href="<?= htmlspecialchars($hero['secondary_btn_link']) ?>" class="btn btn-outline btn-xl">
          <?= htmlspecialchars($hero['secondary_btn_text']) ?>
        </a>
      </div>

      <div class="hero-stats anim-fade-up d4">
        <div class="hero-stat">
          <span class="hero-stat-num">500+</span>
          <span class="hero-stat-label">Jerseys</span>
        </div>
        <div class="hero-stat-divider"></div>
        <div class="hero-stat">
          <span class="hero-stat-num">50+</span>
          <span class="hero-stat-label">Clubs</span>
        </div>
        <div class="hero-stat-divider"></div>
        <div class="hero-stat">
          <span class="hero-stat-num">10K+</span>
          <span class="hero-stat-label">Happy Fans</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-eyebrow">Exquisite Range</div>
      <h2 class="section-title">Elite Categories</h2>
      <p class="section-sub">Precision-crafted gear for every aspect of the game.</p>
    </div>
    <div class="cat-grid">
      <a href="shop.php?cat=Club" class="cat-card">
        <div class="cat-icon"><i class="fas fa-shield-halved"></i></div>
        <div class="cat-name">Club Teams</div>
        <div class="cat-sub text-uppercase">The World's Best</div>
      </a>
      <a href="shop.php?cat=National" class="cat-card">
        <div class="cat-icon"><i class="fas fa-globe"></i></div>
        <div class="cat-name">National Icons</div>
        <div class="cat-sub text-uppercase">Pride &amp; Glory</div>
      </a>
      <a href="shop.php?cat=Footwear" class="cat-card">
        <div class="cat-icon"><i class="fas fa-shoe-prints"></i></div>
        <div class="cat-name">Elite Footwear</div>
        <div class="cat-sub text-uppercase">Performance Grade</div>
      </a>
      <a href="shop.php?cat=Equipment" class="cat-card">
        <div class="cat-icon"><i class="fas fa-futbol"></i></div>
        <div class="cat-name">Pro Equipment</div>
        <div class="cat-sub text-uppercase">Match Standard</div>
      </a>
      <a href="shop.php?cat=Retro" class="cat-card">
        <div class="cat-icon"><i class="fas fa-clock-rotate-left"></i></div>
        <div class="cat-name">Retro Classics</div>
        <div class="cat-sub text-uppercase">Timeless Icons</div>
      </a>
      <a href="shop.php" class="cat-card">
        <div class="cat-icon"><i class="fas fa-layer-group"></i></div>
        <div class="cat-name">All Products</div>
        <div class="cat-sub text-uppercase">Full Anthology</div>
      </a>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-eyebrow">Handpicked Selection</div>
      <h2 class="section-title">Featured Jerseys</h2>
      <p class="section-sub">The most coveted kits of the season.</p>
    </div>
    <div class="product-grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 6");
    while ($p = $stmt->fetch()):
        $discount = ($p['original_price'] && $p['original_price'] > $p['price'])
            ? round((($p['original_price'] - $p['price']) / $p['original_price']) * 100) : 0;
    ?>
      <div class="product-card">
        <a href="product.php?id=<?= $p['id'] ?>" class="product-img">
          <?php if ($discount >= 5): ?><div class="product-badge">-<?= $discount ?>%</div><?php endif; ?>
          <?php if ($p['image']): ?>
            <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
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
          <form action="cart.php" method="POST" class="ajax-cart-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <button type="submit" class="btn btn-primary btn-sm w-100">
              <i class="fas fa-shopping-bag"></i> Add to Bag
            </button>
          </form>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- WHY US -->
<section class="section">
  <div class="container">
    <div class="section-header reveal" style="text-align:center;">
      <div class="section-eyebrow" style="justify-content:center;">The Distinction</div>
      <h2 class="section-title">Why JerseyStore?</h2>
    </div>
    <div class="why-grid" style="margin-top:3rem;">
      <div class="why-card reveal">
        <div class="why-icon"><i class="fas fa-truck-fast"></i></div>
        <div class="cat-name">Free Shipping</div>
        <p style="color:var(--clr-text-muted);font-size:.875rem;">Complimentary express shipping on all domestic orders.</p>
      </div>
      <div class="why-card reveal d1">
        <div class="why-icon"><i class="fas fa-certificate"></i></div>
        <div class="cat-name">Authentic Grade</div>
        <p style="color:var(--clr-text-muted);font-size:.875rem;">Match-standard quality sourced from certified suppliers.</p>
      </div>
      <div class="why-card reveal d2">
        <div class="why-icon"><i class="fas fa-headset"></i></div>
        <div class="cat-name">24/7 Support</div>
        <p style="color:var(--clr-text-muted);font-size:.875rem;">Dedicated assistance for every purchase and inquiry.</p>
      </div>
    </div>
  </div>
</section>

<!-- ALL PRODUCTS -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-eyebrow">Full Anthology</div>
      <h2 class="section-title">The Collection</h2>
      <p class="section-sub">Browse our complete range of professional kits.</p>
    </div>
    <div class="product-grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 9");
    while ($p = $stmt->fetch()):
        $discount = ($p['original_price'] && $p['original_price'] > $p['price'])
            ? round((($p['original_price'] - $p['price']) / $p['original_price']) * 100) : 0;
    ?>
      <div class="product-card">
        <a href="product.php?id=<?= $p['id'] ?>" class="product-img">
          <?php if ($discount >= 5): ?><div class="product-badge">-<?= $discount ?>%</div><?php endif; ?>
          <?php if ($p['image']): ?>
            <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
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
          <form action="cart.php" method="POST" class="ajax-cart-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <button type="submit" class="btn btn-outline btn-sm w-100">
              <i class="fas fa-plus"></i> Add to Bag
            </button>
          </form>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
    <div style="text-align:center;margin-top:4rem;">
      <a href="shop.php" class="btn btn-primary btn-lg">View Entire Shop <i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
