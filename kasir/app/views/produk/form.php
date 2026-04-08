<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);"><?= $produkData ? 'Edit Barang' : 'Tambah Barang Baru' ?></h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Isi formulir di bawah dengan teliti</p>
    </div>
    <a href="?controller=produk&action=index" class="btn" style="background: var(--surface-color); border: 1px solid var(--border-color);">⬅️ Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="?controller=produk&action=save" method="POST">
        <?php if($produkData): ?>
            <input type="hidden" name="id" value="<?= $produkData->id ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="<?= $produkData ? htmlspecialchars($produkData->nama_produk) : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" class="form-control" value="<?= $produkData ? htmlspecialchars($produkData->harga) : '' ?>" required min="0">
        </div>

        <div class="form-group">
            <label for="stok">Stok Awal</label>
            <input type="number" id="stok" name="stok" class="form-control" value="<?= $produkData ? htmlspecialchars($produkData->stok) : '0' ?>" required min="0">
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 1rem; width: 100%;">
            💾 Simpan Data
        </button>
    </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
