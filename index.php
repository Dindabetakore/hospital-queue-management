<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrian Rumah Sakit</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* CSS Khusus untuk Alur Pelayanan */
        .step-icon {
            width: 60px;
            height: 60px;
            background: #e0f2fe;
            color: #0284c7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
            margin: 0 auto 10px;
        }
        .step-card {
            flex: 1;
            min-width: 140px;
            padding: 10px;
        }
        .step-title {
            font-weight: bold; 
            color: #0f172a; 
            margin-bottom: 5px; 
            display: block;
        }
        .step-desc {
            font-size: 0.85em; 
            color: #64748b; 
            line-height: 1.4;
        }
        
        /* CSS Khusus Info Pembatalan */
        .cancel-info {
            margin-top: 25px; 
            padding: 12px; 
            background-color: #fef2f2; 
            border: 1px dashed #ef4444; 
            border-radius: 6px; 
            font-size: 0.9em; 
            color: #b91c1c; 
            text-align: center;
        }
        .cancel-link {
            color: #b91c1c; 
            text-decoration: underline; 
            font-weight: bold;
        }
        .cancel-link:hover {
            color: #7f1d1d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Antrian Rumah Sakit</h1>
            <p>Pelayanan cepat, mudah, dan transparan.</p>
        </div>
        
        <nav class="nav">
            <a href="index.php" class="active">Beranda</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="cek-antrian.php">Cek Antrian</a>
            <a href="display.php">Display Antrian</a>
            <a href="petugas/login.php">Login Petugas</a>
        </nav>
        
        <div class="card" style="margin-bottom: 25px; border-top: 4px solid #0284c7;">
            <h3 style="text-align: center; margin-top: 0; margin-bottom: 20px; color: #0284c7;">👋 Alur Pelayanan Pasien</h3>
            
            <div style="display: flex; flex-wrap: wrap; gap: 15px; text-align: center; justify-content: center;">
                
                <div class="step-card">
                    <div class="step-icon">📝</div>
                    <span class="step-title">1. Daftar Online</span>
                    <span class="step-desc">Isi data diri & pilih poli lewat website ini.</span>
                </div>
                
                <div class="step-card">
                    <div class="step-icon">🏥</div>
                    <span class="step-title">2. Datang ke RS</span>
                    <span class="step-desc">Datang sesuai tanggal kunjungan yang dipilih.</span>
                </div>
                
                <div class="step-card">
                    <div class="step-icon">✅</div>
                    <span class="step-title">3. Lapor Petugas</span>
                    <span class="step-desc">Tunjukkan nomor antrean untuk <strong>Check-In</strong>.</span>
                </div>
                
                <div class="step-card">
                    <div class="step-icon">👨‍⚕️</div>
                    <span class="step-title">4. Masuk Poli</span>
                    <span class="step-desc">Tunggu panggilan dokter di ruang tunggu.</span>
                </div>

            </div>

            <div class="cancel-info">
                <strong>⚠️ Berhalangan Hadir?</strong><br>
                Mohon lakukan <a href="batal.php" class="cancel-link">Pembatalan Antrean</a> agar jadwal dokter tetap tertib dan dapat digunakan pasien lain.
            </div>
        </div>

        <div class="grid-2">
            <div class="card">
                <h2>Pendaftaran Pasien</h2>
                <p>Pasien baru atau lama? Daftar dan ambil nomor antrean di sini.</p>
                <br>
                <a href="pendaftaran.php" class="btn btn-primary">Daftar Sekarang</a>
            </div>
            
            <div class="card">
                <h2>Cek Status Antrian</h2>
                <p>Pantau posisi antrean Anda & estimasi waktu secara real-time.</p>
                <br>
                <a href="cek-antrian.php" class="btn btn-primary">Cek Antrian</a>
            </div>
            
            <div class="card">
                <h2>Pembatalan</h2>
                <p>Berhalangan hadir? Batalkan antrean Anda agar tidak hangus.</p>
                <br>
                <a href="batal.php" class="btn btn-danger">Batalkan Antrean</a>
            </div>
            
            <div class="card">
                <h2>Display TV</h2>
                <p>Lihat layar antrean yang sedang dipanggil di ruang tunggu.</p>
                <br>
                <a href="display.php" class="btn btn-primary">Lihat Display</a>
            </div>
            
            <div class="card">
                <h2>Portal Petugas</h2>
                <p>Akses khusus petugas medis untuk memanggil & verifikasi pasien.</p>
                <br>
                <a href="petugas/login.php" class="btn btn-primary" style="background-color: #5fb96fff;">Login Petugas</a>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px; padding: 20px; color: #64748b; font-size: 0.9em;">
            <p>&copy; <?= date('Y') ?> Rumah Sakit Sehat Sejahtera. All rights reserved.</p>
        </div>
    </div>
</body>
</html>