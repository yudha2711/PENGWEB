<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$reseps = mysqli_query($conn, "SELECT * FROM resep ORDER BY id DESC");
$message = "";
if(isset($_GET['status'])) {
    if($_GET['status'] == 'add_success') $message = "Resep berhasil ditambahkan!";
    if($_GET['status'] == 'edit_success') $message = "Resep berhasil diperbarui!";
    if($_GET['status'] == 'delete_success') $message = "Resep berhasil dihapus!";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Resep</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body class="dashboard-page">
    <header>
        <div class="header-content">
            <h1>Kelola Resep</h1>
             <nav>
                <ul>
                    <li><a href="dashboard.php">Kembali ke Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <div class="content-section">
            </div>
    </main>
    
    <script src="script.js" defer></script>
</body>
</html>