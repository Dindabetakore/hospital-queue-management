# 🏥 Sistem Antrian Rumah Sakit

Sistem antrian digital untuk rumah sakit berbasis PHP dengan fitur real-time monitoring.

## 📋 Fitur

### Untuk Pasien:
- ✅ Pendaftaran pasien baru
- ✅ Ambil nomor antrian per poli
- ✅ Cek status antrian real-time
- ✅ Estimasi waktu tunggu
- ✅ Display antrian digital

### Untuk Petugas:
- ✅ Login petugas per poli
- ✅ Panggil antrian berikutnya
- ✅ Tandai antrian selesai
- ✅ Skip antrian
- ✅ Monitoring antrian menunggu

### Poli Tersedia:
- Poli Umum
- Poli Gigi
- Poli Anak
- Poli Mata
- Poli THT

## 🚀 Cara Install

### 1. Persiapan Database
```sql
-- Import schema database
mysql -u root -p < database/schema.sql

-- Import seed data (opsional, untuk testing)
mysql -u root -p < database/seed.sql
```

### 2. Konfigurasi Database
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Sesuaikan username MySQL
define('DB_PASS', '');            // Sesuaikan password MySQL
define('DB_NAME', 'antrian_rs');
```

### 3. Jalankan Aplikasi

**Menggunakan XAMPP/WAMP:**
- Copy folder ke `htdocs/` atau `www/`
- Akses: `http://localhost/antrian-rs/`

**Menggunakan PHP Built-in Server:**
```bash
php -S localhost:8000
```
Akses: `http://localhost:8000/`

## 👤 Akun Login Petugas

Semua akun petugas menggunakan password yang sama:

| Username  | Password | Poli       |
|-----------|----------|------------|
| petugas1  | password | Poli Umum  |
| petugas2  | password | Poli Gigi  |
| petugas3  | password | Poli Anak  |
| petugas4  | password | Poli Mata  |
| petugas5  | password | Poli THT   |

**Password untuk semua akun: `password`**

## 📁 Struktur Folder

```
├── config/
│   └── database.php          # Konfigurasi database
├── database/
│   ├── schema.sql            # Schema database
│   └── seed.sql              # Data dummy untuk testing
├── classes/
│   ├── Database.php          # Class koneksi database
│   ├── SistemPendaftaran.php # Pendaftaran & validasi pasien
│   ├── SistemAntrean.php     # Manajemen antrian
│   └── Petugas.php           # Autentikasi & fungsi petugas
├── assets/
│   └── css/
│       └── style.css         # Styling aplikasi
├── petugas/
│   ├── login.php             # Login petugas
│   ├── dashboard.php         # Dashboard petugas
│   └── logout.php            # Logout
├── api/
│   ├── cek.php               # API cek antrian (JSON)
│   └── status.php            # API status antrian (JSON)
├── index.php                 # Halaman utama
├── pendaftaran.php           # Form pendaftaran pasien
├── cek-antrian.php           # Cek status antrian
└── display.php               # Display antrian digital
```

## 🔄 Alur Sistem Lengkap

### Flow 1: Pendaftaran Pasien Baru & Ambil Antrian

**Langkah-langkah:**

1. **Pasien mengakses halaman pendaftaran** (`pendaftaran.php`)
   - Klik menu "Pendaftaran" dari halaman utama

2. **Pasien mengisi form pendaftaran:**
   - Nama Lengkap (wajib)
   - NIK 16 digit (wajib)
   - No. Telepon (opsional)
   - Alamat (opsional)
   - Pilih Poli: Umum/Gigi/Anak/Mata/THT (wajib)

3. **Sistem memproses pendaftaran:**
   - **SistemPendaftaran** melakukan validasi data (NIK harus 16 digit)
   - Cek apakah NIK sudah terdaftar di database
   - Jika NIK baru → buat data pasien baru dengan nomor pendaftaran (format: REG + tanggal + random 4 digit)
   - Jika NIK sudah ada → gunakan data pasien yang sudah ada

