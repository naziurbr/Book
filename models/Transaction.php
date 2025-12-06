<?php
class Transaction {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Record transaction
    public function record($orderId, $method, $reference, $currency, $amount, $status = 'Pending') {
        $stmt = $this->pdo->prepare("INSERT INTO transactions 
            (order_id, payment_method, transaction_reference, currency, amount, transaction_status) 
            VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$orderId, $method, $reference, $currency, $amount, $status]);
    }

    // Get transactions by order
    public function getByOrder($orderId) {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}
?>
