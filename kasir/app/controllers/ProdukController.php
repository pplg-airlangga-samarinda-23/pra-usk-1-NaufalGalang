<?php
require_once '../app/models/Produk.php';

class ProdukController {
    private $db;

    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?controller=auth&action=login");
            exit();
        }
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index() {
        $produkModel = new Produk($this->db);
        $result = $produkModel->readAll();
        $produks = $result->fetchAll(PDO::FETCH_ASSOC);

        require_once '../app/views/produk/index.php';
    }

    public function generateForm() {
        $produkModel = new Produk($this->db);
        $produkData = null;

        if (isset($_GET['id'])) {
            $produkModel->id = $_GET['id'];
            $produkModel->readOne();
            $produkData = $produkModel;
        }

        require_once '../app/views/produk/form.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $produkModel = new Produk($this->db);
            
            $produkModel->nama_produk = $_POST['nama_produk'];
            $produkModel->harga = $_POST['harga'];
            $produkModel->stok = $_POST['stok'];

            if (!empty($_POST['id'])) {
                $produkModel->id = $_POST['id'];
                $produkModel->update();
            } else {
                $produkModel->create();
            }

            header("Location: ?controller=produk&action=index");
        }
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $produkModel = new Produk($this->db);
            $produkModel->id = $_GET['id'];
            $produkModel->delete();
        }
        header("Location: ?controller=produk&action=index");
    }
}
?>
