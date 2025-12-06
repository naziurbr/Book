<?php
class Wishlist {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Add to wishlist
    public function add($userId, $bookId) {
        $stmt = $this->pdo->prepare("INSERT INTO wishlist (user_id, book_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $bookId]);
    }

    // Remove from wishlist
    public function remove($userId, $bookId) {
        $stmt = $this->pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?");
        return $stmt->execute([$userId, $bookId]);
    }

    // Get wishlist by user
    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT w.*, b.title, b.cover_image FROM wishlist w JOIN books b ON w.book_id = b.id WHERE w.user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
?>
