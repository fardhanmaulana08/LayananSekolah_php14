<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['login'])) {
    header("Location: ../../index.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // USER DATABASE (bisa diganti dengan database)
    $users = [
        'admin' => [
            'password' => 'admin123',
            'role' => 'admin',
            'nama' => 'Administrator'
        ],
        'petugas1' => [
            'password' => 'petugas123',
            'role' => 'petugas',
            'nama' => 'Petugas Satu'
        ],
        'petugas2' => [
            'password' => 'petugas123',
            'role' => 'petugas',
            'nama' => 'Petugas Dua'
        ],
        'staff' => [
            'password' => 'staff123',
            'role' => 'petugas',
            'nama' => 'Staff Sekolah'
        ]
    ];

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        $_SESSION['nama'] = $users[$username]['nama'];

        header("Location: ../../index.php");
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Informasi Layanan Sekolah</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.login-container {
    background: #fff;
    width: 100%;
    max-width: 450px;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: slideUp 0.5s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logo-section {
    text-align: center;
    margin-bottom: 35px;
}

.logo-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 36px;
    color: #fff;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.logo-section h2 {
    color: #2d3748;
    font-size: 26px;
    margin-bottom: 8px;
}

.logo-section p {
    color: #718096;
    font-size: 14px;
}

.form-group {
    margin-bottom: 22px;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #4a5568;
    font-weight: 600;
    font-size: 14px;
}

.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #a0aec0;
    font-size: 18px;
}

.form-group input {
    width: 100%;
    padding: 14px 14px 14px 45px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 15px;
    outline: none;
    transition: all 0.3s;
}

.form-group input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.password-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #667eea;
    font-size: 18px;
    user-select: none;
}

.password-toggle:hover {
    color: #764ba2;
}

.btn-login {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 10px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.btn-login:active {
    transform: translateY(0);
}

.error-message {
    background: #fed7d7;
    color: #c53030;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    animation: shake 0.5s;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

.demo-accounts {
    margin-top: 30px;
    padding: 20px;
    background: #f7fafc;
    border-radius: 10px;
    border-left: 4px solid #667eea;
}

.demo-accounts h4 {
    color: #2d3748;
    margin-bottom: 12px;
    font-size: 14px;
}

.demo-accounts ul {
    list-style: none;
    font-size: 13px;
    color: #4a5568;
}

.demo-accounts li {
    padding: 6px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.demo-accounts .role-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}

.role-admin {
    background: #fef5e7;
    color: #d68910;
}

.role-petugas {
    background: #e8f5e9;
    color: #388e3c;
}

.footer-text {
    text-align: center;
    margin-top: 25px;
    color: #718096;
    font-size: 13px;
}

@media (max-width: 480px) {
    .login-container {
        padding: 30px 25px;
    }
    
    .logo-section h2 {
        font-size: 22px;
    }
    
    .demo-accounts {
        font-size: 12px;
    }
}
</style>
</head>

<body>

<div class="login-container">
    <div class="logo-section">
        <div class="logo-icon">🏫</div>
        <h2>Sistem Informasi Sekolah</h2>
        <p>Profil dan Layanan Sekolah</p>
    </div>

    <?php if ($error): ?>
        <div class="error-message">
            <span>⚠️</span>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <div class="input-wrapper">
                <span class="input-icon">👤</span>
                <input type="text" name="username" placeholder="Masukkan username" required autofocus>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrapper">
                <span class="input-icon">🔒</span>
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                <span class="password-toggle" onclick="togglePassword()">👁️</span>
            </div>
        </div>

        <button type="submit" name="login" class="btn-login">
             Login Sekarang
        </button>
    </form>

    <div class="footer-text">
        © <?= date('Y') ?> Sistem Layanan Sekolah
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggle = document.querySelector('.password-toggle');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggle.textContent = '🙈';
    } else {
        passwordField.type = 'password';
        toggle.textContent = '👁️';
    }
}

// Auto hide error message after 5 seconds
const errorMsg = document.querySelector('.error-message');
if (errorMsg) {
    setTimeout(() => {
        errorMsg.style.opacity = '0';
        errorMsg.style.transform = 'translateY(-20px)';
        errorMsg.style.transition = 'all 0.5s';
        setTimeout(() => errorMsg.remove(), 500);
    }, 5000);
}
</script>

</body>
</html>
