<?php
require_once '../../includes/db.php';
require_once '../../controllers/OrderController.php';

$orderController = new OrderController($pdo);

// Example: fetch cart items from session or DB
$cartItems = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopping Cart - Online Library</title>
  <link rel="stylesheet" href="../../assets/css/cart.css">
</head>
<body>
  <?php include '../../includes/header.php'; ?>

  <main class="cart-container">
    <h2>Your Shopping Cart</h2>

    <?php if (!empty($cartItems)): ?>
      <table class="cart-table">
        <thead>
          <tr>
            <th>Cover</th>
            <th>Title</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cartItems as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
          ?>
            <tr>
              <td><img src="../../assets/images/<?php echo $item['cover_image']; ?>" alt="<?php echo $item['title']; ?>"></td>
              <td><?php echo $item['title']; ?></td>
              <td>$<?php echo number_format($item['price'],2); ?></td>
              <td>
                <form method="POST" action="cart_view.php?action=update&id=<?php echo $item['id']; ?>">
                  <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                  <button type="submit">Update</button>
                </form>
              </td>
              <td>$<?php echo number_format($subtotal,2); ?></td>
              <td><a href="cart_view.php?action=remove&id=<?php echo $item['id']; ?>" class="btn remove">❌ Remove</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="cart-summary">
        <h3>Total: $<?php echo number_format($total,2); ?></h3>
        <a href="checkout_view.php" class="btn checkout">Proceed to Checkout</a>
      </div>
    <?php else: ?>
      <p>Your cart is empty. <a href="catalog_view.php">Browse books</a></p>
    <?php endif; ?>
  </main>

  <?php include '../../includes/footer.php'; ?>
</body>
</html>
