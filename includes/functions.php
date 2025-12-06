<?php
// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Password hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Simple recommendation (same category)
function getRecommendations($pdo, $bookId, $categoryId) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE category_id = ? AND id != ? LIMIT 5");
    $stmt->execute([$categoryId, $bookId]);
    return $stmt->fetchAll();
}
?>
