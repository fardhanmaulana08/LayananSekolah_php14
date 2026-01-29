<?php
// ==================
// DATA DARI CONTROLLER
// ==================
$mode = $_GET['mode'] ?? null;
$id   = $_GET['id']   ?? null;
$data = null;

if (($mode === 'detail' || $mode === 'edit') && $id) {
    $data = $this->model->find($id);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Informasi Profil dan Layanan Sekolah</title>

<!-- FONT AWESOME -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.header {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #fff;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.header h2 {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 24px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 20px;
}

.user-badge {
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
}

.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.card {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.btn-group {
    display: flex;
    gap: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #e0e0e0;
    padding: 14px;
    text-align: left;
}

th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 13px;
}

tr:nth-child(even) {
    background: #f8f9fa;
}

tr:hover {
    background: #e3f2fd;
    transition: 0.3s;
}

.btn {
    padding: 10px 18px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
.warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.danger { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
.secondary { background: linear-gradient(135deg, #5f72bd 0%, #9b23ea 100%); }
.info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }

.badge {
    padding: 5px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.badge-aktif {
    background: #d4edda;
    color: #155724;
}

.badge-nonaktif {
    background: #f8d7da;
    color: #721c24;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999;
    backdrop-filter: blur(5px);
}

.modal {
    background: #fff;
    width: 600px;
    max-width: 90%;
    padding: 30px;
    border-radius: 12px;
    animation: zoom 0.3s ease;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-height: 90vh;
    overflow-y: auto;
}

@keyframes zoom {
    from {
        transform: scale(0.8);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.modal h3 {
    color: #667eea;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e0e0e0;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.modal-footer {
    text-align: right;
    margin-top: 25px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.detail-info {
    display: grid;
    gap: 15px;
}

.detail-item {
    padding: 12px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #667eea;
}

.detail-item label {
    font-weight: 600;
    color: #667eea;
    display: block;
    margin-bottom: 5px;
    font-size: 13px;
}

.detail-item p {
    color: #333;
    font-size: 14px;
    margin: 0;
}

@media (max-width: 768px) {
    .header {
        flex-direction: column;
        gap: 15px;
    }
    
    .toolbar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    table {
        font-size: 12px;
    }
    
    th, td {
        padding: 8px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>
        <i class="fa-solid fa-school"></i> 
        Sistem Informasi Profil dan Layanan Sekolah
    </h2>
    <div class="user-info">
        <div class="user-badge">
            <i class="fa-solid fa-user"></i> 
            <?= htmlspecialchars($_SESSION['username']) ?> 
            (<?= ucfirst($_SESSION['role']) ?>)
        </div>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="index.php?page=users" class="btn info">
            <i class="fa-solid fa-users-gear"></i> Kelola Users
        </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/users/auth/logout.php" class="btn danger">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>

<div class="container">
<div class="card">

<div class="toolbar">
    <h3 style="color: #667eea;">
        <i class="fa-solid fa-list"></i> Data Layanan Sekolah
    </h3>
    <div class="btn-group">
        <a href="index.php?page=layanan&mode=tambah" class="btn primary">
            <i class="fa-solid fa-plus"></i> Tambah Layanan
        </a>
    </div>
</div>

<table>
<thead>
<tr>
    <th style="width: 50px;">No</th>
    <th>Nama Layanan</th>
    <th>Kategori</th>
    <th>Penanggung Jawab</th>
    <th>Kontak</th>
    <th style="width: 100px;">Status</th>
    <th style="width: 200px;">Aksi</th>
</tr>
</thead>
<tbody>

<?php $no = 1; while($r = $layanan->fetch_assoc()): ?>
<tr>
    <td style="text-align: center;"><?= $no++ ?></td>
    <td><strong><?= htmlspecialchars($r['nama_layanan']) ?></strong></td>
    <td>
        <i class="fa-solid fa-tag"></i> 
        <?= htmlspecialchars($r['kategori']) ?>
    </td>
    <td>
        <i class="fa-solid fa-user-tie"></i> 
        <?= htmlspecialchars($r['penanggung_jawab']) ?>
    </td>
    <td>
        <i class="fa-solid fa-phone"></i> 
        <?= htmlspecialchars($r['kontak']) ?>
    </td>
    <td style="text-align: center;">
        <span class="badge <?= $r['status'] === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>">
            <?= htmlspecialchars($r['status']) ?>
        </span>
    </td>
    <td style="text-align: center;">

        <!-- DETAIL -->
        <a href="index.php?page=layanan&mode=detail&id=<?= $r['id'] ?>"
           class="btn secondary" title="Detail" style="padding: 7px 12px;">
           <i class="fa-solid fa-eye"></i>
        </a>

        <!-- EDIT -->
        <a href="index.php?page=layanan&mode=edit&id=<?= $r['id'] ?>"
           class="btn warning" title="Edit" style="padding: 7px 12px;">
           <i class="fa-solid fa-pen-to-square"></i>
        </a>

        <!-- HAPUS (ADMIN ONLY) -->
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="index.php?page=layanan&action=destroy&id=<?= $r['id'] ?>"
           class="btn danger"
           title="Hapus"
           style="padding: 7px 12px;"
           onclick="return confirm('Yakin hapus layanan ini?')">
           <i class="fa-solid fa-trash"></i>
        </a>
        <?php endif; ?>

    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>

<!-- ================= MODAL ================= -->
<?php if ($mode): ?>
<div class="overlay">
<div class="modal">

<?php if ($mode === 'tambah'): ?>
<h3><i class="fa-solid fa-plus-circle"></i> Tambah Layanan Baru</h3>
<form method="post" action="index.php?page=layanan&action=store">
    
    <div class="form-group">
        <label><i class="fa-solid fa-graduation-cap"></i> Nama Layanan</label>
        <input type="text" name="nama_layanan" placeholder="Contoh: Perpustakaan Digital" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-tag"></i> Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Akademik">Akademik</option>
            <option value="Administrasi">Administrasi</option>
            <option value="Fasilitas">Fasilitas</option>
            <option value="Kesehatan">Kesehatan</option>
            <option value="Konseling">Konseling</option>
            <option value="Ekstrakurikuler">Ekstrakurikuler</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Lainnya">Lainnya</option>
        </select>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-align-left"></i> Deskripsi</label>
        <textarea name="deskripsi" placeholder="Deskripsi layanan..." required></textarea>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-user-tie"></i> Penanggung Jawab</label>
        <input type="text" name="penanggung_jawab" placeholder="Nama penanggung jawab" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-phone"></i> Kontak</label>
        <input type="text" name="kontak" placeholder="Nomor telepon / email" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-toggle-on"></i> Status</label>
        <select name="status" required>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>
    </div>
    
    <div class="modal-footer">
        <button type="submit" class="btn success">
            <i class="fa-solid fa-save"></i> Simpan
        </button>
        <a href="index.php?page=layanan" class="btn secondary">
            <i class="fa-solid fa-times"></i> Batal
        </a>
    </div>
</form>

<?php elseif ($mode === 'detail'): ?>
<h3><i class="fa-solid fa-info-circle"></i> Detail Layanan</h3>

<div class="detail-info">
    <div class="detail-item">
        <label>ID Layanan</label>
        <p>#<?= $data['id'] ?></p>
    </div>
    
    <div class="detail-item">
        <label>Nama Layanan</label>
        <p><?= htmlspecialchars($data['nama_layanan']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Kategori</label>
        <p><?= htmlspecialchars($data['kategori']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Deskripsi</label>
        <p><?= nl2br(htmlspecialchars($data['deskripsi'])) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Penanggung Jawab</label>
        <p><?= htmlspecialchars($data['penanggung_jawab']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Kontak</label>
        <p><?= htmlspecialchars($data['kontak']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Status</label>
        <p>
            <span class="badge <?= $data['status'] === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>">
                <?= htmlspecialchars($data['status']) ?>
            </span>
        </p>
    </div>
</div>

<div class="modal-footer">
    <a href="index.php?page=layanan&mode=edit&id=<?= $data['id'] ?>"
       class="btn warning">
       <i class="fa-solid fa-pen"></i> Edit
    </a>
    <a href="index.php?page=layanan" class="btn secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<?php elseif ($mode === 'edit'): ?>
<h3><i class="fa-solid fa-pen-to-square"></i> Edit Layanan</h3>
<form method="post" action="index.php?page=layanan&action=update">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    
    <div class="form-group">
        <label><i class="fa-solid fa-graduation-cap"></i> Nama Layanan</label>
        <input type="text" name="nama_layanan" value="<?= htmlspecialchars($data['nama_layanan']) ?>" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-tag"></i> Kategori</label>
        <select name="kategori" required>
            <option value="Akademik" <?= $data['kategori'] === 'Akademik' ? 'selected' : '' ?>>Akademik</option>
            <option value="Administrasi" <?= $data['kategori'] === 'Administrasi' ? 'selected' : '' ?>>Administrasi</option>
            <option value="Fasilitas" <?= $data['kategori'] === 'Fasilitas' ? 'selected' : '' ?>>Fasilitas</option>
            <option value="Kesehatan" <?= $data['kategori'] === 'Kesehatan' ? 'selected' : '' ?>>Kesehatan</option>
            <option value="Konseling" <?= $data['kategori'] === 'Konseling' ? 'selected' : '' ?>>Konseling</option>
            <option value="Ekstrakurikuler" <?= $data['kategori'] === 'Ekstrakurikuler' ? 'selected' : '' ?>>Ekstrakurikuler</option>
            <option value="Teknologi" <?= $data['kategori'] === 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
            <option value="Lainnya" <?= $data['kategori'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
        </select>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-align-left"></i> Deskripsi</label>
        <textarea name="deskripsi" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-user-tie"></i> Penanggung Jawab</label>
        <input type="text" name="penanggung_jawab" value="<?= htmlspecialchars($data['penanggung_jawab']) ?>" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-phone"></i> Kontak</label>
        <input type="text" name="kontak" value="<?= htmlspecialchars($data['kontak']) ?>" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-toggle-on"></i> Status</label>
        <select name="status" required>
            <option value="Aktif" <?= $data['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="Nonaktif" <?= $data['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
    </div>
    
    <div class="modal-footer">
        <button type="submit" class="btn success">
            <i class="fa-solid fa-check"></i> Update
        </button>
        <a href="index.php?page=layanan" class="btn secondary">
            <i class="fa-solid fa-times"></i> Batal
        </a>
    </div>
</form>
<?php endif; ?>

</div>
</div>
<?php endif; ?>

</body>
</html>
