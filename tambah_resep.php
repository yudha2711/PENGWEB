<?php
// SELALU MULAI DENGAN session_start()
session_start();
include 'koneksi.php';

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Cek apakah sudah login (menggunakan user_id)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];
    $user_id = $_SESSION['user_id']; // <-- KUNCI PENTING: Ambil ID dari sesi

    // Query INSERT sekarang menyertakan user_id
    $stmt = mysqli_prepare($conn, "INSERT INTO resep (user_id, judul, deskripsi, bahan, langkah) VALUES (?, ?, ?, ?, ?)");
    
    // Bind 5 parameter: i untuk integer (id), s untuk string
    mysqli_stmt_bind_param($stmt, "issss", $user_id, $judul, $deskripsi, $bahan, $langkah);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?status=add_success");
        exit();
    } else {
        $message = "Gagal menambahkan resep: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">
    <header>
        <div class="header-content">
            <h1>Tambah Resep Baru</h1>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Kembali ke Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <div class="login-container" style="max-width: 700px;">
            <div class="login-card">
                <h2>➕ Tambah Resep Baru</h2>
                <?php if ($message): ?>
                    <div class="error-message"><?php echo $message; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Judul Resep</label>
                        <input type="text" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Bahan-bahan</label>
                        <textarea name="bahan" rows="5" required placeholder="Satu bahan per baris..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Langkah-langkah</label>
                        <textarea name="langkah" rows="7" required placeholder="Satu langkah per baris..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-login">Simpan Resep</button>
                    <a href="dashboard.php" class="btn btn-secondary" style="width: 100%; text-align:center; margin-top: 0.5rem; display: block;">Batal</a>
                </form>
            </div>
        </div>
    </main>

    <script src="script.js" defer></script>
</body>
</html>