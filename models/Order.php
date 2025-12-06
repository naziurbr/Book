<?php
class Order {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Create new order
    public function create($userId, $totalPrice, $status = 'Pending') {
        $stmt = $this->pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $totalPrice, $status]);
        return $this->pdo->lastInsertId();
    }

    // Get orders by user
    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
?>
