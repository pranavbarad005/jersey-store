<?php
require_once 'includes/header.php';

$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    echo "<div class='section' style='text-align:center;padding:10rem 5%;padding-top:130px;'>
            <h2 class='section-title'>Product Not Found</h2>
            <p style='margin:2rem 0;color:var(--clr-muted);'>The jersey you are looking for might have been removed.</p>
            <a href='shop.php' class='btn btn-primary'>Back to Shop</a>
          </div>";
    require_once 'includes/footer.php';
    exit;
}

// Parse sizes from size_available column — split on comma, trim each token
$sizes = [];
if (!empty($p['size_available'])) {
    foreach (explode(',', $p['size_available']) as $token) {
        $token = trim($token);
        if ($token !== '') $sizes[] = $token;
    }
}
$hasSizes = !empty($sizes);
$discount = ($p['original_price'] && $p['original_price'] > $p['price'])
    ? round((($p['original_price'] - $p['price']) / $p['original_price']) * 100) : 0;
?>

<section class="section product-detail-section">
  <div class="container">
    <div class="product-detail-grid">

      <!-- ── IMAGE ─────────────────────────────────────────── -->
      <div class="product-gallery">
        <div class="main-image">
          <?php if ($discount >= 5): ?>
            <div class="product-badge" style="top:1.5rem;right:1.5rem;">-<?= $discount ?>%</div>
          <?php endif; ?>
          <?php if ($p['image']): ?>
            <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                 alt="<?= htmlspecialchars($p['name']) ?>" id="mainProductImg">
          <?php else: ?>
            <div class="placeholder-img" style="font-size:5rem;"><i class="fas fa-shirt"></i></div>
          <?php endif; ?>
        </div>
      </div>

      <!-- ── INFO ──────────────────────────────────────────── -->
      <div class="product-details">
        <div class="product-path">
          <a href="index.php">Home</a> /
          <a href="shop.php?cat=<?= urlencode($p['category']) ?>"><?= htmlspecialchars($p['category']) ?></a> /
          <span><?= htmlspecialchars($p['club']) ?></span>
        </div>

        <h1 class="product-title-lg"><?= htmlspecialchars($p['name']) ?></h1>

        <div style="display:flex;gap:2rem;margin-bottom:2rem;color:var(--clr-muted);font-size:.82rem;font-weight:600;flex-wrap:wrap;">
          <span><i class="fas fa-shield-halved" style="color:var(--clr-gold);margin-right:.4rem;"></i><?= htmlspecialchars($p['club']) ?></span>
          <span class="<?= $p['stock'] < 5 ? 'low-stock' : '' ?>">
            <i class="fas fa-box" style="color:var(--clr-gold);margin-right:.4rem;"></i>
            <?= $p['stock'] > 0 ? $p['stock'] . ' in stock' : 'Out of stock' ?>
          </span>
        </div>

        <div class="product-price-lg" style="margin-bottom:2.5rem;">
          <span class="price-current-lg">&#8377;<?= number_format($p['price']) ?></span>
          <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
            <span class="price-original" style="font-size:1.4rem;margin-left:1.25rem;">&#8377;<?= number_format($p['original_price']) ?></span>
          <?php endif; ?>
        </div>

        <?php if ($p['description']): ?>
          <p style="color:var(--clr-muted);line-height:1.8;margin-bottom:2.5rem;font-size:.95rem;">
            <?= nl2br(htmlspecialchars($p['description'])) ?>
          </p>
        <?php endif; ?>

        <form action="cart.php" method="POST" class="ajax-cart-form" id="productForm">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
          <input type="hidden" name="size" id="selectedSizeInput" value="">

          <?php if ($hasSizes): ?>
          <!-- ── PREMIUM SIZE SELECTOR ──────────────────────── -->
          <div class="size-selector" style="margin-bottom:2rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.9rem;">
              <label class="form-label" style="margin:0;">Select Size</label>
              <span id="selectedSizeLabel" style="font-size:.78rem;font-weight:700;color:var(--clr-gold);opacity:0;transition:opacity .3s ease;">
                — None selected
              </span>
            </div>

            <div class="size-chips-wrap" id="sizeChipsWrap">
              <?php foreach ($sizes as $size): ?>
                <button type="button"
                        class="size-chip-btn"
                        data-size="<?= htmlspecialchars($size) ?>"
                        aria-label="Size <?= htmlspecialchars($size) ?>">
                  <?= htmlspecialchars($size) ?>
                </button>
              <?php endforeach; ?>
            </div>

            <!-- Validation message -->
            <div id="sizeError" class="size-error-msg" style="display:none;">
              <i class="fas fa-circle-exclamation"></i> Please select a size before adding to bag
            </div>
          </div>
          <?php endif; ?>

          <!-- ── QUANTITY ───────────────────────────────────── -->
          <div class="quantity-selector" style="margin-bottom:2rem;">
            <label class="form-label">Quantity</label>
            <div class="qty-input" style="margin-top:.65rem;">
              <button type="button" class="qty-btn" id="qtyDec"><i class="fas fa-minus"></i></button>
              <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="<?= max(1, $p['stock']) ?>">
              <button type="button" class="qty-btn" id="qtyInc"><i class="fas fa-plus"></i></button>
            </div>
          </div>

          <!-- ── TOTAL DISPLAY ──────────────────────────────── -->
          <div style="margin:1.5rem 0;padding:1rem 1.25rem;background:rgba(201,169,110,.05);border:1px solid var(--clr-border);border-radius:var(--r-sm);display:flex;justify-content:space-between;align-items:center;">
            <span style="color:var(--clr-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;">Total</span>
            <span id="dynamicPrice" style="font-size:1.4rem;font-weight:600;color:var(--clr-gold);font-family:var(--ff-head);">
              &#8377;<?= number_format($p['price']) ?>
            </span>
          </div>

          <!-- ── CTA BUTTONS ────────────────────────────────── -->
          <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary btn-xl" style="flex:1;" id="addToBagBtn"
                    <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
              <i class="fas fa-shopping-bag"></i>
              <?= $p['stock'] > 0 ? 'Add to Bag' : 'Out of Stock' ?>
            </button>
            <?php if ($p['stock'] > 0): ?>
              <button type="button" class="btn btn-outline btn-xl" style="flex:1;" id="buyNowBtn">
                <i class="fas fa-bolt"></i> Buy Now
              </button>
            <?php endif; ?>
          </div>
        </form>

        <!-- ── TRUST BADGES ───────────────────────────────── -->
        <div style="margin-top:3rem;padding-top:2.5rem;border-top:1px solid var(--clr-border);display:flex;flex-direction:column;gap:1.5rem;">
          <div style="display:flex;gap:1.25rem;align-items:flex-start;">
            <i class="fas fa-truck-fast" style="font-size:1.2rem;color:var(--clr-gold);margin-top:.1rem;"></i>
            <div>
              <strong style="color:var(--clr-white);display:block;margin-bottom:.2rem;font-size:.875rem;">Free Shipping</strong>
              <p style="font-size:.8rem;color:var(--clr-muted);">Express delivery within 3–5 business days.</p>
            </div>
          </div>
          <div style="display:flex;gap:1.25rem;align-items:flex-start;">
            <i class="fas fa-shield-check" style="font-size:1.2rem;color:var(--clr-gold);margin-top:.1rem;"></i>
            <div>
              <strong style="color:var(--clr-white);display:block;margin-bottom:.2rem;font-size:.875rem;">Certified Authenticity</strong>
              <p style="font-size:.8rem;color:var(--clr-muted);">100% match-grade performance materials.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ── RELATED PRODUCTS ───────────────────────────────── -->
    <?php
    $related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 3");
    $related->execute([$p['category'], $p['id']]);
    $relatedProducts = $related->fetchAll();
    if (!empty($relatedProducts)):
    ?>
    <div style="margin-top:8rem;">
      <div class="section-header">
        <div class="section-eyebrow">You May Also Like</div>
        <h2 class="section-title">Similar Products</h2>
      </div>
      <div class="product-grid">
        <?php foreach ($relatedProducts as $rp): ?>
          <div class="product-card">
            <a href="product.php?id=<?= $rp['id'] ?>" class="product-img">
              <?php if ($rp['image']): ?>
                <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($rp['image']) ?>" alt="<?= htmlspecialchars($rp['name']) ?>">
              <?php else: ?>
                <div class="placeholder-img"><i class="fas fa-shirt"></i></div>
              <?php endif; ?>
            </a>
            <div class="product-info">
              <div class="product-club"><?= htmlspecialchars($rp['club']) ?></div>
              <a href="product.php?id=<?= $rp['id'] ?>" class="product-name"><?= htmlspecialchars($rp['name']) ?></a>
              <div class="product-price">
                <span class="price-current">&#8377;<?= number_format($rp['price']) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<script>
