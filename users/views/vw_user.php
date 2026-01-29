<?php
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
<title>Kelola Users - Sistem Layanan Sekolah</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
    gap: 15px;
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

.badge-admin {
    background: #fff3cd;
    color: #856404;
}

.badge-petugas {
    background: #d1ecf1;
    color: #0c5460;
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
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
</style>
</head>

<body>

<div class="header">
    <h2>
        <i class="fa-solid fa-users-gear"></i> 
        Kelola Users
    </h2>
    <div class="user-info">
        <div class="user-badge">
            <i class="fa-solid fa-user"></i> 
            <?= htmlspecialchars($_SESSION['username']) ?> 
            (Admin)
        </div>
        <a href="index.php?page=layanan" class="btn info">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Layanan
        </a>
        <a href="<?= BASE_URL ?>/users/auth/logout.php" class="btn danger">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>

<div class="container">
<div class="card">

<div class="toolbar">
    <h3 style="color: #667eea;">
        <i class="fa-solid fa-users"></i> Daftar Users
    </h3>
    <div class="btn-group">
        <a href="index.php?page=users&mode=tambah" class="btn primary">
            <i class="fa-solid fa-user-plus"></i> Tambah User
        </a>
    </div>
</div>

<table>
<thead>
<tr>
    <th style="width: 50px;">No</th>
    <th>Username</th>
    <th>Nama Lengkap</th>
    <th>Email</th>
    <th style="width: 120px;">Role</th>
    <th style="width: 200px;">Aksi</th>
</tr>
</thead>
<tbody>

<?php $no = 1; while($r = $users->fetch_assoc()): ?>
<tr>
    <td style="text-align: center;"><?= $no++ ?></td>
    <td>
        <i class="fa-solid fa-user"></i> 
        <strong><?= htmlspecialchars($r['username']) ?></strong>
    </td>
    <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
    <td>
        <i class="fa-solid fa-envelope"></i> 
        <?= htmlspecialchars($r['email']) ?>
    </td>
    <td style="text-align: center;">
        <span class="badge <?= $r['role'] === 'admin' ? 'badge-admin' : 'badge-petugas' ?>">
            <?= strtoupper($r['role']) ?>
        </span>
    </td>
    <td style="text-align: center;">

        <a href="index.php?page=users&mode=detail&id=<?= $r['id'] ?>"
           class="btn secondary" title="Detail" style="padding: 7px 12px;">
           <i class="fa-solid fa-eye"></i>
        </a>

        <a href="index.php?page=users&mode=edit&id=<?= $r['id'] ?>"
           class="btn warning" title="Edit" style="padding: 7px 12px;">
           <i class="fa-solid fa-pen-to-square"></i>
        </a>

        <a href="index.php?page=users&action=destroy&id=<?= $r['id'] ?>"
           class="btn danger"
           title="Hapus"
           style="padding: 7px 12px;"
           onclick="return confirm('Yakin hapus user ini?')">
           <i class="fa-solid fa-trash"></i>
        </a>

    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>

<?php if ($mode): ?>
<div class="overlay">
<div class="modal">

<?php if ($mode === 'tambah'): ?>
<h3><i class="fa-solid fa-user-plus"></i> Tambah User Baru</h3>
<form method="post" action="index.php?page=users&action=store">
    
    <div class="form-group">
        <label><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" name="username" placeholder="Username" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-lock"></i> Password</label>
        <input type="password" name="password" placeholder="Password" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-id-card"></i> Nama Lengkap</label>
        <input type="text" name="nama_lengkap" placeholder="Nama lengkap" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-envelope"></i> Email</label>
        <input type="email" name="email" placeholder="email@example.com" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-user-tag"></i> Role</label>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
        </select>
    </div>
    
    <div class="modal-footer">
        <button type="submit" class="btn success">
            <i class="fa-solid fa-save"></i> Simpan
        </button>
        <a href="index.php?page=users" class="btn secondary">
            <i class="fa-solid fa-times"></i> Batal
        </a>
    </div>
</form>

<?php elseif ($mode === 'detail'): ?>
<h3><i class="fa-solid fa-info-circle"></i> Detail User</h3>

<div class="detail-info">
    <div class="detail-item">
        <label>ID User</label>
        <p>#<?= $data['id'] ?></p>
    </div>
    
    <div class="detail-item">
        <label>Username</label>
        <p><?= htmlspecialchars($data['username']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Nama Lengkap</label>
        <p><?= htmlspecialchars($data['nama_lengkap']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Email</label>
        <p><?= htmlspecialchars($data['email']) ?></p>
    </div>
    
    <div class="detail-item">
        <label>Role</label>
        <p>
            <span class="badge <?= $data['role'] === 'admin' ? 'badge-admin' : 'badge-petugas' ?>">
                <?= strtoupper($data['role']) ?>
            </span>
        </p>
    </div>
</div>

<div class="modal-footer">
    <a href="index.php?page=users&mode=edit&id=<?= $data['id'] ?>"
       class="btn warning">
       <i class="fa-solid fa-pen"></i> Edit
    </a>
    <a href="index.php?page=users" class="btn secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<?php elseif ($mode === 'edit'): ?>
<h3><i class="fa-solid fa-pen-to-square"></i> Edit User</h3>
<form method="post" action="index.php?page=users&action=update">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    
    <div class="form-group">
        <label><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-lock"></i> Password (Kosongkan jika tidak diubah)</label>
        <input type="password" name="password" placeholder="Password baru">
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-id-card"></i> Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-envelope"></i> Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
    </div>
    
    <div class="form-group">
        <label><i class="fa-solid fa-user-tag"></i> Role</label>
        <select name="role" required>
            <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="petugas" <?= $data['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
        </select>
    </div>
    
    <div class="modal-footer">
        <button type="submit" class="btn success">
            <i class="fa-solid fa-check"></i> Update
        </button>
        <a href="index.php?page=users" class="btn secondary">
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
