<?php
require_once '../../includes/db.php';
require_once '../../controllers/BookController.php';

$bookController = new BookController($pdo);

// Capture filters from query string
$keyword   = $_GET['q'] ?? '';
$category  = $_GET['category'] ?? '';
$author    = $_GET['author'] ?? '';
$minPrice  = $_GET['minPrice'] ?? 0;
$maxPrice  = $_GET['maxPrice'] ?? 9999;
$sort      = $_GET['sort'] ?? 'title';

// Basic search (extend with filters later)
$books = $bookController->searchBooks($keyword);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Catalog - Online Library</title>
  <link rel="stylesheet" href="../../assets/css/catalog.css">
</head>
<body>
  <?php include '../../includes/header.php'; ?>

  <main class="catalog-container">
    <!-- Filter Sidebar -->
    <aside class="filters">
      <form method="GET">
        <input type="text" name="q" placeholder="Search books..." value="<?php echo $keyword; ?>">
        
        <select name="category">
          <option value="">All Categories</option>
          <!-- TODO: Populate categories dynamically -->
        </select>
        
        <select name="author">
          <option value="">All Authors</option>
          <!-- TODO: Populate authors dynamically -->
        </select>
        
        <input type="number" name="minPrice" placeholder="Min Price" value="<?php echo $minPrice; ?>">
        <input type="number" name="maxPrice" placeholder="Max Price" value="<?php echo $maxPrice; ?>">
        
        <select name="sort">
          <option value="title" <?php if($sort=='title') echo 'selected'; ?>>Sort by Title</option>
          <option value="price" <?php if($sort=='price') echo 'selected'; ?>>Sort by Price</option>
          <option value="created_at" <?php if($sort=='created_at') echo 'selected'; ?>>Newest First</option>
        </select>
        
        <button type="submit">Apply Filters</button>
      </form>
    </aside>

    <!-- Book Grid -->
    <section class="book-grid">
      <?php foreach ($books as $book): ?>
        <div class="book-card">
          <img src="../../assets/images/<?php echo $book['cover_image']; ?>" alt="<?php echo $book['title']; ?>">
          <h3><?php echo $book['title']; ?></h3>
          <p class="price">$<?php echo number_format($book['price'],2); ?></p>
          <div class="actions">
            <a href="book_detail.php?id=<?php echo $book['id']; ?>" class="btn">View</a>
            <a href="cart_view.php?action=add&id=<?php echo $book['id']; ?>" class="btn cart">🛒</a>
            <a href="wishlist.php?action=add&id=<?php echo $book['id']; ?>" class="btn wishlist">❤️</a>
          </div>
        </div>
      <?php endforeach; ?>
    </section>
  </main>

  <?php include '../../includes/footer.php'; ?>
</body>
</html>