4. **Sistem mengambil nomor antrian:**
   - **SistemAntrean** mengambil nomor antrian terakhir untuk poli yang dipilih
   - Generate nomor antrian baru (format: [Huruf Poli] + 3 digit angka, contoh: U001, G002)
   - Hitung estimasi waktu tunggu (10 menit × jumlah antrian menunggu)
   - Simpan data antrian ke **Database** dengan status "menunggu"

5. **Pasien menerima tiket antrian:**
   - Nomor Antrian (contoh: U001)
   - Nama Poli
   - Nomor Pendaftaran
   - Estimasi Waktu Tunggu

**Contoh:**
```
Pasien: Budi Santoso
NIK: 3201234567890002
Poli: Umum
→ Dapat Nomor Antrian: U003
→ Estimasi Waktu: 00:20:00 (20 menit)
```

---

### Flow 2: Pasien Cek Status Antrian

**Langkah-langkah:**

1. **Pasien mengakses halaman cek antrian** (`cek-antrian.php`)
   - Klik menu "Cek Antrian" atau klik tombol "Cek Status" dari tiket

2. **Pasien memasukkan nomor antrian** (contoh: U003)

3. **Sistem menampilkan status real-time:**
   
   **Jika status = "menunggu":**
   - Nomor Antrian
   - Nama Pasien
   - Posisi dalam antrian (contoh: Posisi 3)
   - Estimasi waktu tunggu
   
   **Jika status = "dipanggil":**
   - Tampilkan notifikasi: **"ANDA SEDANG DIPANGGIL!"**
   - Instruksi: "Silakan menuju ke Poli [nama poli]"
   
   **Jika status = "selesai":**
   - Tampilkan: "Antrian Anda sudah selesai"
   
   **Jika status = "batal":**
   - Tampilkan: "Antrian dibatalkan"

4. **Halaman auto-refresh setiap 30 detik** untuk update status terbaru

---

### Flow 3: Petugas Mengelola Antrian

**Langkah-langkah:**

1. **Petugas login** (`petugas/login.php`)
   - Masukkan username (contoh: petugas1)
   - Masukkan password: `password`
   - Sistem validasi kredensial
   - Jika berhasil → redirect ke dashboard
   - Session menyimpan: petugas_id, petugas_nama, petugas_poli

2. **Petugas masuk dashboard** (`petugas/dashboard.php`)
   - Tampilan terbagi 2 kolom:
     - **Kolom Kiri:** Antrian Saat Ini
     - **Kolom Kanan:** Daftar Antrian Menunggu

3. **Petugas memanggil antrian berikutnya:**
   - Klik tombol "Panggil Antrian Berikutnya"
   - **SistemAntrean** mengambil antrian pertama dengan status "menunggu" untuk poli tersebut
   - Antrian sebelumnya yang "dipanggil" otomatis diubah menjadi "selesai"
   - Antrian baru diubah statusnya menjadi "dipanggil"
   - Waktu panggil dicatat (waktu_panggil = NOW())
   - Tampilkan nomor antrian dan nama pasien di kolom kiri

4. **Petugas menyelesaikan antrian:**
   - Setelah pasien selesai dilayani
   - Klik tombol "Selesai"
   - Status antrian diubah menjadi "selesai"
   - Siap memanggil antrian berikutnya

5. **Petugas skip antrian (jika pasien tidak hadir):**
   - Klik tombol "Skip"
   - Status antrian diubah menjadi "batal"
   - Antrian berikutnya bisa dipanggil

6. **Dashboard auto-refresh setiap 15 detik**

