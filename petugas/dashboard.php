<?php
session_start();
require_once '../classes/Petugas.php';
require_once '../classes/SistemAntrean.php';

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['petugas_id'])) {
    header('Location: login.php');
    exit;
}

$petugasClass = new Petugas();
$sistemAntrean = new SistemAntrean();
$poli = $_SESSION['petugas_poli'];
$message = '';
$tanggalIndo = date('d F Y');

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // ACTION: VERIFIKASI KEHADIRAN (CHECK-IN)
    if ($action === 'verifikasi_hadir') {
        $noAntrianInput = trim($_POST['no_antrian_verif'] ?? '');
        if (!empty($noAntrianInput)) {
            $hasil = $sistemAntrean->verifikasiKedatangan($noAntrianInput);
            $message = $hasil['success'] 
                ? '<div class="alert alert-success">'. $hasil['message'] .'</div>' 
                : '<div class="alert alert-error">'. $hasil['message'] .'</div>';
        }
    }
    // ACTION: PANGGIL
    elseif ($action === 'panggil_berikutnya') {
        $result = $petugasClass->panggilAntrianBerikutnya($poli);
        $message = $result['success'] 
            ? '<div class="alert alert-success">Memanggil: ' . htmlspecialchars($result['data']['no_antrian']) . ' - ' . htmlspecialchars($result['data']['nama']) . '</div>'
            : '<div class="alert alert-error">' . $result['message'] . '</div>';
    } 
    // ACTION: SELESAI
    elseif ($action === 'selesai') {
        $antrianId = $_POST['antrian_id'] ?? 0;
        $result = $petugasClass->updateStatusAntrian($antrianId, 'selesai');
        $message = $result['success'] ? '<div class="alert alert-success">Antrian selesai</div>' : '<div class="alert alert-error">Error</div>';
    } 
    // ACTION: SKIP
    elseif ($action === 'skip') {
        $antrianId = $_POST['antrian_id'] ?? 0;
        $result = $petugasClass->skipAntrian($antrianId);
        $message = $result['success'] ? '<div class="alert alert-success">Antrian dilewati</div>' : '<div class="alert alert-error">Error</div>';
    }
}

