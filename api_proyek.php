<?php
include 'koneksi.php';

// Set header agar merespon dengan JSON
header('Content-Type: application/json');

// Menangani request dari JavaScript
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // READ: Ambil semua proyek
    $query = "SELECT * FROM proyek ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    $projects = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Konversi ID ke integer agar sesuai dengan tipe data JavaScript
        $row['id'] = (int)$row['id'];
        $projects[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $projects]);

} elseif ($method === 'POST') {
    // Menerima input JSON dari JavaScript (AJAX)
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, TRUE);

    if (isset($input['action']) && $input['action'] == 'create') {
        // CREATE: Tambah proyek baru
        $judul = mysqli_real_escape_string($conn, $input['judul']);
        $kategori = mysqli_real_escape_string($conn, $input['kategori']);
        $deskripsi = mysqli_real_escape_string($conn, $input['deskripsi']);

        $query = "INSERT INTO proyek (judul, kategori, deskripsi) VALUES ('$judul', '$kategori', '$deskripsi')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Proyek berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambah proyek: ' . mysqli_error($conn)]);
        }

    } elseif (isset($input['action']) && $input['action'] == 'update') {
        // UPDATE: Edit proyek
        $id = (int)$input['id'];
        $judul = mysqli_real_escape_string($conn, $input['judul']);
        $kategori = mysqli_real_escape_string($conn, $input['kategori']);
        $deskripsi = mysqli_real_escape_string($conn, $input['deskripsi']);

        $query = "UPDATE proyek SET judul='$judul', kategori='$kategori', deskripsi='$deskripsi' WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Proyek berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui proyek: ' . mysqli_error($conn)]);
        }

    } elseif (isset($input['action']) && $input['action'] == 'delete') {
        // DELETE: Hapus proyek
        $id = (int)$input['id'];
        $query = "DELETE FROM proyek WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Proyek berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus proyek: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak diizinkan']);
}
?>