**Contoh Skenario:**
```
Petugas: Dr. Ahmad Fauzi (Poli Umum)
Login → Dashboard

Antrian Menunggu: U001, U002, U003, U004

1. Klik "Panggil Antrian Berikutnya"
   → U001 dipanggil (Andi Wijaya)
   
2. Pasien U001 selesai dilayani
   → Klik "Selesai"
   
3. Klik "Panggil Antrian Berikutnya"
   → U002 dipanggil (Budi Santoso)
   
4. Pasien U002 tidak hadir
   → Klik "Skip"
   
5. Klik "Panggil Antrian Berikutnya"
   → U003 dipanggil (Citra Dewi)
```

---

### Flow 4: Display Antrian Digital

**Langkah-langkah:**

1. **Akses halaman display** (`display.php`)
   - Biasanya ditampilkan di TV/monitor di ruang tunggu
   - Bisa diakses dari menu "Display Antrian"

2. **Tampilan display menampilkan semua poli:**
   - Grid 5 kolom untuk 5 poli (Umum, Gigi, Anak, Mata, THT)
   - Setiap poli menampilkan:
     - **Nomor yang sedang dipanggil** (font besar)
     - **Nama pasien** yang dipanggil
     - **Status "DIPANGGIL"** (dengan animasi blink)
     - **Daftar antrian menunggu** (maksimal 10 nomor pertama)

3. **Auto-refresh setiap 5 detik** untuk update real-time

**Contoh Tampilan:**
```
┌─────────────────┬─────────────────┬─────────────────┐
│   Poli Umum     │   Poli Gigi     │   Poli Anak     │
├─────────────────┼─────────────────┼─────────────────┤
│      U003       │      G002       │      A001       │
│  Citra Dewi     │  Gita Savitri   │  Joko Widodo    │
│   DIPANGGIL     │   DIPANGGIL     │   DIPANGGIL     │
├─────────────────┼─────────────────┼─────────────────┤
│ Menunggu:       │ Menunggu:       │ Menunggu:       │
│ U004 U005 U006  │ G003 G004       │ A002 A003       │
└─────────────────┴─────────────────┴─────────────────┘
```

---

### Flow 5: Interaksi Antar Komponen (Sequence Diagram)

**Berdasarkan diagram yang diberikan:**

1. **Pasien → SistemPendaftaran:**
   - Pasien mengisi data pendaftaran
   - SistemPendaftaran validasi & simpan data ke Database
   - Database konfirmasi penyimpanan
   - SistemPendaftaran kirim nomor pendaftaran ke Pasien

2. **Pasien → SistemAntrean:**
   - Pasien permintaan nomor antrian
   - SistemAntrean ambil antrian terakhir dari Database
   - Database kirim data antrian terakhir
   - SistemAntrean simpan nomor antrian baru ke Database
   - Database konfirmasi penyimpanan
   - SistemAntrean kirim nomor antrian + estimasi waktu ke Pasien

3. **Petugas → SistemAntrean:**
   - Petugas panggil antrian berikutnya
   - SistemAntrean perbarui status antrian di Database
   - Database konfirmasi pembaruan
   - SistemAntrean tampilkan pasien dipanggil ke Petugas

4. **Pasien → SistemAntrean (Cek Status):**
   - Pasien cek status antrian real-time
   - SistemAntrean ambil status terbaru dari Database
   - Database kirim data/status antrian
   - SistemAntrean tampilkan posisi antrian ke Pasien

---

## 👥 Akun & Role

### Role: Pasien
- **Tidak perlu akun/login**
- Akses langsung ke:
  - Halaman pendaftaran
  - Cek status antrian
  - Lihat display antrian
- Identifikasi menggunakan:
  - NIK (untuk pendaftaran)
  - Nomor Antrian (untuk cek status)

### Role: Petugas
- **Perlu login dengan akun**
- Setiap petugas terikat dengan 1 poli
- Akses ke:
  - Dashboard petugas (hanya untuk poli mereka)
  - Kelola antrian poli mereka
  - Lihat display antrian

**Daftar Akun Petugas:**

