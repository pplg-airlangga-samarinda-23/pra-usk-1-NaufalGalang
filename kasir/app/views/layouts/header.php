<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir Pro</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <h2>📦 KasirPro</h2>
            <div style="margin-bottom: 20px; font-size: 0.9rem; color: var(--text-muted);">
                Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong><br>
                <span class="badge badge-<?= $_SESSION['role'] ?>"><?= ucfirst($_SESSION['role']) ?></span>
            </div>
            <nav class="nav-links">
                <a href="?controller=dashboard&action=index" class="<?= isset($_GET['controller']) && $_GET['controller'] == 'dashboard' ? 'active' : '' ?>">🏠 Dashboard</a>
                
                <a href="?controller=produk&action=index" class="<?= isset($_GET['controller']) && $_GET['controller'] == 'produk' ? 'active' : '' ?>">📦 Data Barang</a>
                
                <a href="?controller=penjualan&action=index" class="<?= isset($_GET['controller']) && $_GET['controller'] == 'penjualan' ? 'active' : '' ?>">🛒 Transaksi Kasir</a>
                
                <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="?controller=user&action=index" class="<?= isset($_GET['controller']) && $_GET['controller'] == 'user' ? 'active' : '' ?>">👥 Data Pengguna</a>
                <?php endif; ?>
            </nav>
            <div style="margin-top: auto;">
                <a href="?controller=auth&action=logout" class="btn btn-danger" style="text-align: center; display: block;">🚪 Logout</a>
            </div>
        </aside>
        
        <main class="main-content">
