<?php
require_once 'classes/SistemAntrean.php';

$db = new Database();
$conn = $db->getConn();
$sistem = new SistemAntrean();

$successMsg = null;
$errorMsg = '';
$antrianBaru = [];
// Variabel penampung input agar tidak hilang saat reload error
$nama = '';
$nik = '';
$noTelp = '';
$alamat = '';
$poli = '';
$tanggalKunjungan = '';

// Ambil Config Poli untuk Dropdown & Info Kuota
$daftarPoli = $sistem->getPoliList();
$infoKuota = $sistem->getInfoKuotaHarian();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitasi Input
    $nama = trim(htmlspecialchars($_POST['nama'] ?? ''));
    $nik = trim(htmlspecialchars($_POST['nik'] ?? ''));
    $poli = $_POST['poli'] ?? '';
    $tanggalKunjungan = $_POST['tanggal'] ?? '';
    $noTelp = trim(htmlspecialchars($_POST['no_telp'] ?? ''));
    $alamat = trim(htmlspecialchars($_POST['alamat'] ?? ''));

    if (!empty($nama) && !empty($nik) && !empty($poli) && !empty($tanggalKunjungan)) {
        
        // 2. CEK / BUAT DATA PASIEN
        $stmtCek = $conn->prepare("SELECT id FROM pasien WHERE nik = ?");
        $stmtCek->bind_param("s", $nik);
        $stmtCek->execute();
        $resPasien = $stmtCek->get_result();

        if ($resPasien->num_rows > 0) {
            $pasienData = $resPasien->fetch_assoc();
            $pasienId = $pasienData['id'];
        } else {
            $noPendaftaran = 'REG' . date('YmdHis') . rand(100, 999);
            $stmtIns = $conn->prepare("INSERT INTO pasien (no_pendaftaran, nama, nik, no_telp, alamat) VALUES (?, ?, ?, ?, ?)");
            $stmtIns->bind_param("sssss", $noPendaftaran, $nama, $nik, $noTelp, $alamat);
            if ($stmtIns->execute()) {
                $pasienId = $conn->insert_id;
            } else {
                $errorMsg = '<div class="alert alert-error">Gagal mendaftar. NIK mungkin sudah digunakan.</div>';
            }
        }

        // 3. PROSES AMBIL ANTREAN (Cek Kuota terjadi di sini)
        if (isset($pasienId)) {
            $hasil = $sistem->ambilAntrian($pasienId, $poli, $tanggalKunjungan);
            
            if ($hasil['success']) {
                $successMsg = true;
                $antrianBaru = $hasil;
            } else {
                $errorMsg = '<div class="alert alert-error">' . $hasil['message'] . '</div>';
            }
        }

    } else {
        $errorMsg = '<div class="alert alert-error">Mohon lengkapi data wajib (Nama, NIK, Poli, Tanggal).</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Styling Kotak Info & Kuota */
        .info-box {
            background-color: #f0f9ff;
            border-left: 5px solid #0284c7;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        .info-box h3 { margin-top: 0; color: #0c4a6e; font-size: 1.1em; border-bottom: 1px solid #bae6fd; padding-bottom: 10px; margin-bottom: 15px; }
        .info-box ol { margin: 0; padding-left: 20px; color: #334155; }
        .info-box li { margin-bottom: 8px; font-size: 0.95em; }
        
        .quota-card {
            flex: 1; 
            min-width: 140px; 
            background: white; 
            padding: 10px; 
            border-radius: 8px; 
            text-align: center;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .quota-full { opacity: 0.7; background: #fff1f2; border-color: #fda4af; }
        
        .ticket-warning {
            background: #fffbeb; 
            border: 1px dashed #f59e0b; 
            padding: 10px; 
            margin-top: 15px; 
            font-size: 0.9em; 
            color: #92400e; 
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pendaftaran Pasien</h1>
            <p>Formulir pendaftaran antrean pelayanan kesehatan</p>
        </div>
        
        <nav class="nav">
            <a href="index.php">Beranda</a>
            <a href="pendaftaran.php" class="active">Pendaftaran</a>
            <a href="cek-antrian.php">Cek Antrian</a>
        </nav>
        
        <div class="card" style="background: #f8fafc; border-bottom: 4px solid #3b82f6;">
            <h3 style="margin-top: 0; text-align: center; color: #1e293b;">📊 Info Kuota Hari Ini (<?= date('d-m-Y') ?>)</h3>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 15px;">
                <?php foreach ($infoKuota as $ik): ?>
                    <div class="quota-card <?= $ik['status_penuh'] ? 'quota-full' : '' ?>">
                        <strong style="display: block; color: #334155;">Poli <?= $ik['poli'] ?></strong>
                        <span style="font-size: 0.8em; color: #64748b;">Buka <?= $ik['buka'] ?></span>
                        
                        <div style="margin-top: 8px; font-weight: bold; font-size: 1.1em; color: <?= $ik['status_penuh'] ? '#ef4444' : '#10b981' ?>;">
                            <?php if ($ik['status_penuh']): ?>
                                ❌ PENUH
                            <?php else: ?>
                                ✅ Sisa: <?= $ik['sisa'] ?>
                            <?php endif; ?>
                        </div>
                        <div style="font-size: 0.75em; color: #94a3b8; margin-top: 2px;">
                            (Terisi: <?= $ik['terisi'] ?>/<?= $ik['kuota'] ?>)
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p style="text-align: center; font-size: 0.8em; color: #666; margin-top: 10px; margin-bottom: 0;">*Monitor di atas untuk antrean hari ini.</p>
        </div>

        <div class="card">
            <?php if ($successMsg): ?>
                <div class="ticket">
                    <h3 style="text-align: center; margin-bottom: 5px;">PENDAFTARAN BERHASIL</h3>
                    <p style="text-align: center; color: #666; font-size: 0.9em;">Simpan nomor antrean ini</p>
                    <hr style="border: 0; border-top: 1px dashed #ccc; margin: 15px 0;">
                    
                    <div class="poli">Poli <?= htmlspecialchars($antrianBaru['poli']) ?></div>
                    <div class="no-antrian"><?= htmlspecialchars($antrianBaru['no_antrian']) ?></div>
                    
                    <div style="display: flex; justify-content: space-between; margin-top: 15px; font-size: 0.95em;">
                        <span>Nama Pasien:</span><strong><?= htmlspecialchars($nama) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px; font-size: 0.95em;">
                        <span>Tgl Kunjungan:</span><strong><?= date('d-m-Y', strtotime($antrianBaru['tanggal'])) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px; font-size: 0.95em;">
                        <span>Jam Buka Poli:</span><strong><?= htmlspecialchars($antrianBaru['jam_buka']) ?> WIB</strong>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <span style="font-size: 0.9em; color: #555;">Estimasi Waktu Tunggu:</span><br>
                        <strong style="font-size: 1.2em; color: #0284c7;"><?= htmlspecialchars($antrianBaru['estimasi_waktu']) ?></strong>
                    </div>

                    <div class="ticket-warning">
                        <strong>⚠️ PENTING:</strong><br>
                        Saat tiba di RS, harap <strong>Lapor ke Petugas Loket</strong> untuk Check-In (Verifikasi Kehadiran) agar nomor Anda dipanggil.
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <button onclick="window.print()" class="btn btn-primary">Cetak Tiket</button>
                    <a href="pendaftaran.php" class="btn btn-success" style="margin-left: 10px;">Daftar Lagi</a>
                </div>

            <?php else: ?>
                
                <div class="info-box">
                    <h3>Petunjuk Pendaftaran Pasien</h3>
                    <p>Silakan ikuti langkah-langkah berikut untuk melakukan pendaftaran online.</p>
                    <strong style="display:block; margin-top:10px; margin-bottom:5px; color:#0c4a6e;">Langkah-langkah:</strong>
                    <ol>
                        <li><strong>Isi Data Pasien:</strong> Masukkan data diri dan NIK dengan benar.</li>
                        <li><strong>Pilih Poli & Tanggal:</strong> Pilih poli tujuan dan tanggal kunjungan.</li>
                        <li><strong>Kirim Pendaftaran:</strong> Klik tombol Daftar.</li>
                        <li><strong>Simpan Tiket:</strong> Screenshot atau catat nomor antrean Anda.</li>
                        <li><strong>Cek Status:</strong> Pantau antrean di menu Cek Antrian.</li>
                    </ol>
                </div>

                <?= $errorMsg ?>

                <form method="POST" action="" onsubmit="return confirm('Data sudah benar?');">
                    <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;">Formulir Data Diri</h3>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span style="color:red">*</span></label>
                        <input type="text" id="nama" name="nama" required placeholder="Sesuai KTP" value="<?= htmlspecialchars($nama) ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="nik">NIK (16 Digit) <span style="color:red">*</span></label>
                        <input type="number" id="nik" name="nik" required placeholder="Masukkan NIK" value="<?= htmlspecialchars($nik) ?>" oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16);">
                    </div>

                    <div class="grid-2" style="margin-bottom: 0;">
                        <div class="form-group">
                            <label for="no_telp">No. HP / WA</label>
                            <input type="text" id="no_telp" name="no_telp" placeholder="08..." value="<?= htmlspecialchars($noTelp) ?>">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" id="alamat" name="alamat" placeholder="Kecamatan/Kota" value="<?= htmlspecialchars($alamat) ?>">
                        </div>
                    </div>
                    
                    <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; margin-top: 10px;">Jadwal Kunjungan</h3>

                    <div class="form-group">
                        <label for="poli">Pilih Poliklinik <span style="color:red">*</span></label>
                        <select id="poli" name="poli" required>
                            <option value="">-- Pilih Poli --</option>
                            <?php foreach ($daftarPoli as $namaPoli => $info): ?>
                                <option value="<?= $namaPoli ?>" <?= ($poli == $namaPoli) ? 'selected' : '' ?>>
                                    Poli <?= $namaPoli ?> (Buka: <?= $info['jam_buka'] ?> | Kuota: <?= $info['kuota'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal">Tanggal Kunjungan <span style="color:red">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" required min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($tanggalKunjungan) ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; margin-top: 10px;">Daftar Antrean Sekarang</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="card" style="margin-top: 20px; text-align: center; border: 1px dashed #ccc;">
            <p style="margin-bottom: 10px; color: #666;">Salah jadwal?</p>
            <a href="batal.php" class="btn btn-danger" style="font-size: 0.9em; padding: 8px 15px;">❌ Batalkan Antrean</a>
        </div>
    </div>
</body>
</html>