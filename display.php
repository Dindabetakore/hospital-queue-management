<?php
require_once 'classes/SistemAntrean.php';

// Set timezone agar jam/tanggal sinkron
date_default_timezone_set('Asia/Jakarta');
$tanggalHariIni = date('d F Y'); 

$sistemAntrean = new SistemAntrean();

$antrianDipanggil = $sistemAntrean->getAntrianDipanggil();
$antrianMenunggu = $sistemAntrean->getAntrianMenunggu();

// Daftar Poli
$poliList = ['Umum', 'Gigi', 'Anak', 'Mata', 'THT'];
$dipanggilByPoli = [];
$menungguByPoli = [];

// Filtering array di PHP untuk memisahkan per Poli
foreach ($poliList as $poli) {
    $dipanggilByPoli[$poli] = array_filter($antrianDipanggil, function($a) use ($poli) {
        return $a['poli'] === $poli;
    });
    
    $menungguByPoli[$poli] = array_filter($antrianMenunggu, function($a) use ($poli) {
        return $a['poli'] === $poli;
    });
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - Sistem Antrian RS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta http-equiv="refresh" content="5">
    
    <style>
        .header-date {
            font-size: 1.1rem;
            color: #71717a; 
            margin-top: 8px;
            font-weight: 500;
            background: #e4e4e7;
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
        }
        
        .display-grid {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Display Antrian Pasien</h1>
            <div class="header-date">
                📅 <?= $tanggalHariIni ?>
            </div>
        </div>
        
        <nav class="nav">
            <a href="index.php">Beranda</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="cek-antrian.php">Cek Antrian</a>
            <a href="display.php" class="active">Display Antrian</a>
        </nav>
        
        <div class="display-grid">
            <?php foreach ($poliList as $poli): ?>
            <div class="poli-card">
                <div class="poli-header">Poli <?= $poli ?></div>
                
                <div class="poli-current">
                    <?php 
                    $current = reset($dipanggilByPoli[$poli]);
                    if ($current): 
                    ?>
                        <div class="number"><?= htmlspecialchars($current['no_antrian']) ?></div>
                        <div class="name"><?= htmlspecialchars($current['nama']) ?></div>
                        <div class="calling">DIPANGGIL</div>
                    <?php else: ?>
                        <div class="number">-</div>
                        <div class="name">Belum ada panggilan</div>
                    <?php endif; ?>
                </div>
                
                <div class="poli-waiting">
                    <h4>Antrian Menunggu:</h4>
                    <?php 
                    $waiting = array_values($menungguByPoli[$poli]);
                    if (count($waiting) > 0): 
                    ?>
                        <div class="waiting-numbers">
                            <?php foreach (array_slice($waiting, 0, 8) as $w): ?>
                                <span><?= htmlspecialchars($w['no_antrian']) ?></span>
                            <?php endforeach; ?>
                            
                            <?php if (count($waiting) > 8): ?>
                                <span>+<?= count($waiting) - 8 ?></span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="no-queue">Tidak ada antrian</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 30px; color: #a1a1aa; font-size: 0.85em;">
            Layar diperbarui otomatis setiap 5 detik
        </div>
    </div>
</body>
</html>