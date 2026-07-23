<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Konfigurasi koneksi database
$host = 'localhost';
$port = 3307; // sesuaikan port MySQL kamu
$user = 'root';
$password = '';
$database = 'data_api';

$koneksi = new mysqli($host, $user, $password, $database, $port);

if ($koneksi->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Koneksi database gagal: ' . $koneksi->connect_error]);
    exit;
}

// Ambil aksi yang diminta (tambah / edit / hapus)
$aksi = $_POST['aksi'] ?? '';

if ($aksi === 'tambah') {
    // ===== TAMBAH DATA =====
    $stmt = $koneksi->prepare("INSERT INTO users 
        (name, username, email, phone, website, street, suite, city, zipcode, lat, lng, company_name, catch_phrase, bs) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssssssssssss",
        $_POST['name'],
        $_POST['username'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['website'],
        $_POST['street'],
        $_POST['suite'],
        $_POST['city'],
        $_POST['zipcode'],
        $_POST['lat'],
        $_POST['lng'],
        $_POST['company_name'],
        $_POST['catch_phrase'],
        $_POST['bs']
    );

    if ($stmt->execute()) {
        echo json_encode(['sukses' => true, 'pesan' => 'Data berhasil ditambahkan', 'id' => $koneksi->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['sukses' => false, 'pesan' => 'Gagal menambah data: ' . $stmt->error]);
    }
    $stmt->close();

} elseif ($aksi === 'edit') {
    // ===== EDIT DATA =====
    $stmt = $koneksi->prepare("UPDATE users SET 
        name = ?, username = ?, email = ?, phone = ?, website = ?, 
        street = ?, suite = ?, city = ?, zipcode = ?, lat = ?, lng = ?, 
        company_name = ?, catch_phrase = ?, bs = ? 
        WHERE id = ?");

    $stmt->bind_param(
        "ssssssssssssssi",
        $_POST['name'],
        $_POST['username'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['website'],
        $_POST['street'],
        $_POST['suite'],
        $_POST['city'],
        $_POST['zipcode'],
        $_POST['lat'],
        $_POST['lng'],
        $_POST['company_name'],
        $_POST['catch_phrase'],
        $_POST['bs'],
        $_POST['id']
    );

    if ($stmt->execute()) {
        echo json_encode(['sukses' => true, 'pesan' => 'Data berhasil diupdate']);
    } else {
        http_response_code(500);
        echo json_encode(['sukses' => false, 'pesan' => 'Gagal update data: ' . $stmt->error]);
    }
    $stmt->close();

} elseif ($aksi === 'hapus') {
    // ===== HAPUS DATA =====
    $stmt = $koneksi->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $_POST['id']);

    if ($stmt->execute()) {
        echo json_encode(['sukses' => true, 'pesan' => 'Data berhasil dihapus']);
    } else {
        http_response_code(500);
        echo json_encode(['sukses' => false, 'pesan' => 'Gagal hapus data: ' . $stmt->error]);
    }
    $stmt->close();

} else {
    http_response_code(400);
    echo json_encode(['error' => 'Aksi tidak dikenali']);
}

$koneksi->close();
?>