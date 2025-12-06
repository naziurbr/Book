<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/Review.php';

class ReviewController {
    private $reviewModel;

    public function __construct($pdo) {
        $this->reviewModel = new Review($pdo);
    }

    public function addReview($userId, $bookId, $title, $rating, $comment) {
        return $this->reviewModel->add($userId, $bookId, $title, $rating, $comment);
    }

    public function getReviewsByBook($bookId) {
        return $this->reviewModel->getByBook($bookId);
    }
}
?>
