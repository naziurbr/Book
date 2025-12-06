<?php
require_once '../../includes/db.php';
require_once '../../controllers/UserController.php';
require_once '../../controllers/OrderController.php';
require_once '../../controllers/WishlistController.php';

$userController     = new UserController($pdo);
$orderController    = new OrderController($pdo);
$wishlistController = new WishlistController($pdo);

// Example: fetch logged-in user
$userId = $_SESSION['user_id'] ?? null;
$user   = $userController->getUser($userId);
$orders = $orderController->getOrdersByUser($userId);
$wishlist = $wishlistController->getWishlist($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Account - Online Library</title>
  <link rel="stylesheet" href="../../assets/css/account.css">
</head>
<body>
  <?php include '../../includes/header.php'; ?>

  <main class="account-container">
    <h2>My Account</h2>

    <!-- Tab Navigation -->
    <div class="tabs">
      <button class="tab active" data-tab="profile">Profile</button>
      <button class="tab" data-tab="orders">Orders</button>
      <button class="tab" data-tab="wishlist">Wishlist</button>
    </div>

    <!-- Profile Tab -->
    <section id="profile" class="tab-content active">
      <h3>Profile Settings</h3>
      <form method="POST" action="account_view.php?action=updateProfile">
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
        <button type="submit" class="btn">Update Profile</button>
      </form>
    </section>

    <!-- Orders Tab -->
    <section id="orders" class="tab-content">
      <h3>Order History</h3>
      <?php if ($orders): ?>
        <table class="orders-table">
          <thead>
            <tr><th>ID</th><th>Date</th><th>Status</th><th>Total</th></tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo $order['order_date']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td>$<?php echo number_format($order['total_price'],2); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>No orders yet.</p>
      <?php endif; ?>
    </section>

    <!-- Wishlist Tab -->
    <section id="wishlist" class="tab-content">
      <h3>My Wishlist</h3>
      <?php if ($wishlist): ?>
        <div class="wishlist-grid">
          <?php foreach ($wishlist as $item): ?>
            <div class="wishlist-card">
              <img src="../../assets/images/<?php echo $item['cover_image']; ?>" alt="<?php echo $item['title']; ?>">
              <h4><?php echo $item['title']; ?></h4>
              <a href="book_detail.php?id=<?php echo $item['id']; ?>" class="btn">View</a>
              <a href="cart_view.php?action=add&id=<?php echo $item['id']; ?>" class="btn cart">🛒 Add to Cart</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p>Your wishlist is empty.</p>
      <?php endif; ?>
    </section>
  </main>

  <?php include '../../includes/footer.php'; ?>

  <script src="../../assets/js/account.js"></script>
</body>
</html>
