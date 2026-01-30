<?php
session_start();
require_once '../classes/Petugas.php';

$error = '';

if (isset($_SESSION['petugas_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petugas = new Petugas();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $result = $petugas->login($username, $password);
    
    if ($result) {
        $_SESSION['petugas_id'] = $result['id'];
        $_SESSION['petugas_nama'] = $result['nama'];
        $_SESSION['petugas_poli'] = $result['poli'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Sistem Antrian RS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Login Petugas</h1>
        </div>
        
        <nav class="nav">
            <a href="../index.php">Beranda</a>
            <a href="login.php" class="active">Login Petugas</a>
        </nav>
        
        <div class="card" style="max-width: 400px; margin: 0 auto;">
            <h2>Masuk</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required placeholder="Masukkan username">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            
            <p style="margin-top: 20px; color: #666; font-size: 14px;">
                Demo: username <strong>petugas1</strong> atau <strong>petugas2</strong>, password: <strong>password</strong>
            </p>
        </div>
    </div>
</body>
</html>
