<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Data Pengguna</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Manajemen hak akses Administrator dan Petugas</p>
    </div>
    <a href="?controller=user&action=generateForm" class="btn btn-primary">➕ Tambah Pengguna</a>
</div>

<div class="card" style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Role Akses</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($users) > 0): ?>
                <?php $no = 1; foreach($users as $user): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($user['nama']) ?></td>
                    <td>@<?= htmlspecialchars($user['username']) ?></td>
                    <td>
                        <span class="badge badge-<?= $user['role'] ?>"><?= ucfirst($user['role']) ?></span>
                    </td>
                    <td style="text-align: right;">
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                        <a href="?controller=user&action=delete&id=<?= $user['id'] ?>" onclick="return confirm('Yakin ingin menghapus pengguna ini?')" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">🗑️ Hapus</a>
                        <?php else: ?>
                        <span style="color: var(--text-muted); font-size: 0.85rem;">(Akun Anda)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
