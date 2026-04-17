<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="/jerseystore/" class="logo" style="font-size:1.6rem;margin-bottom:1.5rem;display:flex;">
          <i class="fas fa-futbol"></i>
          Jersey<span class="logo-dot">Store</span>
        </a>
        <p style="line-height:1.8;margin-bottom:2rem;max-width:360px;font-size:.875rem;">
          The ultimate anthology of professional football kits. Curated for the elite fan who demands match-grade authenticity and luxury performance.
        </p>
        <div class="footer-social">
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="X / Twitter"><i class="fab fa-x-twitter"></i></a>
        </div>
      </div>
      <div>
        <h4 style="text-transform:uppercase;letter-spacing:.12em;margin-bottom:1.5rem;font-size:.78rem;font-family:var(--ff-head);">Collections</h4>
        <div class="footer-links">
          <a href="/jerseystore/shop.php"><i class="fas fa-chevron-right"></i> The Anthology</a>
          <a href="/jerseystore/shop.php?cat=Club"><i class="fas fa-chevron-right"></i> Elite Clubs</a>
          <a href="/jerseystore/shop.php?cat=National"><i class="fas fa-chevron-right"></i> National Icons</a>
          <a href="/jerseystore/shop.php?cat=Footwear"><i class="fas fa-chevron-right"></i> Performance Gear</a>
          <a href="/jerseystore/shop.php?cat=Equipment"><i class="fas fa-chevron-right"></i> Pro Equipment</a>
        </div>
      </div>
      <div>
        <h4 style="text-transform:uppercase;letter-spacing:.12em;margin-bottom:1.5rem;font-size:.78rem;font-family:var(--ff-head);">Assistance</h4>
        <div class="footer-links">
          <a href="/jerseystore/account.php"><i class="fas fa-chevron-right"></i> My Profile</a>
          <a href="#"><i class="fas fa-chevron-right"></i> Track Order</a>
          <a href="#"><i class="fas fa-chevron-right"></i> Elite Support</a>
          <a href="#"><i class="fas fa-chevron-right"></i> Returns Portal</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> JerseyStore. Crafted for the global game.</p>
      <div style="display:flex;gap:2rem;">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
      </div>
    </div>
  </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  <i class="fas fa-chevron-up"></i>
</button>

<!-- Toast -->
<div class="toast" id="toast">
  <i class="fas fa-circle-check toast-icon"></i>
  <span id="toastMsg">Added to cart!</span>
</div>

<script src="/jerseystore/assets/js/main.js"></script>
</body>
</html>
