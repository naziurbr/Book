<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/Book.php';

class BookController {
    private $bookModel;

    public function __construct($pdo) {
        $this->bookModel = new Book($pdo);
    }

    public function addBook($title, $author_id, $category_id, $description, $price, $pdf, $audio, $cover, $preview) {
        return $this->bookModel->add($title, $author_id, $category_id, $description, $price, $pdf, $audio, $cover, $preview);
    }

    public function getBook($id) {
        return $this->bookModel->getById($id);
    }

    public function searchBooks($keyword) {
        return $this->bookModel->search($keyword);
    }

    public function getRecommendations($categoryId, $excludeId) {
        return $this->bookModel->getRecommendations($categoryId, $excludeId);
    }
}
?>
