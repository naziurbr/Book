<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/Wishlist.php';

class WishlistController {
    private $wishlistModel;

    public function __construct($pdo) {
        $this->wishlistModel = new Wishlist($pdo);
    }

    public function addToWishlist($userId, $bookId) {
        return $this->wishlistModel->add($userId, $bookId);
    }

    public function removeFromWishlist($userId, $bookId) {
        return $this->wishlistModel->remove($userId, $bookId);
    }

    public function getWishlistByUser($userId) {
        return $this->wishlistModel->getByUser($userId);
    }
}
?>
