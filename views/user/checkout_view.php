<?php
require_once '../../includes/db.php';
require_once '../../controllers/OrderController.php';

$orderController = new OrderController($pdo);

// Example: fetch cart items from session
$cartItems = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Online Library</title>
  <link rel="stylesheet" href="../../assets/css/cart.css">
</head>
<body>
  <?php include '../../includes/header.php'; ?>

  <main class="checkout-container">
    <h2>Checkout</h2>

    <!-- Progress Bar -->
    <div class="progress-bar">
      <div class="step active">Shipping</div>
      <div class="step">Billing</div>
      <div class="step">Payment</div>
      <div class="step">Review</div>
    </div>

    <!-- Checkout Form -->
    <form method="POST" action="checkout_view.php?action=placeOrder" class="checkout-form">
      <!-- Shipping Info -->
      <section class="checkout-section">
        <h3>Shipping Information</h3>
        <input type="text" name="shipping_name" placeholder="Full Name" required>
        <input type="text" name="shipping_address" placeholder="Address" required>
        <input type="text" name="shipping_city" placeholder="City" required>
        <input type="text" name="shipping_zip" placeholder="ZIP Code" required>
      </section>

      <!-- Billing Info -->
      <section class="checkout-section">
        <h3>Billing Information</h3>
        <input type="text" name="billing_name" placeholder="Full Name" required>
        <input type="text" name="billing_address" placeholder="Address" required>
        <input type="text" name="billing_city" placeholder="City" required>
        <input type="text" name="billing_zip" placeholder="ZIP Code" required>
      </section>

      <!-- Payment Options -->
      <section class="checkout-section">
        <h3>Payment Method</h3>
        <label><input type="radio" name="payment" value="card" required> Credit/Debit Card</label>
        <label><input type="radio" name="payment" value="paypal"> PayPal</label>
        <label><input type="radio" name="payment" value="cod"> Cash on Delivery</label>
      </section>

      <!-- Order Summary -->
      <section class="checkout-section">
        <h3>Order Summary</h3>
        <ul>
          <?php foreach ($cartItems as $item): ?>
            <li><?php echo $item['title']; ?> x <?php echo $item['quantity']; ?> — $<?php echo number_format($item['price'] * $item['quantity'],2); ?></li>
          <?php endforeach; ?>
        </ul>
        <strong>Total: $<?php echo number_format($total,2); ?></strong>
      </section>

      <button type="submit" class="btn checkout">Place Order</button>
    </form>
  </main>

  <?php include '../../includes/footer.php'; ?>
</body>
</html>
