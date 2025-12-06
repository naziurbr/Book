<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../includes/auth.php';

class UserController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    // Register new user
    public function register($name, $email, $password) {
        return $this->userModel->register($name, $email, $password);
    }

    // Login user
    public function login($email, $password) {
        $user = $this->userModel->login($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

    // Logout
    public function logout() {
        session_destroy();
        header("Location: ../index.php");
        exit();
    }

    // Get profile
    public function getProfile($id) {
        return $this->userModel->getById($id);
    }
}
?>
