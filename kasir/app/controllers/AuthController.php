<?php
require_once '../app/models/User.php';

class AuthController {
    public function login() {
        if(isset($_SESSION['user_id'])) {
            header("Location: ?controller=dashboard&action=index");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $user = new User($db);

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($user->login($username, $password)) {
                // Set Session
                $_SESSION['user_id'] = $user->id;
                $_SESSION['nama'] = $user->nama;
                $_SESSION['role'] = $user->role;

                header("Location: ?controller=dashboard&action=index");
                exit();
            } else {
                $error = "Username atau password salah.";
                require_once '../app/views/auth/login.php';
                return;
            }
        }

        require_once '../app/views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: ?controller=auth&action=login");
        exit();
    }
}
?>
