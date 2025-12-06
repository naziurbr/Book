<?php include '../includes/header.php'; ?>
<main class="home-container">
  <h1>Welcome to Online Library</h1>
  <form method="GET" action="search.php">
    <input type="text" name="q" placeholder="Search books by title, author...">
    <button type="submit">Search</button>
  </form>
  <section class="featured">
    <h2>Featured Books</h2>
    <!-- Loop featured books -->
  </section>
  <div class="banner">🎉 Winter Sale: Get up to 50% off bestsellers!</div>
</main>
<?php include '../includes/footer.php'; ?>
