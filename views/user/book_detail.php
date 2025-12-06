<?php
require_once '../../includes/db.php';
require_once '../../controllers/BookController.php';
require_once '../../controllers/ReviewController.php';

$bookController   = new BookController($pdo);
$reviewController = new ReviewController($pdo);

$bookId = $_GET['id'] ?? null;
$book   = $bookController->getBook($bookId);
$reviews = $reviewController->getReviewsByBook($bookId);

// Recommendations (same category)
$relatedBooks = $bookController->getRecommendations($book['category_id'], $bookId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $book['title']; ?> - Online Library</title>
  <link rel="stylesheet" href="../../assets/css/book.css">
</head>
<body>
  <?php include '../../includes/header.php'; ?>

  <main class="book-detail-container">
    <!-- Book Info -->
    <section class="book-info">
      <img src="../../assets/images/<?php echo $book['cover_image']; ?>" alt="<?php echo $book['title']; ?>" class="cover">
      <div class="details">
        <h2><?php echo $book['title']; ?></h2>
        <p class="author">
          <?php 
            $stmt = $pdo->prepare("SELECT name FROM authors WHERE id = ?");
            $stmt->execute([$book['author_id']]);
            $author = $stmt->fetch();
            echo $author ? $author['name'] : 'Unknown Author';
          ?>
        </p>
        <p class="price">$<?php echo number_format($book['price'],2); ?></p>
        <p class="description"><?php echo $book['description']; ?></p>
        
        <div class="actions">
          <a href="cart_view.php?action=add&id=<?php echo $book['id']; ?>" class="btn cart">🛒 Add to Cart</a>
          <a href="wishlist.php?action=add&id=<?php echo $book['id']; ?>" class="btn wishlist">❤️ Add to Wishlist</a>
        </div>
      </div>
    </section>

    <!-- Reviews -->
    <section class="reviews">
      <h3>Customer Reviews</h3>
      <?php if ($reviews): ?>
        <?php foreach ($reviews as $review): ?>
          <div class="review-card">
            <strong><?php echo $review['name']; ?></strong>
            <span>⭐ <?php echo $review['rating']; ?>/5</span>
            <p><?php echo $review['comment']; ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No reviews yet. Be the first to review!</p>
      <?php endif; ?>
    </section>

    <!-- Related Books -->
    <section class="related">
      <h3>Related Books</h3>
      <div class="related-grid">
        <?php foreach ($relatedBooks as $related): ?>
          <div class="related-card">
            <img src="../../assets/images/<?php echo $related['cover_image']; ?>" alt="<?php echo $related['title']; ?>">
            <h4><?php echo $related['title']; ?></h4>
            <a href="book_detail.php?id=<?php echo $related['id']; ?>" class="btn">View</a>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <?php include '../../includes/footer.php'; ?>
</body>
</html>
