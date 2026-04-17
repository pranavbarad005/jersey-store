<?php
require_once 'includes/db.php';

// ── Auth guard ────────────────────────────────────────────────────────────────
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    $_SESSION['login_message'] = 'Please login first to continue purchase.';
    header('Location: user_login.php');
    exit;
}

// ── Guard: empty cart ─────────────────────────────────────────────────────────
$rawCart = $_SESSION['cart'] ?? [];
if (empty($rawCart)) {
    header('Location: shop.php');
    exit;
}

// ── Build cart details — ONLY from session items ──────────────────────────────
// We use the product_id stored inside each session item (set at add-to-cart time).
// We never query all products — we query exactly the IDs present in the cart.
$total       = 0;
$cartDetails = [];

foreach ($rawCart as $cartKey => $item) {
    // product_id is always stored in the item since the last cart rewrite
    $pid = (int)($item['product_id'] ?? 0);
    if ($pid <= 0) continue;                    // skip any malformed legacy entry

    // Fetch only this specific product to get fresh price/name/image
    $stmt = $pdo->prepare(
        "SELECT id, name, price, image FROM products WHERE id = ? LIMIT 1"
    );
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    if (!$p) continue;                          // product deleted from DB — skip

    $qty      = max(1, (int)($item['quantity'] ?? 1));
    $price    = (float)$p['price'];
    $line     = $price * $qty;
    $total   += $line;

    $cartDetails[$cartKey] = [
        'cart_key'   => $cartKey,
        'product_id' => $p['id'],
        'name'       => $p['name'],
        'price'      => $price,
        'image'      => $p['image'],
        'quantity'   => $qty,
        'size'       => $item['size'] ?? '—',
        'subtotal'   => $line,
    ];
}

// If every item was invalid, treat as empty
if (empty($cartDetails)) {
    unset($_SESSION['cart']);
    header('Location: shop.php');
    exit;
}

