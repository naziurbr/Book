<nav class="navbar">
  <div class="logo">
    <a href="../views/index.php">📚 Online Library</a>
  </div>
  <ul class="nav-links">
    <li><a href="../views/catalog.php">Catalog</a></li>
    <li><a href="../views/about.php">About</a></li>
    <li><a href="../views/contact.php">Contact</a></li>
    <li><a href="../views/blog.php">Blog</a></li>
    <li><a href="../views/offers.php">Offers</a></li>
  </ul>
  <div class="nav-actions">
    <form method="GET" action="../views/search.php" class="search-bar">
      <input type="text" name="q" placeholder="Search books...">
      <button type="submit">🔍</button>
    </form>
    <a href="../views/cart.php" class="cart-icon">🛒</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="../views/account/profile.php" class="account-link">👤 Account</a>
      <a href="../views/account/logout.php" class="logout-link">Logout</a>
    <?php else: ?>
      <a href="../views/account/login.php" class="login-link">Login</a>
    <?php endif; ?>
  </div>
</nav>
