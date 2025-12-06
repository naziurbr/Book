<?php include '../includes/header.php'; ?>
<main class="newsletter-container">
  <h2>Subscribe to Our Newsletter</h2>
  <form method="POST" action="newsletter.php?action=subscribe">
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit">Subscribe</button>
  </form>
</main>
<?php include '../includes/footer.php'; ?>
