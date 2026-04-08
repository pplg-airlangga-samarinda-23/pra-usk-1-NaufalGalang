<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Data Barang</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Kelola seluruh inventori barang Anda di sini</p>
    </div>
    <a href="?controller=produk&action=generateForm" class="btn btn-primary">➕ Tambah Barang</a>
</div>

<div class="card" style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($produks) > 0): ?>
                <?php $no = 1; foreach($produks as $produk): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($produk['nama_produk']) ?></td>
                    <td>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
                    <td>
                        <?php if($produk['stok'] > 5): ?>
                            <span style="color: var(--success-color); font-weight: 600;"><?= $produk['stok'] ?></span>
                        <?php else: ?>
                            <span style="color: var(--danger-color); font-weight: 600;"><?= $produk['stok'] ?> (Menipis)</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;">
                        <a href="?controller=produk&action=generateForm&id=<?= $produk['id'] ?>" class="btn" style="background: #fef3c7; color: #d97706; padding: 0.25rem 0.5rem; font-size: 0.875rem;">✏️ Edit</a>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="?controller=produk&action=delete&id=<?= $produk['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">🗑️ Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
