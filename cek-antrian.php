<?php
require_once 'classes/SistemAntrean.php';

$db = new Database();
$conn = $db->getConn();

$result = null;
$noAntrian = $_GET['no'] ?? '';

date_default_timezone_set('Asia/Jakarta');

if (!empty($noAntrian)) {
    $today = date('Y-m-d');
    
    // 1. CARI DATA ANTREAN
    $stmt = $conn->prepare("
        SELECT a.*, p.nama 
        FROM antrian a 
        JOIN pasien p ON a.pasien_id = p.id 
        WHERE a.no_antrian = ? 
        AND a.tanggal_kunjungan >= ? 
        ORDER BY a.tanggal_kunjungan ASC 
        LIMIT 1
    ");
    
    $stmt->bind_param("ss", $noAntrian, $today);
    $stmt->execute();
    $antrian = $stmt->get_result()->fetch_assoc();
    
    if ($antrian) {
        // 2. HITUNG POSISI ANTREAN
        $tglKunjungan = $antrian['tanggal_kunjungan'];
        $poli = $antrian['poli'];
        $currentId = $antrian['id'];
        
        $stmtPosisi = $conn->prepare("
            SELECT COUNT(*) as total 
            FROM antrian 
            WHERE poli = ? 
            AND tanggal_kunjungan = ? 
            AND status = 'menunggu' 
            AND id < ?
        ");
        
        $stmtPosisi->bind_param("ssi", $poli, $tglKunjungan, $currentId);
        $stmtPosisi->execute();
        $posisi = $stmtPosisi->get_result()->fetch_assoc()['total'];
        
        // 3. HITUNG SISA WAKTU (Untuk JS Countdown)
        $sisaDetik = 0;
        $estimasiString = $antrian['estimasi_waktu'];
        $isTimer = false;

        // Cek apakah formatnya HH:MM:SS (Timer)
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $estimasiString)) {
            $isTimer = true;
            $parts = explode(':', $estimasiString);
            $durasiAwalDetik = ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
            $waktuDaftar = strtotime($antrian['created_at']);
            $targetSelesai = $waktuDaftar + $durasiAwalDetik;
            $sisaDetik = $targetSelesai - time();
            if ($sisaDetik < 0) $sisaDetik = 0;
        }

        $result = [
            'found' => true,
            'data' => $antrian,
            'posisi' => $posisi,
            'sisa_detik' => $sisaDetik,
            'is_timer' => $isTimer
        ];
    } else {
        $result = ['found' => false];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Antrian - Sistem Antrian RS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta http-equiv="refresh" content="30">
    <style>
        .label-date {
            display: block;
            text-align: center;
            font-size: 0.9em;
            color: #555;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #ddd;
        }
        .info-waiting {
            background-color: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 0.9em;
            color: #0d47a1;
        }
        .timer-active {
            font-weight: bold;
            color: #d9534f;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Cek Status Antrian</h1>
        </div>
        
        <nav class="nav">
            <a href="index.php">Beranda</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="cek-antrian.php" class="active">Cek Antrian</a>
            <a href="display.php">Display Antrian</a>
        </nav>
        
        <div class="card">
            <h2>Cari Nomor Antrian</h2>
            <form method="GET" action="">
                <div class="form-group">
                    <label for="no">Nomor Antrian</label>
                    <input type="text" id="no" name="no" value="<?= htmlspecialchars($noAntrian) ?>" placeholder="Contoh: U001" required>
                </div>
                <button type="submit" class="btn btn-primary">Cek Status</button>
            </form>
        </div>
        
        <?php if ($result): ?>
            <?php if ($result['found']): ?>
            <div class="card">
                <h2>Status Antrian Anda</h2>
                <div class="ticket">
                    <div class="poli">Poli <?= htmlspecialchars($result['data']['poli']) ?></div>
                    
                    <div class="label-date">
                        Tanggal: <strong><?= date('d F Y', strtotime($result['data']['tanggal_kunjungan'])) ?></strong>
                    </div>

                    <div class="no-antrian"><?= htmlspecialchars($result['data']['no_antrian']) ?></div>
                    <p>Nama: <?= htmlspecialchars($result['data']['nama']) ?></p>
                    
                    <?php if ($result['data']['status'] === 'menunggu'): ?>
                        <div class="estimasi">
                            <?php if ($result['posisi'] > 0): ?>
                                <div style="font-size: 1.1em; margin-bottom: 5px;">
                                    Ada <strong><?= $result['posisi'] ?></strong> orang di depan Anda.
                                </div>
                            <?php else: ?>
                                <div style="font-size: 1.1em; margin-bottom: 5px; color: #d9534f; font-weight:bold;">
                                    Giliran Anda Berikutnya!
                                </div>
                            <?php endif; ?>

                            <div class="info-waiting">
                                Estimasi Waktu: <br>
                                
                                <?php if ($result['is_timer']): ?>
                                    <span class="countdown timer-active" data-seconds="<?= $result['sisa_detik'] ?>">
                                        Menghitung...
                                    </span>
                                <?php else: ?>
                                    <strong><?= htmlspecialchars($result['data']['estimasi_waktu']) ?></strong>
                                <?php endif; ?>

                            </div>
                        </div>

                    <?php elseif ($result['data']['status'] === 'dipanggil'): ?>
                        <div class="estimasi" style="background: #28a745; color: white; padding: 15px; border-radius: 10px; margin-top: 15px;">
                            <strong style="font-size: 1.2em;">ANDA SEDANG DIPANGGIL!</strong><br>
                            Silakan segera masuk ke ruang Poli <?= htmlspecialchars($result['data']['poli']) ?>
                        </div>

                    <?php elseif ($result['data']['status'] === 'selesai'): ?>
                        <div class="estimasi" style="color: #666;">
                            Antrian Anda sudah selesai dilayani.
                        </div>

                    <?php else: ?>
                        <div class="estimasi" style="color: red;">
                            Status: Dibatalkan
                        </div>
                    <?php endif; ?>
                </div>
                
                <p style="text-align: center; margin-top: 15px; color: #666; font-size: 0.8em;">
                    Halaman akan refresh otomatis setiap 30 detik
                </p>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="alert alert-error">
                    Nomor antrian <strong><?= htmlspecialchars($noAntrian) ?></strong> tidak ditemukan untuk jadwal hari ini atau mendatang.
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var timers = document.querySelectorAll('.countdown');
            
            timers.forEach(function(timer) {
                var totalSeconds = parseInt(timer.getAttribute('data-seconds'));

                function updateDisplay() {
                    var h = Math.floor(totalSeconds / 3600);
                    var m = Math.floor((totalSeconds % 3600) / 60);
                    var s = totalSeconds % 60;

                    h = h < 10 ? "0" + h : h;
                    m = m < 10 ? "0" + m : m;
                    s = s < 10 ? "0" + s : s;

                    timer.innerHTML = h + ":" + m + ":" + s;
                }

                updateDisplay();

                var interval = setInterval(function() {
                    if (totalSeconds <= 0) {
                        clearInterval(interval);
                        timer.innerHTML = "Segera";
                        return;
                    }

                    totalSeconds--;
                    updateDisplay();
                }, 1000);
            });
        });
    </script>
</body>
</html>