<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Wishlist.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Author.php';

class AdminController {
    private $pdo;
    private $userModel;
    private $bookModel;
    private $orderModel;
    private $transactionModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->bookModel = new Book($pdo);
        $this->orderModel = new Order($pdo);
        $this->transactionModel = new Transaction($pdo);
    }

    /* ---------------- USER MANAGEMENT ---------------- */
    public function getAllUsers() {
        $stmt = $this->pdo->query("SELECT id, name, email, role, is_active, created_at FROM users");
        return $stmt->fetchAll();
    }

    public function deactivateUser($userId) {
        $stmt = $this->pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$userId]);
    }

    /* ---------------- BOOK MANAGEMENT ---------------- */
    public function addBook($title, $author_id, $category_id, $description, $price, $pdf, $audio, $cover, $preview) {
        return $this->bookModel->add($title, $author_id, $category_id, $description, $price, $pdf, $audio, $cover, $preview);
    }

    public function deleteBook($bookId) {
        $stmt = $this->pdo->prepare("UPDATE books SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$bookId]);
    }

    public function getAllBooks() {
        $stmt = $this->pdo->query("SELECT * FROM books WHERE is_active = 1");
        return $stmt->fetchAll();
    }

    /* ---------------- ORDER MANAGEMENT ---------------- */
    public function getAllOrders() {
        $stmt = $this->pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
        return $stmt->fetchAll();
    }

    public function updateOrderStatus($orderId, $status) {
        $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    }

    /* ---------------- TRANSACTION MANAGEMENT ---------------- */
    public function getAllTransactions() {
        $stmt = $this->pdo->query("SELECT * FROM transactions ORDER BY payment_date DESC");
        return $stmt->fetchAll();
    }

    /* ---------------- ANALYTICS ---------------- */
    public function getSalesReport() {
        $stmt = $this->pdo->query("SELECT MONTH(order_date) AS month, SUM(total_price) AS revenue 
                                   FROM orders WHERE status = 'Completed' 
                                   GROUP BY MONTH(order_date)");
        return $stmt->fetchAll();
    }

    public function getBestSellingBooks() {
        $stmt = $this->pdo->query("SELECT b.title, COUNT(o.id) AS sales_count 
                                   FROM orders o 
                                   JOIN books b ON o.id = b.id 
                                   GROUP BY b.title 
                                   ORDER BY sales_count DESC LIMIT 5");
        return $stmt->fetchAll();
    }
}
?>
