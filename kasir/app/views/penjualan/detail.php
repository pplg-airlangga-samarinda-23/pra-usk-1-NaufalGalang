<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Detail Transaksi</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Struk pembelian</p>
    </div>
    <div>
        <button onclick="window.print()" class="btn" style="background: var(--surface-color); border: 1px solid var(--border-color); margin-right: 0.5rem;">🖨️ Cetak Struk</button>
        <a href="?controller=penjualan&action=index" class="btn btn-primary">⬅️ Kembali</a>
    </div>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto; border-top: 4px solid var(--primary-color);">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="color: var(--primary-color);">KasirPro</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Bukti Transaksi Pembelian</p>
    </div>

    <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; font-size: 0.9rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 1rem;">
        <div>
            <strong>No Transaksi:</strong> #TRX-<?= str_pad($_GET['id'], 5, '0', STR_PAD_LEFT) ?><br>
            <strong>Tanggal:</strong> <?= date('d M Y H:i') ?>
        </div>
    </div>

    <table style="margin-bottom: 1.5rem;">
        <thead>
            <tr>
                <th>Item</th>
                <th style="text-align: right;">Qty</th>
                <th style="text-align: right;">Harga</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalSemua = 0;
            foreach($details as $detail): 
                $totalSemua += $detail['subtotal'];
            ?>
            <tr>
                <td><?= htmlspecialchars($detail['nama_produk']) ?></td>
                <td style="text-align: right;"><?= $detail['jumlah_produk'] ?></td>
                <td style="text-align: right;"><?= number_format($detail['harga'], 0, ',', '.') ?></td>
                <td style="text-align: right; font-weight: 600;"><?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot style="border-top: 2px solid var(--border-color);">
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold; padding-top: 1rem;">Total Pembayaran:</td>
                <td style="text-align: right; font-size: 1.2rem; font-weight: bold; color: var(--primary-color); padding-top: 1rem;">Rp <?= number_format($totalSemua, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
    
    <div style="text-align: center; color: var(--text-muted); font-size: 0.85rem; margin-top: 2rem;">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 100%;
        box-shadow: none;
    }
    .sidebar, .btn {
        display: none !important;
    }
}
</style>

<?php require_once '../app/views/layouts/footer.php'; ?>
