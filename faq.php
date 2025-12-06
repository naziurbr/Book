<?php include '../includes/header.php'; ?>
<main class="faq-container">
  <h2>Frequently Asked Questions</h2>
  <div class="faq-item">
    <div class="faq-question">How do I register?</div>
    <div class="faq-answer">Click Sign Up and fill the form.</div>
  </div>
</main>
<?php include '../includes/footer.php'; ?>
<script>
document.querySelectorAll('.faq-question').forEach(q=>{
  q.addEventListener('click',()=>q.parentElement.classList.toggle('active'));
});
</script>
