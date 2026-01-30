<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../classes/SistemAntrean.php';
require_once '../classes/Database.php';

$noAntrian = $_GET['no'] ?? '';

if (empty($noAntrian)) {
    echo json_encode(['success' => false, 'message' => 'Nomor antrian diperlukan']);
    exit;
}

$sistemAntrean = new SistemAntrean();
$db = new Database();
$conn = $db->getConn();

$today = date('Y-m-d');

$stmt = $conn->prepare("
    SELECT a.*, p.nama 
    FROM antrian a 
    JOIN pasien p ON a.pasien_id = p.id 
    WHERE a.no_antrian = ? 
    AND a.tanggal_kunjungan = ? 
    AND a.status != 'batal'
");

$stmt->bind_param("ss", $noAntrian, $today);
$stmt->execute();
$antrian = $stmt->get_result()->fetch_assoc();

if ($antrian) {
    $posisi = $sistemAntrean->cekPosisiAntrian(
        $antrian['poli'], 
        $antrian['tanggal_kunjungan'], 
        $antrian['id']
    );

    $statusInfo = $antrian['status'];
    if ($antrian['status'] == 'menunggu' && $antrian['waktu_kedatangan'] == NULL) {
        $statusInfo = 'menunggu_verifikasi'; 
    }

    echo json_encode([
        'success' => true,
        'data' => $antrian,
        'posisi' => $posisi, // Jumlah orang yang harus ditunggu
        'status_detail' => $statusInfo
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Nomor antrean tidak ditemukan untuk jadwal hari ini.'
    ]);
}
?>