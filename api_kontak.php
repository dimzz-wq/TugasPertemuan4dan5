<?php
include 'koneksi.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, TRUE);

    // Ambil data dan sanitasi
    $nama = mysqli_real_escape_string($conn, trim($input['nama']));
    $email = mysqli_real_escape_string($conn, trim($input['email']));
    $pesan = mysqli_real_escape_string($conn, trim($input['pesan']));

    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        $query = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Pesan berhasil dikirim dan tersimpan di database']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengirim pesan: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak diizinkan']);
}
?>
