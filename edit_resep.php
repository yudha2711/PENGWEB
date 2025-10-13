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

$id = $_GET['id'];
if (!$id) {
    header("Location: kelola_resep.php");
    exit();
}

// Handler untuk update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];
    $gambar = $_POST['gambar'];

    $stmt = mysqli_prepare($conn, "UPDATE resep SET judul=?, deskripsi=?, bahan=?, langkah=?, gambar=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $judul, $deskripsi, $bahan, $langkah, $gambar, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: kelola_resep.php?status=edit_success");
        exit();
    } else {
        $message = "Gagal memperbarui resep.";
    }
}

// Ambil data resep yang akan diedit
$stmt_get = mysqli_prepare($conn, "SELECT * FROM resep WHERE id = ?");
mysqli_stmt_bind_param($stmt_get, "i", $id);
mysqli_stmt_execute($stmt_get);
$result = mysqli_stmt_get_result($stmt_get);
$resep = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">
    <header>
        <div class="header-content">
            <h1>Edit Resep</h1>
             <nav>
                <ul>
                    <li><a href="dashboard.php">Kembali ke Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <div class="content-section">
            <h2>📝 Edit Resep: <?php echo htmlspecialchars($resep['judul']); ?></h2>
            <form method="POST" action="edit_resep.php?id=<?php echo $id; ?>">
                 </form>
        </div>
    </main>

    <script src="script.js" defer></script>
</body>
</html>
