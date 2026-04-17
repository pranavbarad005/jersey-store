<?php
require_once 'includes/db.php';

// ── AJAX handler ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $action   = $_POST['action']   ?? '';
    $pid      = (int)($_POST['product_id'] ?? 0);
    $cartKey  = $_POST['cart_key'] ?? '';   // always prefer explicit cart_key

    // ── ADD ──────────────────────────────────────────────────
    if ($action === 'add' && $pid) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $product = $stmt->fetch();

        if ($product) {
            $size = trim($_POST['size'] ?? '');

            // Require size only if product has sizes defined in size_available
            $hasSizes = !empty(trim($product['size_available'] ?? ''));
            if ($hasSizes && $size === '') {
                echo json_encode(['success' => false, 'error' => 'Please select a size.']);
                exit;
            }

            $key = $pid . '_' . ($size ?: 'default');
            if (!isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key] = [
                    'product_id' => $pid,
                    'quantity'   => 1,
                    'name'       => $product['name'],
                    'club'       => $product['club'] ?? '',
                    'price'      => (float)$product['price'],
                    'image'      => $product['image'],
                    'size'       => $size ?: '—',
                ];
            } else {
                $_SESSION['cart'][$key]['quantity']++;
            }
        }

        $count = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
        echo json_encode(['success' => true, 'count' => $count]);
        exit;
    }

    // ── REMOVE ───────────────────────────────────────────────
    if ($action === 'remove') {
        // cart_key is the authoritative identifier; fall back to pid_default
        $key = $cartKey ?: ($pid . '_default');
        unset($_SESSION['cart'][$key]);

        $total = 0;
        foreach ($_SESSION['cart'] ?? [] as $item) {
            $total += (float)$item['price'] * (int)$item['quantity'];
        }
        $count = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
        echo json_encode(['success' => true, 'total' => number_format($total, 2, '.', ','), 'count' => $count]);
        exit;
    }

    // ── UPDATE QTY ───────────────────────────────────────────
    if ($action === 'update') {
        $key = $cartKey ?: ($pid . '_default');
        $dir = $_POST['qty_action'] ?? '';

        if (isset($_SESSION['cart'][$key])) {
            if ($dir === 'inc') {
                $_SESSION['cart'][$key]['quantity']++;
            } elseif ($dir === 'dec') {
                $_SESSION['cart'][$key]['quantity']--;
                if ($_SESSION['cart'][$key]['quantity'] <= 0) {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }

        $total = 0;
        foreach ($_SESSION['cart'] ?? [] as $item) {
            $total += (float)$item['price'] * (int)$item['quantity'];
        }
        $count = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
        echo json_encode(['success' => true, 'total' => number_format($total, 2, '.', ','), 'count' => $count]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action']);
    exit;
}

// ── Standard POST (non-AJAX) ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action']   ?? '';
    $pid     = (int)($_POST['product_id'] ?? 0);
    $cartKey = $_POST['cart_key'] ?? '';

    if ($action === 'add' && $pid) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $product = $stmt->fetch();

        if ($product) {
            $size = trim($_POST['size'] ?? '');
            $hasSizes = !empty(trim($product['size_available'] ?? ''));
            if ($hasSizes && $size === '') {
                header('Location: product.php?id=' . $pid . '&size_error=1');
                exit;
            }
            $key = $pid . '_' . ($size ?: 'default');
            if (!isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key] = [
                    'product_id' => $pid,
                    'quantity'   => max(1, (int)($_POST['quantity'] ?? 1)),
                    'name'       => $product['name'],
                    'club'       => $product['club'] ?? '',
                    'price'      => (float)$product['price'],
                    'image'      => $product['image'],
                    'size'       => $size ?: '—',
                ];
            } else {
                $_SESSION['cart'][$key]['quantity'] += max(1, (int)($_POST['quantity'] ?? 1));
            }
        }
        header('Location: cart.php');
        exit;
    }

    if ($action === 'remove') {
        $key = $cartKey ?: ($pid . '_default');
        unset($_SESSION['cart'][$key]);
        header('Location: cart.php');
        exit;
    }

    if ($action === 'update') {
        $key = $cartKey ?: ($pid . '_default');
        $dir = $_POST['qty_action'] ?? '';
        if (isset($_SESSION['cart'][$key])) {
            if ($dir === 'inc') {
                $_SESSION['cart'][$key]['quantity']++;
            } elseif ($dir === 'dec') {
                $_SESSION['cart'][$key]['quantity']--;
                if ($_SESSION['cart'][$key]['quantity'] <= 0) {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }
        header('Location: cart.php');
        exit;
    }
}

// ── PAGE RENDER ───────────────────────────────────────────────────────────────
require_once 'includes/header.php';

// Build cart display — only items actually in session
$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += (float)$item['price'] * (int)$item['quantity'];
}
?>

<section class="section" style="padding-top:110px;">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-eyebrow">Your Selection</div>
      <h2 class="section-title">Shopping Bag</h2>
    </div>

    <?php if (empty($cart)): ?>
      <div class="cart-empty reveal">
        <div class="cart-empty-icon"><i class="fas fa-shopping-bag"></i></div>
        <h3 style="color:var(--clr-white);margin-bottom:1rem;">Your bag is empty</h3>
        <p style="color:var(--clr-muted);margin-bottom:2.5rem;">Discover our premium collection and add your favourites.</p>
        <a href="shop.php" class="btn btn-primary"><i class="fas fa-store"></i> Browse Collection</a>
      </div>

    <?php else: ?>
      <div class="cart-layout">

        <!-- ── CART ITEMS ──────────────────────────────────── -->
        <div id="cartItems">
          <?php foreach ($cart as $cartKey => $item):
            $subtotal = (float)$item['price'] * (int)$item['quantity'];
            // Encode key safely for use in HTML attributes and JS strings
            $safeKey  = htmlspecialchars($cartKey, ENT_QUOTES);
          ?>
          <div class="cart-item" id="cart-row-<?= $safeKey ?>">

            <div class="cart-item-img">
              <?php if (!empty($item['image'])): ?>
                <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($item['image']) ?>"
                     alt="<?= htmlspecialchars($item['name']) ?>">
              <?php else: ?>
                <div class="placeholder-img" style="font-size:2rem;"><i class="fas fa-shirt"></i></div>
              <?php endif; ?>
            </div>

            <div class="cart-item-info">
              <div class="cart-item-club"><?= htmlspecialchars($item['club'] ?? '') ?></div>
              <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
              <div class="cart-item-price">
                Size: <strong style="color:var(--clr-gold);"><?= htmlspecialchars($item['size'] ?? '—') ?></strong>
                &nbsp;|&nbsp; Unit: &#8377;<?= number_format((float)$item['price']) ?>
              </div>
              <div class="cart-item-subtotal" id="subtotal-<?= $safeKey ?>">
                &#8377;<?= number_format($subtotal) ?>
              </div>
            </div>

            <div class="cart-qty-wrap">
              <div class="cart-qty">
                <button class="qty-btn"
                        data-key="<?= $safeKey ?>"
                        data-dir="dec"
                        onclick="updateCart(this)"
                        aria-label="Decrease quantity">
                  <i class="fas fa-minus"></i>
                </button>
                <span class="cart-qty-num"
                      id="qty-<?= $safeKey ?>"
                      style="min-width:28px;text-align:center;font-weight:800;color:var(--clr-white);">
                  <?= (int)$item['quantity'] ?>
                </span>
                <button class="qty-btn"
                        data-key="<?= $safeKey ?>"
                        data-dir="inc"
                        onclick="updateCart(this)"
                        aria-label="Increase quantity">
                  <i class="fas fa-plus"></i>
                </button>
              </div>
              <button class="btn btn-danger btn-sm"
                      data-key="<?= $safeKey ?>"
                      onclick="removeFromCart(this)"
                      style="margin-top:.5rem;">
                <i class="fas fa-trash"></i> Remove
              </button>
            </div>

          </div>
          <?php endforeach; ?>
        </div>

        <!-- ── ORDER SUMMARY ───────────────────────────────── -->
        <div class="order-summary">
          <h3 style="color:var(--clr-white);margin-bottom:1.5rem;font-size:1.05rem;text-transform:uppercase;letter-spacing:.1em;">
            Order Summary
          </h3>
          <div class="summary-row">
            <span>Subtotal</span>
            <span id="cartTotal">&#8377;<?= number_format($total) ?></span>
          </div>
          <div class="summary-row">
            <span>Shipping</span>
            <span style="color:#4caf82;font-weight:700;">Free</span>
          </div>
          <div class="summary-total">
            <span>Total</span>
            <span class="total-amount" id="cartTotalFinal">&#8377;<?= number_format($total) ?></span>
          </div>
          <a href="checkout.php" class="btn btn-primary w-100" style="margin-top:1.5rem;">
            <i class="fas fa-lock"></i> Proceed to Checkout
          </a>
          <a href="shop.php" class="btn btn-ghost w-100" style="margin-top:.75rem;">
            <i class="fas fa-arrow-left"></i> Continue Shopping
          </a>
        </div>

      </div>
    <?php endif; ?>
  </div>
</section>

<script>
// ── helpers ────────────────────────────────────────────────────────────────────
function cartPost(body) {
  return fetch('cart.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: body
  }).then(r => r.json());
}

