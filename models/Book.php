<?php
class Book {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Add new book
    public function add($title, $author_id, $category_id, $description, $price, $pdf, $audio, $cover, $preview) {
        $stmt = $this->pdo->prepare("INSERT INTO books 
            (title, author_id, category_id, description, price, pdf_file, audio_file, cover_image, preview_file) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $author_id, $category_id, $description, $price, $pdf, $audio, $cover, $preview]);
    }

    // Get book by ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Search books
    public function search($keyword) {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE title LIKE ? OR description LIKE ?");
        $stmt->execute(['%' . $keyword . '%', '%' . $keyword . '%']);
        return $stmt->fetchAll();
    }

    // Get recommendations (same category)
    public function getRecommendations($categoryId, $excludeId) {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE category_id = ? AND id != ? LIMIT 5");
        $stmt->execute([$categoryId, $excludeId]);
        return $stmt->fetchAll();
    }
}
?>
