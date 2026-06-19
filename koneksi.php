<?php
$host = "localhost";
$username = "root";
$pass = "";
$db = "db_portofolio";

// Membuat koneksi ke database MYSQL
$conn = mysqli_connect($host, $username, $pass, $db);

// Memeriksa apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>