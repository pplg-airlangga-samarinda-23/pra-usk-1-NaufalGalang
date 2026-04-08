<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Transaksi Baru</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Masukkan barang yang dibeli oleh pelanggan</p>
    </div>
    <a href="?controller=penjualan&action=index" class="btn" style="background: var(--surface-color); border: 1px solid var(--border-color);">⬅️ Kembali</a>
</div>

<div class="card">
    <form action="?controller=penjualan&action=save" method="POST">
        <div style="margin-bottom: 1.5rem;">
            <h3>Daftar Barang</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Isi jumlah barang yang ingin dibeli, biarkan 0 jika tidak dibeli.</p>
        </div>

        <table style="margin-bottom: 2rem;">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Sisa Stok</th>
                    <th style="width: 150px;">Jumlah Beli</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($produks as $produk): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($produk['nama_produk']) ?>
                        <input type="hidden" name="produk_id[]" value="<?= $produk['id'] ?>">
                    </td>
                    <td>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
                    <td><?= $produk['stok'] ?></td>
                    <td>
                        <input type="number" name="jumlah[]" class="form-control" value="0" min="0" max="<?= $produk['stok'] ?>" <?= $produk['stok'] == 0 ? 'disabled' : '' ?>>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.2rem; padding: 1rem;">
            💳 Proses Transaksi
        </button>
    </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
