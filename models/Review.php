<?php
class Review {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Add review
    public function add($userId, $bookId, $title, $rating, $comment) {
        $stmt = $this->pdo->prepare("INSERT INTO reviews (user_id, book_id, title, rating, comment) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$userId, $bookId, $title, $rating, $comment]);
    }

    // Get reviews for a book
    public function getByBook($bookId) {
        $stmt = $this->pdo->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE book_id = ?");
        $stmt->execute([$bookId]);
        return $stmt->fetchAll();
    }
}
?>
