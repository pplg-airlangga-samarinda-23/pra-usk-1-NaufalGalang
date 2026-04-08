<?php require_once '../app/views/layouts/header.php'; ?>

<div class="header-actions">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">Tambah Pengguna Baru</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Tambahkan administrator atau petugas kasir baru</p>
    </div>
    <a href="?controller=user&action=index" class="btn" style="background: var(--surface-color); border: 1px solid var(--border-color);">⬅️ Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="?controller=user&action=save" method="POST">
        
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="role">Hak Akses (Role)</label>
            <select id="role" name="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Administrator</option>
                <option value="petugas">Petugas Kasir</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 1rem; width: 100%;">
            💾 Simpan Pengguna
        </button>
    </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
