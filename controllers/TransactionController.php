<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/Transaction.php';

class TransactionController {
    private $transactionModel;

    public function __construct($pdo) {
        $this->transactionModel = new Transaction($pdo);
    }

    public function recordTransaction($orderId, $method, $reference, $currency, $amount, $status) {
        return $this->transactionModel->record($orderId, $method, $reference, $currency, $amount, $status);
    }

    public function getTransactionsByOrder($orderId) {
        return $this->transactionModel->getByOrder($orderId);
    }
}
?>
