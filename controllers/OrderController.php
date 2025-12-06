<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    private $orderModel;

    public function __construct($pdo) {
        $this->orderModel = new Order($pdo);
    }

    public function createOrder($userId, $totalPrice) {
        return $this->orderModel->create($userId, $totalPrice);
    }

    public function getOrdersByUser($userId) {
        return $this->orderModel->getByUser($userId);
    }
}
?>
