<?php
require_once __DIR__ . '/db.php';

// Fetch Dynamic Hero Section Data Safely
$hero = [
    'eyebrow_text' => 'Professional Grade Kits • Season 2025-27',
    'heading_line_1' => 'Elite Gear for',
    'heading_line_2' => 'The Modern Athlete',
    'paragraph_text' => 'Premium football jerseys and gear.',
    'primary_btn_text' => 'Shop Now',
    'primary_btn_link' => 'shop.php',
    'secondary_btn_text' => 'Explore',
    'secondary_btn_link' => 'shop.php?cat=Club'
];

try {
    $heroStmt = $pdo->query("SELECT * FROM hero_section LIMIT 1");
    $dbHero = $heroStmt->fetch();
    if ($dbHero) {
        $hero = array_merge($hero, array_filter($dbHero));
    }
} catch (PDOException $e) {
    // Silently fallback to default hero content if table is missing or DB errors
}

$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <title>JerseyStore — Premium Football Jerseys</title>
  <link rel="stylesheet" href="/jerseystore/assets/css/style.css">
  <link rel="stylesheet" href="/jerseystore/assets/css/premium.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader"><div class="loader-ring"></div></div>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
  <a href="/jerseystore/" onclick="closeMobileNav()"><i class="fas fa-home"></i> Home</a>
  <a href="/jerseystore/shop.php" onclick="closeMobileNav()"><i class="fas fa-store"></i> All Products</a>
  <a href="/jerseystore/shop.php?cat=Club" onclick="closeMobileNav()"><i class="fas fa-shield-halved"></i> Clubs</a>
  <a href="/jerseystore/shop.php?cat=National" onclick="closeMobileNav()"><i class="fas fa-globe"></i> National</a>
  <a href="/jerseystore/shop.php?cat=Equipment" onclick="closeMobileNav()"><i class="fas fa-futbol"></i> Gear</a>
  <a href="/jerseystore/shop.php?cat=Footwear" onclick="closeMobileNav()"><i class="fas fa-shoe-prints"></i> Footwear</a>
  <!-- Mobile Search -->
  <form action="/jerseystore/shop.php" method="GET" class="mobile-nav-search" onsubmit="closeMobileNav()">
    <input type="text" name="search" placeholder="Search jerseys, clubs..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" aria-label="Search products">
    <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
  </form>
  <div class="mobile-nav-footer">
    <?php if($isLoggedIn): ?>
      <a href="/jerseystore/account.php" class="btn btn-ghost" onclick="closeMobileNav()">
        <i class="fas fa-circle-user"></i> Profile
      </a>
      <a href="/jerseystore/user_logout.php" class="btn btn-outline" onclick="closeMobileNav()">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    <?php else: ?>
      <a href="/jerseystore/user_login.php" class="btn btn-ghost" onclick="closeMobileNav()">Login</a>
      <a href="/jerseystore/register.php" class="btn btn-primary" onclick="closeMobileNav()">Join Now</a>
    <?php endif; ?>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar" id="navbar">
  <div class="container">
    <div class="nav-left">
      <a href="/jerseystore/" class="logo">
        <i class="fas fa-futbol"></i>
        Jersey<span class="logo-dot">Store</span>
      </a>
    </div>

    <ul class="nav-links">
      <li><a href="/jerseystore/">Home</a></li>
      <li><a href="/jerseystore/shop.php">All Products</a></li>
      <li><a href="/jerseystore/shop.php?cat=Club">Clubs</a></li>
      <li><a href="/jerseystore/shop.php?cat=National">National</a></li>
      <li><a href="/jerseystore/shop.php?cat=Equipment">Gear</a></li>
      <li><a href="/jerseystore/shop.php?cat=Footwear">Footwear</a></li>
    </ul>

    <div class="nav-right">
      <!-- Inline search bar -->
      <form action="/jerseystore/shop.php" method="GET" class="nav-search">
        <input type="text" name="search"
               placeholder="Search jerseys, clubs..."
               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
               aria-label="Search products">
        <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
      </form>
      <div class="nav-actions">
        <?php if($isLoggedIn): ?>
          <a href="/jerseystore/account.php" class="nav-icon-link profile-link" title="My Account">
            <i class="fas fa-circle-user"></i>
            <span class="user-name-short"><?= explode(' ', htmlspecialchars($_SESSION['user_name']))[0] ?></span>
          </a>
          <a href="/jerseystore/user_logout.php" class="nav-icon-link" title="Logout">
            <i class="fas fa-sign-out-alt"></i>
          </a>
        <?php else: ?>
          <a href="/jerseystore/user_login.php" class="nav-icon-link" title="Login">
            <i class="fas fa-user-lock"></i>
          </a>
        <?php endif; ?>

        <a href="/jerseystore/cart.php" class="cart-btn" aria-label="Shopping Bag">
          <i class="fas fa-shopping-bag"></i>
          <?php if($cartCount > 0): ?>
            <span class="cart-badge"><?= $cartCount ?></span>
          <?php endif; ?>
        </a>

        <button class="hamburger" id="hamburger" aria-label="Toggle Navigation" onclick="toggleMobileNav()">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </div>
</nav>