$antrianDipanggil = $sistemAntrean->getAntrianDipanggil($poli);
$antrianMenunggu = $sistemAntrean->getAntrianMenunggu($poli);
$currentAntrian = !empty($antrianDipanggil) ? $antrianDipanggil[0] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta http-equiv="refresh" content="30">
    <style>
        .box-verifikasi {
            background: #fff; border: 2px solid #3b82f6; padding: 20px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; gap: 20px;
        }
        .box-verifikasi h3 { margin-bottom: 5px; color: #1e3a8a; }
        .input-verif { padding: 10px; border: 2px solid #e4e4e7; border-radius: 6px; font-size: 1.1em; width: 150px; text-align: center; text-transform: uppercase; font-weight: bold; }
        .timer-active { font-weight: bold; color: #d9534f; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard Petugas</h1>
            <p>Poli <?= htmlspecialchars($poli) ?> | <strong><?= $tanggalIndo ?></strong></p>
        </div>
        
        <nav class="nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="../display.php" target="_blank">Display Antrian</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <?= $message ?>
        
        <div class="box-verifikasi">
            <div>
                <h3>🔍 Verifikasi Kehadiran (Check-In)</h3>
                <p>Masukkan nomor antrean pasien yang baru tiba di poli.</p>
            </div>
            <form method="POST" style="display: flex; gap: 10px;">
                <input type="hidden" name="action" value="verifikasi_hadir">
                <input type="text" name="no_antrian_verif" class="input-verif" placeholder="U001" required autocomplete="off">
                <button type="submit" class="btn btn-primary">✅ Konfirmasi Hadir</button>
            </form>
        </div>
        
        <div class="grid-2">
            <div class="card">
                <h2>Antrian Sedang Dipanggil</h2>
                <?php if ($currentAntrian): ?>
                <div class="ticket">
                    <div class="poli">Poli <?= htmlspecialchars($poli) ?></div>
                    <div class="no-antrian"><?= htmlspecialchars($currentAntrian['no_antrian']) ?></div>
                    <p><strong><?= htmlspecialchars($currentAntrian['nama']) ?></strong></p>
                    <div style="font-size: 0.9rem; color: #4ade80; margin-top: 10px; font-weight:bold;">
                        ✅ STATUS: SUDAH HADIR
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: center; margin-top: 15px;">
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="selesai">
                        <input type="hidden" name="antrian_id" value="<?= $currentAntrian['id'] ?>">
                        <button type="submit" class="btn btn-success">Selesai</button>
                    </form>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="skip">
                        <input type="hidden" name="antrian_id" value="<?= $currentAntrian['id'] ?>">
                        <button type="submit" class="btn btn-danger">Skip</button>
                    </form>
                </div>
                <?php else: ?>
                <div style="text-align: center; color: #71717a; padding: 30px; border: 2px dashed #e4e4e7; border-radius: 8px;">
                    <p>Siap memanggil antrean berikutnya.</p>
                </div>
                <?php endif; ?>
                
                <hr style="margin: 20px 0; border: none; border-top: 1px solid #e4e4e7;">
                
                <form method="POST">
                    <input type="hidden" name="action" value="panggil_berikutnya">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1em;">
                        📢 Panggil Berikutnya
                    </button>
                </form>
            </div>
            
            <div class="card">
                <h2>Daftar Menunggu</h2>
                <?php if (count($antrianMenunggu) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama / Status</th>
                                <th>Estimasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($antrianMenunggu as $antrian): ?>
                                <?php
                                // Logic Sisa Waktu (Countdown)
                                $sisaDetik = 0;
                                $estimasiString = $antrian['estimasi_waktu'];
                                if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $estimasiString)) {
                                    $parts = explode(':', $estimasiString);
                                    $durasiAwalDetik = ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
                                    $waktuDaftar = strtotime($antrian['created_at']);
                                    $targetSelesai = $waktuDaftar + $durasiAwalDetik;
                                    $sisaDetik = $targetSelesai - time();
                                    if ($sisaDetik < 0) $sisaDetik = 0;
                                }
                                ?>
                            <tr style="<?= empty($antrian['waktu_kedatangan']) ? 'background: #fafafa; opacity: 0.7;' : '' ?>">
                                <td>
                                    <span style="font-weight: 700; font-size: 1.1em; color: #18181b;">
                                        <?= htmlspecialchars($antrian['no_antrian']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight: 500;"><?= htmlspecialchars($antrian['nama']) ?></div>
                                    <?php if (!empty($antrian['waktu_kedatangan'])): ?>
                                        <span style="font-size: 0.75rem; color: #15803d; background: #dcfce7; padding: 2px 8px; border-radius: 10px; border: 1px solid #bbf7d0; font-weight: bold;">
                                            ✅ HADIR (<?= date('H:i', strtotime($antrian['waktu_kedatangan'])) ?>)
                                        </span>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: #a16207; background: #fef9c3; padding: 2px 8px; border-radius: 10px; border: 1px solid #fde047;">
                                            ⏳ BELUM
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $estimasiString)): ?>
                                        <span class="countdown timer-active" data-seconds="<?= $sisaDetik ?>">Menghitung...</span>
                                    <?php else: ?>
                                        <?= htmlspecialchars($estimasiString) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="text-align: center; color: #a1a1aa; padding: 30px;">Belum ada pasien menunggu.</p>
                <?php endif; ?>
            </div>
        </div>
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
                    h = h < 10 ? "0" + h : h; m = m < 10 ? "0" + m : m; s = s < 10 ? "0" + s : s;
                    timer.innerHTML = h + ":" + m + ":" + s;
                }
                updateDisplay();
                var interval = setInterval(function() {
                    if (totalSeconds <= 0) { clearInterval(interval); timer.innerHTML = "Segera"; return; }
                    totalSeconds--; updateDisplay();
                }, 1000);
            });
        });
    </script>
</body>
</html>