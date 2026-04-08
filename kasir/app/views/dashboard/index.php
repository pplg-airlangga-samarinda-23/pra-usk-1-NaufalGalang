<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Dashboard</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Selamat datang di Sistem Aplikasi KasirPro</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3 style="color: var(--text-muted); font-size: 1rem; font-weight: 500;">Role Anda</h3>
        <div class="value" style="font-size: 1.5rem; margin-top: 0.5rem;">
            <?= ucfirst($_SESSION['role']) ?>
        </div>
    </div>
    
    <div class="stat-card">
        <h3 style="color: var(--text-muted); font-size: 1rem; font-weight: 500;">Status</h3>
        <div class="value" style="color: var(--success-color); font-size: 1.5rem; margin-top: 0.5rem;">
            Online
        </div>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom: 1rem;">Akses Cepat</h2>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="?controller=penjualan&action=create" class="btn btn-primary" style="padding: 1rem; font-size: 1.1rem;">
            🛒 Kasir Baru
        </a>
        <a href="?controller=produk&action=index" class="btn" style="background: var(--bg-color); color: var(--text-main); padding: 1rem; font-size: 1.1rem; border: 1px solid var(--border-color);">
            📦 Kelola Barang
        </a>
        <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="?controller=user&action=index" class="btn" style="background: var(--bg-color); color: var(--text-main); padding: 1rem; font-size: 1.1rem; border: 1px solid var(--border-color);">
            👥 Pengguna Baru
        </a>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
