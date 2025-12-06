<?php include '../includes/header.php'; ?>
<main class="search-container">
  <h2>Search Results</h2>
  <p>Showing results for "<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"</p>
  <section class="book-grid">
    <!-- Loop search results -->
  </section>
</main>
<?php include '../includes/footer.php'; ?>
