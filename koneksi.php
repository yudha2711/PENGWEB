<?php
// koneksi.php

$host = '127.0.0.1';    // Host database
$user = 'root';         // Username database
$pass = '';             // Password database (kosongkan jika tidak ada)
$db   = 'resepmakanan'; // Nama database

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Set timezone agar sesuai dengan waktu di Indonesia
date_default_timezone_set('Asia/Jakarta');
?>