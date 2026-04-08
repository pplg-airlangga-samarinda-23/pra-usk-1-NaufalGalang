<?php
require_once '../app/models/User.php';

class UserController {
    private $db;

    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?controller=auth&action=login");
            exit();
        }
        if($_SESSION['role'] !== 'admin') {
            die("Akses tertolak. Hanya untuk Administrator.");
        }
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index() {
        $userModel = new User($this->db);
        $result = $userModel->readAll();
        $users = $result->fetchAll(PDO::FETCH_ASSOC);

        require_once '../app/views/user/index.php';
    }

    public function generateForm() {
        require_once '../app/views/user/form.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = new User($this->db);
            
            $userModel->nama = $_POST['nama'];
            $userModel->username = $_POST['username'];
            $userModel->password = $_POST['password'];
            $userModel->role = $_POST['role'];

            $userModel->create();

            header("Location: ?controller=user&action=index");
        }
    }

    public function delete() {
        if (isset($_GET['id'])) {
            // Prevent deletion of self
            if ($_GET['id'] == $_SESSION['user_id']) {
                 die("Tidak bisa menghapus akun yang sedang aktif.");
            }
            $userModel = new User($this->db);
            $userModel->id = $_GET['id'];
            $userModel->delete();
        }
        header("Location: ?controller=user&action=index");
    }
}
?>
