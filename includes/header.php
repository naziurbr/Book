<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Library</title>
  <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