// ── Order placement ───────────────────────────────────────────────────────────
$order_id = null;
$errors   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? $_SESSION['user_email'] ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $address   = trim($_POST['address']   ?? '');
    $city      = trim($_POST['city']      ?? '');
    $pincode   = trim($_POST['pincode']   ?? '');

    if (!$full_name)                                $errors[] = 'Full name is required.';
    if (!$phone)                                    $errors[] = 'Phone number is required.';
    elseif (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = 'Enter a valid 10-digit mobile number.';
    if (!$address || strlen($address) < 10)         $errors[] = 'Please enter a complete delivery address.';
    if (!$city)                                     $errors[] = 'City is required.';
    if (!$pincode)                                  $errors[] = 'Pincode is required.';
    elseif (!preg_match('/^\d{6}$/', $pincode))     $errors[] = 'Enter a valid 6-digit pincode.';

    if (empty($errors)) {
        // Insert order
        $stmt = $pdo->prepare(
            "INSERT INTO orders
             (user_id, customer_name, customer_email, customer_phone, address, city, pincode, total_price, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
        );
        $stmt->execute([
            $_SESSION['user_id'], $full_name, $email,
            $phone, $address, $city, $pincode, $total
        ]);
        $order_id = (int)$pdo->lastInsertId();

        // Insert order items + decrement stock
        $iStmt = $pdo->prepare(
            "INSERT INTO order_items (order_id, product_id, name, quantity, size, price)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $sStmt = $pdo->prepare(
            "UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?"
        );
        foreach ($cartDetails as $item) {
            // Normalise size — strip the em-dash placeholder, store NULL if no size
            $orderedSize = trim($item['size'] ?? '');
            $orderedSize = ($orderedSize === '—' || $orderedSize === '') ? null : $orderedSize;

            $iStmt->execute([
                $order_id, $item['product_id'],
                $item['name'], $item['quantity'], $orderedSize, $item['price']
            ]);
            $sStmt->execute([$item['quantity'], $item['product_id']]);
        }

        // Clear cart from session
        unset($_SESSION['cart']);
    }
}

require_once 'includes/header.php';
?>

<section class="section" style="padding-top:110px;">
  <div class="container">
    <div class="checkout-wrap">

      <?php if ($order_id): ?>
      <!-- ── SUCCESS ──────────────────────────────────────── -->
      <div class="checkout-success reveal">
        <div class="success-icon"><i class="fas fa-circle-check"></i></div>
        <h2 class="section-title">Order Confirmed!</h2>
        <p style="color:var(--clr-muted);margin:1.25rem 0 2.5rem;font-size:1rem;line-height:1.8;">
          Your order <strong style="color:var(--clr-gold);">#<?= $order_id ?></strong> has been placed successfully.<br>
          We will process and ship your items within 1–2 business days.
        </p>
        <div style="display:flex;gap:1.25rem;justify-content:center;flex-wrap:wrap;">
          <a href="account.php" class="btn btn-primary"><i class="fas fa-receipt"></i> View My Orders</a>
          <a href="shop.php" class="btn btn-outline"><i class="fas fa-store"></i> Continue Shopping</a>
        </div>
      </div>

      <?php else: ?>
      <!-- ── CHECKOUT FORM ────────────────────────────────── -->
      <div class="section-header reveal" style="text-align:center;">
        <div class="section-eyebrow" style="justify-content:center;">Final Step</div>
        <h2 class="section-title">Secure Checkout</h2>
        <p class="section-sub">
          <?= count($cartDetails) ?> item<?= count($cartDetails) > 1 ? 's' : '' ?> in your bag
        </p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
          <i class="fas fa-circle-exclamation"></i>
          <span><?= implode(' &nbsp;&bull;&nbsp; ', array_map('htmlspecialchars', $errors)) ?></span>
        </div>
      <?php endif; ?>

      <div class="checkout-grid">

        <!-- ── DELIVERY FORM ──────────────────────────────── -->
        <div class="form-card reveal">
          <form method="POST" id="checkoutForm" novalidate>
            <div class="checkout-form-section">
              <h3><i class="fas fa-map-location-dot"></i> Delivery Details</h3>

              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label" for="full_name">Full Name <span style="color:var(--clr-red)">*</span></label>
                  <input type="text" id="full_name" name="full_name" class="form-control" required
                         placeholder="John Doe" autocomplete="name"
                         value="<?= htmlspecialchars($_POST['full_name'] ?? $_SESSION['user_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                  <label class="form-label" for="phone">Phone <span style="color:var(--clr-red)">*</span></label>
                  <input type="tel" id="phone" name="phone" class="form-control" required
                         placeholder="9876543210" maxlength="10" autocomplete="tel"
                         value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="you@example.com" autocomplete="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? $_SESSION['user_email'] ?? '') ?>">
              </div>

              <div class="form-group">
                <label class="form-label" for="address">Delivery Address <span style="color:var(--clr-red)">*</span></label>
                <textarea id="address" name="address" class="form-control" rows="3" required
                          placeholder="House/Flat No., Street, Area, Landmark..."><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
              </div>

              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label" for="city">City <span style="color:var(--clr-red)">*</span></label>
                  <input type="text" id="city" name="city" class="form-control" required
                         placeholder="Mumbai" autocomplete="address-level2"
                         value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                </div>
                <div class="form-group">
                  <label class="form-label" for="pincode">Pincode <span style="color:var(--clr-red)">*</span></label>
                  <input type="text" id="pincode" name="pincode" class="form-control" required
                         placeholder="400001" maxlength="6" autocomplete="postal-code"
                         value="<?= htmlspecialchars($_POST['pincode'] ?? '') ?>">
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 place-order-btn">
              <i class="fas fa-lock"></i> Place Order — &#8377;<?= number_format($total) ?>
            </button>
            <p style="text-align:center;font-size:.72rem;color:var(--clr-muted);margin-top:.75rem;">
              <i class="fas fa-shield-halved" style="color:var(--clr-gold);margin-right:.3rem;"></i>
              Your information is encrypted and secure.
            </p>
          </form>
        </div>

        <!-- ── ORDER SUMMARY ──────────────────────────────── -->
        <div class="checkout-summary reveal">
          <h3>Order Summary</h3>

          <?php foreach ($cartDetails as $item): ?>
            <div class="summary-item">
              <div class="summary-item-img">
                <?php if ($item['image']): ?>
                  <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($item['image']) ?>"
                       alt="<?= htmlspecialchars($item['name']) ?>">
                <?php else: ?>
                  <div class="placeholder-img" style="font-size:1.2rem;"><i class="fas fa-shirt"></i></div>
                <?php endif; ?>
              </div>
              <div class="summary-item-info">
                <div class="summary-item-name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="summary-item-qty">
                  Size: <?= htmlspecialchars($item['size']) ?>
                  &nbsp;&bull;&nbsp; Qty: <?= $item['quantity'] ?>
                </div>
              </div>
              <div class="summary-item-price">&#8377;<?= number_format($item['subtotal']) ?></div>
            </div>
          <?php endforeach; ?>

          <div class="summary-row" style="margin-top:.5rem;">
            <span>Subtotal</span>
            <span style="color:var(--clr-white);font-weight:700;">&#8377;<?= number_format($total) ?></span>
          </div>
          <div class="summary-row">
            <span>Shipping</span>
            <span style="color:#4caf82;font-weight:700;"><i class="fas fa-truck-fast" style="margin-right:.3rem;"></i>Free</span>
          </div>
          <div class="summary-total">
            <span>Total</span>
            <span class="total-amount">&#8377;<?= number_format($total) ?></span>
          </div>

          <div style="margin-top:1.25rem;padding:1rem;background:rgba(201,169,110,.04);border:1px solid var(--clr-border);border-radius:var(--r-sm);font-size:.76rem;color:var(--clr-muted);display:flex;flex-direction:column;gap:.5rem;">
            <div style="display:flex;align-items:center;gap:.5rem;"><i class="fas fa-truck-fast" style="color:var(--clr-gold);"></i> Free express delivery (3–5 days)</div>
            <div style="display:flex;align-items:center;gap:.5rem;"><i class="fas fa-rotate-left" style="color:var(--clr-gold);"></i> Easy 7-day returns</div>
            <div style="display:flex;align-items:center;gap:.5rem;"><i class="fas fa-certificate" style="color:var(--clr-gold);"></i> 100% authentic products</div>
          </div>
        </div>

      </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
