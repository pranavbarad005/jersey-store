<?php
require_once '../includes/db.php';
if (!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

// ── Status update ─────────────────────────────────────────────────────────────
if (isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([trim($_POST['status']), (int)$_POST['order_id']]);
    header('Location: orders.php?updated=1');
    exit;
}

$updated = isset($_GET['updated']);

// ── Fetch all orders ──────────────────────────────────────────────────────────
$orders = $pdo->query(
    "SELECT * FROM orders ORDER BY created_at DESC"
)->fetchAll();

// ── Fetch all order items with size in one query ──────────────────────────────
// Keyed by order_id for fast lookup
$itemsStmt = $pdo->query(
    "SELECT oi.order_id, oi.name, oi.quantity, oi.size, oi.price,
            p.image
     FROM order_items oi
     LEFT JOIN products p ON p.id = oi.product_id
     ORDER BY oi.order_id, oi.id"
);
$allItems = [];
foreach ($itemsStmt->fetchAll() as $row) {
    $allItems[$row['order_id']][] = $row;
}

// ── Status colour map ─────────────────────────────────────────────────────────
$statusBg   = [
    'delivered'  => 'rgba(45,106,79,.15)',
    'pending'    => 'rgba(201,169,110,.12)',
    'shipped'    => 'rgba(59,130,246,.12)',
    'processing' => 'rgba(139,46,46,.15)',
    'cancelled'  => 'rgba(155,35,53,.12)',
];
$statusClr  = [
    'delivered'  => '#4caf82',
    'pending'    => '#c9a96e',
    'shipped'    => '#60a5fa',
    'processing' => '#a63d3d',
    'cancelled'  => '#c0394f',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders — JerseyStore Admin</title>
  <link rel="stylesheet" href="/jerseystore/assets/css/style.css">
  <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* ── Order item rows inside the items cell ─────────────── */
    .order-item-row {
      display: flex;
      align-items: center;
      gap: .65rem;
      padding: .45rem 0;
      border-bottom: 1px solid var(--clr-border);
    }
    .order-item-row:last-child { border-bottom: none; }

    .order-item-thumb {
      width: 38px; height: 38px;
      border-radius: var(--r-sm);
      background: #f5f0eb;
      border: 1px solid var(--clr-border);
      overflow: hidden;
      flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
    }
    .order-item-thumb img {
      width: 100%; height: 100%; object-fit: contain;
    }

    .order-item-detail { flex: 1; min-width: 0; }
    .order-item-name {
      font-size: .78rem; font-weight: 700;
      color: var(--clr-white);
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
      max-width: 180px;
    }
    .order-item-meta {
      display: flex; align-items: center; gap: .5rem;
      margin-top: .18rem; flex-wrap: wrap;
    }

    /* Size badge */
    .size-badge {
      display: inline-flex; align-items: center;
      padding: 2px 8px;
      border-radius: 4px;
      background: rgba(201,169,110,.12);
      border: 1px solid rgba(201,169,110,.25);
      color: var(--clr-gold);
      font-size: .62rem; font-weight: 800;
      text-transform: uppercase; letter-spacing: .06em;
      white-space: nowrap;
    }
    .size-badge-na {
      background: rgba(255,255,255,.04);
      border-color: var(--clr-border);
      color: var(--clr-muted);
    }

    .qty-badge {
      font-size: .68rem; font-weight: 700;
      color: var(--clr-muted);
    }
  </style>
</head>
<body class="admin-layout">

<?php include '_sidebar.php'; ?>

<main class="admin-main">
  <header class="admin-header">
    <div>
      <h1>Orders</h1>
      <p>Monitor and fulfill customer orders.</p>
    </div>
    <div style="font-size:.8rem;color:var(--clr-muted);">
      <?= count($orders) ?> order<?= count($orders) !== 1 ? 's' : '' ?> total
    </div>
  </header>

  <?php if ($updated): ?>
    <div class="alert alert-success">
      <i class="fas fa-circle-check"></i> Order status updated successfully.
    </div>
  <?php endif; ?>

  <?php if (empty($orders)): ?>
    <div style="padding:4rem 2rem;text-align:center;background:rgba(255,255,255,.02);
                border:1px dashed var(--clr-border2);border-radius:var(--r-lg);margin-top:2rem;">
      <i class="fas fa-receipt"
         style="font-size:2.5rem;color:var(--clr-muted);display:block;margin-bottom:1.5rem;"></i>
      <h3 style="color:var(--clr-white);margin-bottom:.5rem;">No Orders Yet</h3>
      <p style="color:var(--clr-muted);">Orders will appear here once customers start purchasing.</p>
    </div>

  <?php else: ?>
    <div class="table-container reveal">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Delivery Address</th>
            <th>Items &amp; Size</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Update</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o):
            $sc  = $statusBg[$o['status']]  ?? 'rgba(255,255,255,.05)';
            $st  = $statusClr[$o['status']] ?? 'var(--clr-muted)';
            $ois = $allItems[$o['id']]       ?? [];
          ?>
          <tr>

            <!-- Order ID + date -->
            <td>
              <div style="font-weight:900;color:var(--clr-gold);letter-spacing:.05em;font-size:.9rem;">
                #<?= $o['id'] ?>
              </div>
              <div style="font-size:.7rem;color:var(--clr-muted);margin-top:.2rem;">
                <?= date('d M Y', strtotime($o['created_at'])) ?>
              </div>
            </td>

            <!-- Customer -->
            <td>
              <div style="font-weight:700;color:var(--clr-white);font-size:.85rem;">
                <?= htmlspecialchars($o['customer_name']) ?>
              </div>
              <div style="font-size:.75rem;color:var(--clr-muted);margin-top:.15rem;">
                <?= htmlspecialchars($o['customer_phone']) ?>
              </div>
              <?php if ($o['customer_email']): ?>
                <div style="font-size:.7rem;color:var(--clr-muted);">
                  <?= htmlspecialchars($o['customer_email']) ?>
                </div>
              <?php endif; ?>
            </td>

            <!-- Address -->
            <td style="max-width:180px;">
              <div style="font-size:.78rem;color:var(--clr-muted);line-height:1.55;">
                <?= htmlspecialchars($o['address']) ?>,<br>
                <?= htmlspecialchars($o['city']) ?> — <?= htmlspecialchars($o['pincode']) ?>
              </div>
            </td>

            <!-- Items + Size (the key column) -->
            <td style="min-width:220px;max-width:280px;">
              <?php if (empty($ois)): ?>
                <span style="color:var(--clr-muted);font-size:.75rem;font-style:italic;">No items</span>
              <?php else: ?>
                <?php foreach ($ois as $item):
                  $sizeVal  = trim($item['size'] ?? '');
                  $hasSize  = ($sizeVal !== '' && $sizeVal !== '—');
                ?>
                  <div class="order-item-row">

                    <!-- Thumbnail -->
                    <div class="order-item-thumb">
                      <?php if (!empty($item['image'])): ?>
                        <img src="/jerseystore/assets/uploads/<?= htmlspecialchars($item['image']) ?>"
                             alt="<?= htmlspecialchars($item['name']) ?>">
                      <?php else: ?>
                        <i class="fas fa-shirt"
                           style="font-size:.85rem;color:var(--clr-border2);"></i>
                      <?php endif; ?>
                    </div>

                    <!-- Name + size + qty -->
                    <div class="order-item-detail">
                      <div class="order-item-name"
                           title="<?= htmlspecialchars($item['name']) ?>">
                        <?= htmlspecialchars($item['name']) ?>
                      </div>
                      <div class="order-item-meta">
                        <?php if ($hasSize): ?>
                          <span class="size-badge">
                            <i class="fas fa-tag"
                               style="font-size:.55rem;margin-right:.3rem;"></i>
                            <?= htmlspecialchars($sizeVal) ?>
                          </span>
                        <?php else: ?>
                          <span class="size-badge size-badge-na">N/A</span>
                        <?php endif; ?>
                        <span class="qty-badge">× <?= (int)$item['quantity'] ?></span>
                      </div>
                    </div>

                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </td>

            <!-- Amount -->
            <td style="font-weight:800;color:var(--clr-white);white-space:nowrap;font-size:.9rem;">
              &#8377;<?= number_format($o['total_price']) ?>
            </td>

            <!-- Status badge -->
            <td>
              <span style="display:inline-flex;align-items:center;
                           font-size:.65rem;padding:5px 12px;
                           border-radius:var(--r-full);font-weight:800;
                           letter-spacing:.08em;text-transform:uppercase;
                           background:<?= $sc ?>;color:<?= $st ?>;
                           border:1px solid <?= $st ?>;">
                <?= ucfirst($o['status']) ?>
              </span>
            </td>

            <!-- Update status -->
            <td>
              <form action="orders.php" method="POST" class="status-update-form"
                    style="display:flex;gap:.4rem;align-items:center;">
                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                <select name="status" class="form-control"
                        style="padding:.45rem .65rem;font-size:.72rem;width:125px;">
                  <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                    <option value="<?= $s ?>"
                            <?= $o['status'] === $s ? 'selected' : '' ?>>
                      <?= ucfirst($s) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" name="update_status"
                        class="btn btn-primary btn-sm" title="Update Status">
                  <i class="fas fa-check"></i>
                </button>
              </form>
            </td>

          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
