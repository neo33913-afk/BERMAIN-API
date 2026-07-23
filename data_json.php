<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // biar bisa diakses dari JS/HTML manapun

// Konfigurasi koneksi database
$host = 'localhost';
$port = 3307; // sesuaikan port MySQL kamu
$user = 'root';
$password = '';
$database = 'data_api';

// Koneksi ke MySQL
$koneksi = new mysqli($host, $user, $password, $database, $port);

// Cek koneksi
if ($koneksi->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Koneksi database gagal: ' . $koneksi->connect_error]);
    exit;
}

// Ambil data dari tabel users (bisa difilter by id lewat ?id=)
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $hasil = $stmt->get_result();
} else {
    $sql = "SELECT * FROM users";
    $hasil = $koneksi->query($sql);
}

if (!$hasil) {
    http_response_code(500);
    echo json_encode(['error' => 'Query gagal: ' . $koneksi->error]);
    exit;
}

// Susun data jadi array asosiatif
$data = [];
while ($baris = $hasil->fetch_assoc()) {
    $data[] = [
        'id' => (int)$baris['id'],
        'name' => $baris['name'],
        'username' => $baris['username'],
        'email' => $baris['email'],
        'phone' => $baris['phone'],
        'website' => $baris['website'],
        'address' => [
            'street' => $baris['street'],
            'suite' => $baris['suite'],
            'city' => $baris['city'],
            'zipcode' => $baris['zipcode'],
            'geo' => [
                'lat' => $baris['lat'],
                'lng' => $baris['lng']
            ]
        ],
        'company' => [
            'name' => $baris['company_name'],
            'catchPhrase' => $baris['catch_phrase'],
            'bs' => $baris['bs']
        ]
    ];
}

// Output JSON
echo json_encode($data, JSON_PRETTY_PRINT);

$koneksi->close();
?>