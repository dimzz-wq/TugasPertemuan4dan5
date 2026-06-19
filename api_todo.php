<?php
include 'koneksi.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // READ: Ambil semua todo
    $query = "SELECT * FROM todo ORDER BY id ASC";
    $result = mysqli_query($conn, $query);
    $todos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $row['id'] = (int)$row['id'];
        $row['status'] = (int)$row['status']; // 0 atau 1
        $todos[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $todos]);

} elseif ($method === 'POST') {
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, TRUE);

    if (isset($input['action']) && $input['action'] == 'create') {
        // CREATE: Tambah todo baru
        $tugas = mysqli_real_escape_string($conn, $input['tugas']);

        $query = "INSERT INTO todo (tugas, status) VALUES ('$tugas', 0)";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Tugas berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambah tugas: ' . mysqli_error($conn)]);
        }

    } elseif (isset($input['action']) && $input['action'] == 'toggle') {
        // UPDATE: Ubah status selesai/belum
        $id = (int)$input['id'];
        $status = (int)$input['status']; // Status baru yang ingin diset
        
        $query = "UPDATE todo SET status=$status WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Status tugas diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status: ' . mysqli_error($conn)]);
        }

    } elseif (isset($input['action']) && $input['action'] == 'delete') {
        // DELETE: Hapus todo
        $id = (int)$input['id'];
        $query = "DELETE FROM todo WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Tugas berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus tugas: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak diizinkan']);
}
?>