(function () {
  const unitPrice  = <?= (float)$p['price'] ?>;
  const maxStock   = <?= max(1, (int)$p['stock']) ?>;
  const hasSizes   = <?= $hasSizes ? 'true' : 'false' ?>;

  const qtyInput   = document.getElementById('qtyInput');
  const dynPrice   = document.getElementById('dynamicPrice');
  const sizeInput  = document.getElementById('selectedSizeInput');
  const sizeLabel  = document.getElementById('selectedSizeLabel');
  const sizeError  = document.getElementById('sizeError');
  const chips      = document.querySelectorAll('.size-chip-btn');

  // ── Qty controls ──────────────────────────────────────────
  function updatePrice() {
    const qty = Math.max(1, Math.min(parseInt(qtyInput.value) || 1, maxStock));
    qtyInput.value = qty;
    dynPrice.innerHTML = '&#8377;' + (unitPrice * qty).toLocaleString('en-IN');
  }
  document.getElementById('qtyInc')?.addEventListener('click', () => { qtyInput.value = Math.min(parseInt(qtyInput.value||1)+1, maxStock); updatePrice(); });
  document.getElementById('qtyDec')?.addEventListener('click', () => { qtyInput.value = Math.max(parseInt(qtyInput.value||1)-1, 1); updatePrice(); });
  qtyInput?.addEventListener('input', updatePrice);

  // ── Size chip selection ───────────────────────────────────
  chips.forEach(chip => {
    chip.addEventListener('click', function () {
      chips.forEach(c => c.classList.remove('selected'));
      this.classList.add('selected');
      const sz = this.dataset.size;
      sizeInput.value = sz;
      if (sizeLabel) {
        sizeLabel.textContent = 'Selected: ' + sz;
        sizeLabel.style.opacity = '1';
      }
      if (sizeError) sizeError.style.display = 'none';
    });
  });

  // ── Validate before submit ────────────────────────────────
  function validateSize(e) {
    if (hasSizes && !sizeInput.value) {
      e.preventDefault();
      if (sizeError) {
        sizeError.style.display = 'flex';
        sizeError.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
      // Shake the chips
      const wrap = document.getElementById('sizeChipsWrap');
      if (wrap) {
        wrap.classList.add('shake');
        setTimeout(() => wrap.classList.remove('shake'), 600);
      }
      return false;
    }
    return true;
  }

  document.getElementById('productForm')?.addEventListener('submit', validateSize);

  // ── Buy Now ───────────────────────────────────────────────
  document.getElementById('buyNowBtn')?.addEventListener('click', function () {
    if (hasSizes && !sizeInput.value) {
      if (sizeError) {
        sizeError.style.display = 'flex';
        sizeError.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
      const wrap = document.getElementById('sizeChipsWrap');
      if (wrap) { wrap.classList.add('shake'); setTimeout(() => wrap.classList.remove('shake'), 600); }
      return;
    }
    const form = document.getElementById('productForm');
    const fd = new FormData(form);
    fetch('cart.php', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    }).then(() => { window.location.href = 'checkout.php'; });
  });
})();
</script>

<?php require_once 'includes/footer.php'; ?>