function updateTotals(total, count) {
  ['cartTotal','cartTotalFinal'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.innerHTML = '&#8377;' + total;
  });
  const badge = document.querySelector('.cart-badge');
  if (badge) {
    badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
  }
}

function animateRemove(row, cb) {
  row.style.transition = 'opacity .28s ease, transform .28s ease';
  row.style.opacity    = '0';
  row.style.transform  = 'translateX(-24px)';
  setTimeout(cb, 300);
}

function checkEmpty() {
  if (document.querySelectorAll('.cart-item').length === 0) {
    location.reload();
  }
}

// ── Remove ─────────────────────────────────────────────────────────────────────
function removeFromCart(btn) {
  const cartKey = btn.dataset.key;
  const row     = document.getElementById('cart-row-' + cartKey);

  cartPost('action=remove&cart_key=' + encodeURIComponent(cartKey))
    .then(data => {
      if (data.success) {
        if (row) animateRemove(row, () => { row.remove(); checkEmpty(); });
        updateTotals(data.total, data.count);
      }
    })
    .catch(() => { location.reload(); });
}

// ── Update qty ─────────────────────────────────────────────────────────────────
function updateCart(btn) {
  const cartKey = btn.dataset.key;
  const dir     = btn.dataset.dir;
  const row     = document.getElementById('cart-row-' + cartKey);
  const qtyEl   = document.getElementById('qty-' + cartKey);

  cartPost('action=update&cart_key=' + encodeURIComponent(cartKey) + '&qty_action=' + dir)
    .then(data => {
      if (!data.success) return;

      const currentQty = parseInt(qtyEl?.textContent || '1');
      const newQty     = dir === 'inc' ? currentQty + 1 : currentQty - 1;

      if (newQty <= 0) {
        if (row) animateRemove(row, () => { row.remove(); checkEmpty(); });
      } else {
        if (qtyEl) qtyEl.textContent = newQty;

        // Recalculate subtotal from unit price in the row
        const priceEl = row?.querySelector('.cart-item-price');
        if (priceEl) {
          const match = priceEl.textContent.match(/Unit:\s*₹([\d,]+)/);
          if (match) {
            const unit = parseInt(match[1].replace(/,/g, ''));
            const subEl = document.getElementById('subtotal-' + cartKey);
            if (subEl) subEl.innerHTML = '&#8377;' + (unit * newQty).toLocaleString('en-IN');
          }
        }
      }
      updateTotals(data.total, data.count);
    })
    .catch(() => { location.reload(); });
}
</script>

<?php require_once 'includes/footer.php'; ?>
