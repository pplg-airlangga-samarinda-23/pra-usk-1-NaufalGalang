<?php
class Penjualan {
    private $conn;
    private $table_name = "penjualan";
    private $detail_table = "detail_penjualan";

    public $id;
    public $tanggal_penjualan;
    public $total_harga;
    public $pelanggan_id;
    public $user_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createSale($items, $pelanggan_id, $user_id) {
        try {
            $this->conn->beginTransaction();

            // Calculate total and validate stock
            $total_harga = 0;
            foreach ($items as $item) {
                // Get current stock & price
                $stmt = $this->conn->prepare("SELECT harga, stok FROM produk WHERE id = ? FOR UPDATE");
                $stmt->execute([$item['produk_id']]);
                $produk = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$produk || $produk['stok'] < $item['jumlah']) {
                    throw new Exception("Stok tidak mencukupi untuk ID Produk: " . $item['produk_id']);
                }

                $subtotal = $produk['harga'] * $item['jumlah'];
                $total_harga += $subtotal;
            }

            // Insert Penjualan
            $query = "INSERT INTO " . $this->table_name . " (tanggal_penjualan, total_harga, pelanggan_id, user_id) VALUES (CURDATE(), ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$total_harga, $pelanggan_id, $user_id]);
            
            $penjualan_id = $this->conn->lastInsertId();

            // Insert details & reduce stock
            foreach ($items as $item) {
                // Get current stock & price
                $stmt = $this->conn->prepare("SELECT harga FROM produk WHERE id = ?");
                $stmt->execute([$item['produk_id']]);
                $produk = $stmt->fetch(PDO::FETCH_ASSOC);

                $subtotal = $produk['harga'] * $item['jumlah'];

                // Insert detail
                $queryDetail = "INSERT INTO " . $this->detail_table . " (penjualan_id, produk_id, jumlah_produk, subtotal) VALUES (?, ?, ?, ?)";
                $stmtDetail = $this->conn->prepare($queryDetail);
                $stmtDetail->execute([$penjualan_id, $item['produk_id'], $item['jumlah'], $subtotal]);

                // Update stock
                $queryStock = "UPDATE produk SET stok = stok - ? WHERE id = ?";
                $stmtStock = $this->conn->prepare($queryStock);
                $stmtStock->execute([$item['jumlah'], $item['produk_id']]);
            }

            $this->conn->commit();
            return $penjualan_id;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getAllSales() {
        $query = "SELECT p.*, pel.nama_pelanggan, u.nama as nama_kasir 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN pelanggan pel ON p.pelanggan_id = pel.id 
                  LEFT JOIN users u ON p.user_id = u.id
                  ORDER BY p.tanggal_penjualan DESC, p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getSaleDetail($penjualan_id) {
        $query = "SELECT dp.*, pr.nama_produk, pr.harga 
                  FROM " . $this->detail_table . " dp
                  LEFT JOIN produk pr ON dp.produk_id = pr.id
                  WHERE dp.penjualan_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$penjualan_id]);
        return $stmt;
    }
}
?>
