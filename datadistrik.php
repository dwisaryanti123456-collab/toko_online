<?php
// datadistrik.php
$apiKey = 'API_KEY_BINDERBYTE_MU'; // Ganti dengan API key asli

$province_id = $_GET['province_id'] ?? '';

if (!$province_id) {
    echo json_encode(['status' => false, 'message' => 'Province ID tidak ditemukan']);
    exit;
}

$url = "https://api.binderbyte.com/wilayah/kabupaten?api_key=$apiKey&province_id=$province_id";

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_URL => $url,
]);

$response = curl_exec($curl);
curl_close($curl);

header('Content-Type: application/json');
echo $response;
