<?php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit;
}

$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$_SESSION['user_id']]);
$orders = $orders->fetchAll();
?>

<section class="section" style="padding-top:110px;">
  <div class="container">
    <div class="section-header reveal">
      <div class="section-eyebrow">My Profile</div>
      <h2 class="section-title">Hello, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
      <p class="section-sub">Manage your orders and account details.</p>
    </div>

    <div class="account-grid">
      <!-- Sidebar -->
      <aside>
        <div style="background:var(--clr-surface);padding:2.5rem 2rem;border-radius:var(--radius-lg);border:1px solid var(--clr-border);text-align:center;position:sticky;top:90px;">
          <div style="width:90px;height:90px;background:linear-gradient(135deg,var(--clr-accent),var(--clr-accent-dk));color:var(--clr-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.2rem;margin:0 auto 1.5rem;font-weight:900;font-family:var(--ff-head);">
            <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
          </div>
          <h3 style="color:var(--clr-white);margin-bottom:.4rem;"><?= htmlspecialchars($_SESSION['user_name']) ?></h3>
          <p style="color:var(--clr-text-muted);font-size:.82rem;margin-bottom:2rem;"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
          <a href="shop.php" class="btn btn-outline w-100" style="margin-bottom:.75rem;"><i class="fas fa-store"></i> Browse Shop</a>
          <a href="user_logout.php" class="btn btn-ghost w-100" style="color:#ef4444;border-color:rgba(239,68,68,.2);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </aside>

      <!-- Orders -->
      <main>
        <h3 style="margin-bottom:2rem;color:var(--clr-white);font-size:1.4rem;display:flex;align-items:center;gap:.75rem;">
          <i class="fas fa-receipt" style="color:var(--clr-accent);"></i> Order History
        </h3>

        <?php if (empty($orders)): ?>
          <div style="background:var(--clr-surface);padding:5rem 2rem;border-radius:var(--radius-lg);border:1px solid var(--clr-border);text-align:center;" class="reveal">
            <i class="fas fa-box-open" style="font-size:3.5rem;color:var(--clr-border2);margin-bottom:2rem;display:block;"></i>
            <p style="color:var(--clr-text-muted);margin-bottom:2rem;">You haven't placed any orders yet.</p>
            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
          </div>
        <?php else: ?>
          <?php foreach ($orders as $o):
            $items = $pdo->prepare("SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
            $items->execute([$o['id']]);
            $items = $items->fetchAll();
            $statusColors = ['delivered'=>'#22c55e','pending'=>'#f59e0b','shipped'=>'#60a5fa','processing'=>'#a78bfa','cancelled'=>'#ef4444'];
            $sc = $statusColors[$o['status']] ?? 'var(--clr-text-muted)';
          ?>
          <div class="reveal" style="background:var(--clr-surface);border:1px solid var(--clr-border);border-radius:var(--radius-lg);padding:1.75rem;margin-bottom:1.25rem;transition:var(--transition);">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.25rem;padding-bottom:1.25rem;border-bottom:1px solid var(--clr-border);">
              <div>
                <span style="font-weight:900;color:var(--clr-accent);font-size:1rem;letter-spacing:.05em;">#<?= $o['id'] ?></span>
                <span style="color:var(--clr-text-muted);font-size:.8rem;margin-left:1rem;"><?= date('d M Y', strtotime($o['created_at'])) ?></span>
              </div>
              <div style="display:flex;align-items:center;gap:1.5rem;">
                <span style="font-weight:800;color:var(--clr-white);">&#8377;<?= number_format($o['total_price']) ?></span>
                <span style="font-size:.65rem;padding:5px 14px;border-radius:var(--radius-full);font-weight:800;letter-spacing:.08em;background:rgba(0,0,0,.3);color:<?= $sc ?>;border:1px solid <?= $sc ?>;text-transform:uppercase;">
                  <?= $o['status'] ?>
                </span>
              </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:.6rem;">
              <?php foreach ($items as $item): ?>
                <div style="display:flex;align-items:center;gap:1rem;">
                  <div style="width:48px;height:48px;border-radius:var(--radius-sm);background:#fff;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                    <?php if ($item['image']): ?>
                      <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($item['image']) ?>" style="width:100%;height:100%;object-fit:contain;">
                    <?php else: ?>
                      <i class="fas fa-shirt" style="color:#ccc;"></i>
                    <?php endif; ?>
                  </div>
                  <div style="flex:1;">
                    <div style="font-weight:600;color:var(--clr-white);font-size:.875rem;"><?= htmlspecialchars($item['name']) ?></div>
                    <div style="color:var(--clr-text-muted);font-size:.78rem;">Qty: <?= $item['quantity'] ?> &nbsp;|&nbsp; &#8377;<?= number_format($item['price']) ?> each</div>
                  </div>
                  <div style="font-weight:700;color:var(--clr-accent);">&#8377;<?= number_format($item['price'] * $item['quantity']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
            <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--clr-border);font-size:.8rem;color:var(--clr-text-muted);">
              <i class="fas fa-location-dot" style="color:var(--clr-accent);margin-right:.4rem;"></i>
              <?= htmlspecialchars($o['address']) ?>, <?= htmlspecialchars($o['city']) ?> - <?= htmlspecialchars($o['pincode']) ?>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </main>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
