<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../classes/SistemAntrean.php';

$sistemAntrean = new SistemAntrean();
$poli = $_GET['poli'] ?? null;

$response = [
    'timestamp' => date('Y-m-d H:i:s'),
    'dipanggil' => $sistemAntrean->getAntrianDipanggil($poli),
    'menunggu' => $sistemAntrean->getAntrianMenunggu($poli)
];

echo json_encode($response);
