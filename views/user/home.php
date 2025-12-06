<?php
require_once 'includes/db.php';
require_once 'controllers/BookController.php';

$bookController = new BookController($pdo);
$featuredBooks = $bookController->searchBooks(''); // Example: fetch all or featured
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Library System</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #121212;
      color: #fff;
      margin: 0;
      padding: 0;
    }
    header {
      backdrop-filter: blur(10px);
      background: rgba(20,20,20,0.8);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .search-bar input {
      padding: 0.6rem;
      border-radius: 8px;
      border: none;
      width: 300px;
      transition: all 0.3s ease;
    }
    .search-bar input:focus {
      outline: none;
      box-shadow: 0 0 10px #00bfff;
    }
    .book-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      padding: 2rem;
    }
    .book-card {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(6px);
      border-radius: 12px;
      padding: 1rem;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .book-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    }
    .book-card img {
      width: 100%;
      border-radius: 8px;
    }
    .promo-banner {
      text-align: center;
      padding: 1rem;
      background: linear-gradient(90deg, #00bfff, #8a2be2);
      color: #fff;
      font-weight: bold;
      margin: 1rem 0;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <header>
    <h1>📚 Online Library</h1>
    <div class="search-bar">
      <form action="search.php" method="GET">
        <input type="text" name="q" placeholder="Search books by title, author...">
      </form>
    </div>
  </header>

  <div class="promo-banner">
    🎉 Winter Sale: Get up to 50% off bestsellers!
  </div>

  <section class="book-grid">
    <?php foreach ($featuredBooks as $book): ?>
      <div class="book-card">
        <img src="assets/images/<?php echo $book['cover_image']; ?>" alt="<?php echo $book['title']; ?>">
        <h3><?php echo $book['title']; ?></h3>
        <p><?php echo $book['author_id']; ?></p>
        <p>$<?php echo $book['price']; ?></p>
        <a href="book.php?id=<?php echo $book['id']; ?>">View Details</a>
      </div>
    <?php endforeach; ?>
  </section>
</body>
</html>
