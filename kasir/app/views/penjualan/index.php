<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Data Transaksi</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Histori penjualan kasir</p>
    </div>
    <a href="?controller=penjualan&action=create" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.75rem 1.5rem;">🛒 Kasir (Transaksi Baru)</a>
</div>

<div class="card" style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total Harga</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($sales) > 0): ?>
                <?php foreach($sales as $sale): ?>
                <tr>
                    <td style="font-family: monospace; font-weight: bold;">#TRX-<?= str_pad($sale['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td><?= date('d M Y', strtotime($sale['tanggal_penjualan'])) ?></td>
                    <td><?= htmlspecialchars($sale['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($sale['nama_kasir']) ?></td>
                    <td style="font-weight: 600; color: var(--success-color);">Rp <?= number_format($sale['total_harga'], 0, ',', '.') ?></td>
                    <td style="text-align: right;">
                        <a href="?controller=penjualan&action=detail&id=<?= $sale['id'] ?>" class="btn" style="background: #e0f2fe; color: #0284c7; padding: 0.25rem 0.5rem; font-size: 0.875rem;">📄 Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