| Username  | Password | Nama Lengkap        | Poli       | Akses                    |
|-----------|----------|---------------------|------------|--------------------------|
| petugas1  | password | Dr. Ahmad Fauzi     | Poli Umum  | Kelola antrian Poli Umum |
| petugas2  | password | Dr. Siti Nurhaliza  | Poli Gigi  | Kelola antrian Poli Gigi |
| petugas3  | password | Dr. Budi Santoso    | Poli Anak  | Kelola antrian Poli Anak |
| petugas4  | password | Dr. Rina Wijaya     | Poli Mata  | Kelola antrian Poli Mata |
| petugas5  | password | Dr. Hendra Gunawan  | Poli THT   | Kelola antrian Poli THT  |

**Catatan:** Semua password adalah `password` (untuk demo/testing)

---

## 📊 Status Antrian

Sistem menggunakan 4 status antrian:

| Status     | Deskripsi                                      | Warna Badge |
|------------|------------------------------------------------|-------------|
| menunggu   | Antrian masih menunggu dipanggil               | Kuning      |
| dipanggil  | Antrian sedang dipanggil, pasien harus datang  | Biru        |
| selesai    | Antrian sudah selesai dilayani                 | Hijau       |
| batal      | Antrian dibatalkan (pasien tidak hadir/skip)   | Merah       |

---

## ⏱️ Estimasi Waktu

- **Waktu per pasien:** 10 menit
- **Perhitungan:** Jumlah antrian menunggu × 10 menit
- **Contoh:**
  - Jika ada 3 antrian di depan → Estimasi: 30 menit
  - Jika tidak ada antrian → Estimasi: 0 menit
  - Format: HH:MM:SS (contoh: 00:30:00)

## 🔌 API Endpoints

### Cek Antrian
```
GET /api/cek.php?no=U001
```
Response:
```json
{
  "success": true,
  "data": {
    "no_antrian": "U001",
    "nama": "Andi Wijaya",
    "poli": "Umum",
    "status": "menunggu"
  },
  "posisi": 3
}
```

### Status Antrian
```
GET /api/status.php?poli=Umum
```
Response:
```json
{
  "timestamp": "2024-12-09 10:30:00",
  "dipanggil": [...],
  "menunggu": [...]
}
```

## 📊 Database Schema

### Tabel: pasien
- id (PK)
- no_pendaftaran (UNIQUE)
- nama
- nik (16 digit)
- no_telp
- alamat
- created_at

### Tabel: antrian
- id (PK)
- pasien_id (FK)
- no_antrian
- poli
- status (menunggu/dipanggil/selesai/batal)
- estimasi_waktu
- waktu_panggil
- created_at

### Tabel: petugas
- id (PK)
- username (UNIQUE)
- password (hashed)
- nama
- poli

## 🎨 Fitur Tambahan

- ✅ Auto-refresh pada halaman display (5 detik)
- ✅ Auto-refresh pada cek antrian (30 detik)
- ✅ Auto-refresh pada dashboard petugas (15 detik)
- ✅ Responsive design untuk mobile
- ✅ Estimasi waktu tunggu otomatis
- ✅ Nomor antrian otomatis per poli
- ✅ Validasi NIK 16 digit
- ✅ Password hashing dengan bcrypt

## 🛠️ Teknologi

- PHP 7.4+
- MySQL 5.7+
- HTML5, CSS3
- Vanilla JavaScript (untuk auto-refresh)

## 📝 Catatan

- Antrian hanya berlaku untuk hari ini (reset otomatis setiap hari)
- Estimasi waktu: 10 menit per pasien
- Format nomor antrian: [Huruf Poli][3 digit angka] (contoh: U001, G002)
- Session timeout: default PHP session

## 🔐 Keamanan

- Password di-hash menggunakan `password_hash()` PHP
- Prepared statements untuk mencegah SQL injection
- Session-based authentication untuk petugas
- Input validation dan sanitization

## 📞 Support

Jika ada pertanyaan atau masalah, silakan hubungi administrator sistem.

---
**Dibuat dengan ❤️ untuk meningkatkan pelayanan rumah sakit**
