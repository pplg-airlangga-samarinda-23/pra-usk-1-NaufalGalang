<?php
class DashboardController {
    public function index() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?controller=auth&action=login");
            exit();
        }

        require_once '../app/views/dashboard/index.php';
    }
}
?>
