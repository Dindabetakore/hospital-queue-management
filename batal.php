<?php
require_once 'classes/SistemAntrean.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noAntrian = trim($_POST['no_antrian'] ?? '');
    
    if (!empty($noAntrian)) {
        $sistem = new SistemAntrean();
        $hasil = $sistem->batalkanAntrian($noAntrian);
        
        if ($hasil['success']) {
            $message = '<div class="alert alert-success">' . $hasil['message'] . '</div>';
        } else {
            $message = '<div class="alert alert-error">' . $hasil['message'] . '</div>';
        }
    } else {
        $message = '<div class="alert alert-error">Mohon masukkan nomor antrean.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembatalan Antrean</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pembatalan Antrean</h1>
            <p>Formulir pembatalan nomor antrean pasien</p>
        </div>
        
        <nav class="nav">
            <a href="index.php">Beranda</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="cek-antrian.php">Cek Antrian</a>
        </nav>
        
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <?= $message ?>
            
            <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan antrean ini? Tindakan ini tidak dapat dibatalkan.');">
                <div class="form-group">
                    <label for="no_antrian">Masukkan Nomor Antrean Anda</label>
                    <input type="text" id="no_antrian" name="no_antrian" placeholder="Contoh: U005" required style="text-align:center; font-size: 1.2em; text-transform:uppercase;">
                </div>
                
                <button type="submit" class="btn btn-danger" style="width: 100%;">❌ Batalkan Antrean Saya</button>
            </form>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="index.php" style="text-decoration:none; color: #666;">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>