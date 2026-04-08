<?php
require_once '../app/models/Penjualan.php';
require_once '../app/models/Produk.php';

class PenjualanController {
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
        $penjualanModel = new Penjualan($this->db);
        $result = $penjualanModel->getAllSales();
        $sales = $result->fetchAll(PDO::FETCH_ASSOC);

        require_once '../app/views/penjualan/index.php';
    }

    public function create() {
        $produkModel = new Produk($this->db);
        $result = $produkModel->readAll();
        $produks = $result->fetchAll(PDO::FETCH_ASSOC);

        require_once '../app/views/penjualan/form.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['produk_id'])) {
            $penjualanModel = new Penjualan($this->db);
            
            $items = array();
            for ($i = 0; $i < count($_POST['produk_id']); $i++) {
                if ($_POST['jumlah'][$i] > 0) {
                    $items[] = array(
                        'produk_id' => $_POST['produk_id'][$i],
                        'jumlah' => $_POST['jumlah'][$i]
                    );
                }
            }

            if (count($items) > 0) {
                // Default pelanggan_id to 1 (General Customer) since not fully implemented yet
                $pelanggan_id = 1; 
                $user_id = $_SESSION['user_id'];

                $sale = $penjualanModel->createSale($items, $pelanggan_id, $user_id);

                if ($sale) {
                    header("Location: ?controller=penjualan&action=detail&id=" . $sale);
                    exit();
                } else {
                    echo "Gagal menyimpan penjualan. Pastikan stok mencukupi.";
                    return;
                }
            }
        }
        header("Location: ?controller=penjualan&action=create");
    }

    public function detail() {
        if (isset($_GET['id'])) {
            $penjualanModel = new Penjualan($this->db);
            $result = $penjualanModel->getSaleDetail($_GET['id']);
            $details = $result->fetchAll(PDO::FETCH_ASSOC);
            require_once '../app/views/penjualan/detail.php';
        }
    }
}
?>
