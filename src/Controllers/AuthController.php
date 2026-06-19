<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User();
            if ($user->register($_POST['name'], $_POST['email'], $_POST['password'])) {
                header('Location: index.php?action=login');
                exit();
            }
        }
        if (!isset($_SESSION)) session_start();
        require_once __DIR__ . '/../../views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $user = $userModel->login($_POST['email'], $_POST['password']);
            if ($user) {
                if (!isset($_SESSION)) session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: index.php?action=dashboard');
                exit();
            } else {
                $error = "Credenciais inválidas!";
            }
        }
        require_once __DIR__ . '/../../views/auth/login.php';
    }

    public function logout() {
        if (!isset($_SESSION)) session_start();
        session_destroy();
        header('Location: index.php?action=login');
        exit();
    }
}