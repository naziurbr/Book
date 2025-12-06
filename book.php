<?php include '../includes/header.php'; ?>
<main class="book-detail-container">
  <section class="book-info">
    <!-- Cover, title, author, price, description -->
    <div class="actions">
      <a href="cart.php?action=add&id=BOOK_ID">🛒 Add to Cart</a>
      <a href="wishlist.php?action=add&id=BOOK_ID">❤️ Wishlist</a>
    </div>
  </section>
  <section class="reviews">
    <!-- Loop reviews -->
  </section>
  <section class="related">
    <!-- Related books -->
  </section>
</main>
<?php include '../includes/footer.php'; ?>
