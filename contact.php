<?php include '../includes/header.php'; ?>
<main class="contact-container">
  <h2>Contact Us</h2>
  <form method="POST" action="contact.php?action=send">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Your Message"></textarea>
    <button type="submit">Send</button>
  </form>
  <p>Email: support@onlinelibrary.com</p>
  <p>Phone: +123456789</p>
</main>
<?php include '../includes/footer.php'; ?>
