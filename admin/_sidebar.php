<?php
// Shared admin sidebar — included by all admin pages
$currentPage = basename($_SERVER['PHP_SELF']);
function adminNavLink($href, $icon, $label, $current) {
    $active = (basename($href) === $current) ? ' active' : '';
    echo "<a href=\"$href\" class=\"admin-nav-link$active\"><i class=\"fas fa-$icon\"></i> <span>$label</span></a>";
}
?>
<aside class="admin-sidebar" id="adminSidebar">
  <div class="admin-sidebar-logo">
    <a href="/jerseystore/" class="logo" style="font-size:1.4rem;">
      <i class="fas fa-futbol"></i>
      Jersey<span class="logo-dot">Store</span>
    </a>
    <div class="admin-sidebar-label">Elite Control</div>
  </div>
  <nav class="admin-nav">
    <?php adminNavLink('index.php',       'chart-line',  'Dashboard',  $currentPage); ?>
    <?php adminNavLink('products.php',    'shirt',       'Products',   $currentPage); ?>
    <?php adminNavLink('add_product.php', 'plus-circle', 'Add Product',$currentPage); ?>
    <?php adminNavLink('categories.php',  'tags',        'Categories', $currentPage); ?>
    <?php adminNavLink('orders.php',      'receipt',     'Orders',     $currentPage); ?>
    <div style="flex:1;"></div>
    <a href="/jerseystore/" target="_blank" class="admin-nav-link"><i class="fas fa-eye"></i> <span>View Store</span></a>
    <a href="logout.php" class="admin-nav-link" style="color:var(--clr-red);"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
  </nav>
</aside>
