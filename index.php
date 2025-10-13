<?php
session_start();

include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Resep Masakan Sederhana</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <div class="header-content">
      <h1>Website Resep Masakan Sederhana</h1>
      <nav>
        <ul>
          <li><a href="index.php?page=beranda">Beranda</a></li>
          <li><a href="index.php?page=resep">Resep</a></li>
          <li><a href="index.php?page=tentang">Tentang</a></li>
          <li><a href="index.php?page=kontak">Kontak</a></li>
          <?php if(isset($_SESSION['username'])): ?>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </nav>
      </div>
  </header>

  <main class="container">
    <?php
    $page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
    $allowed_pages = ['beranda', 'tentang', 'resep', 'kontak'];
    
    // Cek apakah file konten ada sebelum memuatnya
    if (in_array($page, $allowed_pages) && file_exists("content/{$page}.php")) {
        include "content/{$page}.php";
    } else {
        // Jika tidak ada, tampilkan halaman beranda sebagai default
        include 'content/beranda.php';
    }
    ?>
  </main>

  <footer>
    <div class="footer-content">
      <p>&copy; <?php echo date("Y"); ?> Website Resep Masakan Sederhana. Semua hak dilindungi.</p>
    </div>
  </footer>

  <script src="script.js" defer></script>
</body>
</html>