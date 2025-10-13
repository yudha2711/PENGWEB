<?php
session_start();
include "koneksi.php";

// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Tambahkan pengecekan untuk 'role'. Jika tidak ada, redirect untuk login ulang.
if (!isset($_SESSION['role'])) {
    // Hancurkan sesi yang tidak lengkap dan paksa login ulang
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];
$login_time = isset($_SESSION['login_time']) ? date('d F Y H:i:s', $_SESSION['login_time']) : 'Tidak diketahui';

// Ambil data resep HANYA jika user adalah admin
$resep_list = [];
if ($role == 'admin') {
    // Sebagai admin, Anda bisa melihat semua resep dari semua user
    $query = "SELECT r.id, r.judul, u.username AS pembuat, LEFT(r.deskripsi, 100) AS cuplikan 
              FROM resep r JOIN users u ON r.user_id = u.id 
              ORDER BY r.created_at DESC";
    $stmt = $conn->prepare($query);
} else {
    // Sebagai user biasa, Anda hanya melihat resep Anda sendiri
    $query = "SELECT id, judul, LEFT(deskripsi, 100) AS cuplikan 
              FROM resep 
              WHERE user_id = ? 
              ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();
$resep_list = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Website Resep Masakan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .resep-table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        .resep-table th, .resep-table td { padding: 0.8rem; border: 1px solid var(--border-color); text-align: left; }
        .resep-table th { background-color: var(--bg-light); }
        .resep-table .actions { display: flex; gap: 0.5rem; }
        .resep-table .btn { padding: 0.3rem 0.6rem; font-size: 0.8rem; border-radius: 5px; }
        .no-resep { text-align: center; padding: 2rem; background-color: var(--bg-light); border-radius: var(--border-radius); }
    </style>
</head>
<body class="dashboard-page">
    <header>
        <div class="header-content">
            <h1>Website Resep Masakan Sederhana</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" class="logout-btn">Logout (<?php echo htmlspecialchars($username); ?>)</a></li>
                </ul>
            </nav>
            </div>
    </header>

    <main class="container">
        <div class="dashboard-container">
            <div class="welcome-section">
                <h2>Selamat Datang, <?php echo htmlspecialchars($username); ?>! 👋</h2>
                <p>Anda login sebagai: <strong><?php echo ucfirst($role); ?></strong></p>
            </div>

            <?php if ($role == 'admin'): // KONTEN INI HANYA UNTUK ADMIN ?>
                <div class="dashboard-actions">
                    <h3>Manajemen Resep (Admin)</h3>
                    <p>Anda dapat mengelola semua resep yang ada di website.</p>
                    <a href="tambah_resep.php" class="btn btn-primary" style="margin-top: 1rem;">➕ Tambah Resep Baru</a>

                    <?php if (count($resep_list) > 0): ?>
                        <table class="resep-table">
                            <thead>
                                <tr>
                                    <th>Judul Resep</th>
                                    <th>Pembuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($resep_list as $resep): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($resep['judul']); ?></td>
                                    <td><?php echo htmlspecialchars($resep['pembuat']); ?></td>
                                    <td class="actions">
                                        <a href="edit_resep.php?id=<?php echo $resep['id']; ?>" class="btn btn-secondary">Edit</a>
                                        <a href="hapus_resep.php?id=<?php echo $resep['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus resep ini?');">Hapus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-resep"><p>Belum ada resep di website.</p></div>
                    <?php endif; ?>
                </div>
            <?php else: // KONTEN INI HANYA UNTUK USER BIASA ?>
                <div class="content-section">
                    <h3>Dashboard Pengguna</h3>
                    <p>Selamat datang di halaman dashboard Anda. Saat ini, Anda hanya dapat melihat resep yang tersedia di halaman utama.</p>
                    <a href="index.php?page=resep" class="btn btn-primary" style="margin-top:1rem;">Lihat Semua Resep</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="footer-content"><p>&copy; <?php echo date("Y"); ?> Website Resep Masakan Sederhana.</p></div>
    </footer>

    <script src="script.js" defer></script>
    </body>
</html>