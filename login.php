<?php
session_start();
include "koneksi.php";

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$message = "";

// --- LOGIN HANDLER ---
if (isset($_POST['login'])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Menggunakan prepared statement untuk keamanan
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        // Login berhasil, simpan ID dan username ke session
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION['login_time'] = time(); 
        $_SESSION["role"] = $user["role"];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "❌ Username atau password salah!";
    }
    $stmt->close();
}

// --- REGISTER HANDLER ---
if (isset($_POST['register'])) {
    $username = trim($_POST["reg_username"]);
    $email = trim($_POST["reg_email"]);
    $password = $_POST["reg_password"];

    // Cek apakah username sudah ada
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    // ======================================================
    // BARIS YANG DIPERBAIKI ADA DI BAWAH INI
    // ======================================================
    $stmt_check->bind_param("s", $username); 
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $message = "⚠️ Username sudah digunakan!";
    } else {
        // Hash password sebelum disimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Tentukan peran (role) pengguna
        $role = 'user'; // Default role
        if ($username === 'admin123') {
            $role = 'admin'; // Jadikan admin jika username adalah 'admin123'
        }

        // Insert user baru dengan peran yang sudah ditentukan
        $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt_insert->bind_param("ssss", $username, $email, $hashed_password, $role);
        
        if ($stmt_insert->execute()) {
            $message = "✅ Registrasi berhasil! Silakan pindah ke tab Login.";
        } else {
            $message = "Terjadi kesalahan: " . $stmt_insert->error;
        }
        $stmt_insert->close();
    }
    $stmt_check->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login & Register</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
  <style>
    .tab-switch { display: flex; justify-content: center; gap: 1rem; margin-bottom: 1rem; }
    .tab-btn { padding: 0.5rem 1rem; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; background: #eee; }
    .tab-btn.active { background: var(--primary-color); color: #fff; }
    .form-wrapper { display: none; }
    .form-wrapper.active { display: block; }
    .password-wrapper { position: relative; }
    .password-wrapper input { width: 100%; padding-right: 2.5rem; box-sizing: border-box; }
    .toggle-password { position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; user-select: none; }
  </style>
</head>
<body class="login-page">
  <div class="container">
    <div class="login-container">
      <div class="login-card">
        <h2>Selamat Datang</h2>
        <div class="tab-switch">
          <button class="tab-btn active" id="btnLogin">Login</button>
          <button class="tab-btn" id="btnRegister">Register</button>
        </div>

        <?php if ($message): ?>
          <div class="error-message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div id="loginForm" class="form-wrapper active">
          <form method="POST">
            <div class="form-group">
              <label for="username">Username</label>
              <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <div class="password-wrapper">
                <input type="password" name="password" id="password" required>
                <span class="toggle-password" onclick="togglePassword('password', this)">👁️</span>
              </div>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-login">Login</button>
          </form>
        </div>

        <div id="registerForm" class="form-wrapper">
          <form method="POST">
            <div class="form-group">
              <label for="reg_username">Username</label>
              <input type="text" id="reg_username" name="reg_username" required>
            </div>
            <div class="form-group">
              <label for="reg_email">Email</label>
              <input type="email" id="reg_email" name="reg_email" required>
            </div>
            <div class="form-group">
              <label for="reg_password">Password</label>
              <div class="password-wrapper">
                <input type="password" name="reg_password" id="reg_password" required>
                <span class="toggle-password" onclick="togglePassword('reg_password', this)">👁️</span>
              </div>
            </div>
            <button type="submit" name="register" class="btn btn-primary btn-login">Register</button>
          </form>
        </div>

      </div>
    </div>
  </div>

  <script>
    // Script untuk ganti tab login/register dan toggle password
    document.addEventListener('DOMContentLoaded', function() {
      const btnLogin = document.getElementById('btnLogin');
      const btnRegister = document.getElementById('btnRegister');
      const loginForm = document.getElementById('loginForm');
      const registerForm = document.getElementById('registerForm');

      btnLogin.addEventListener('click', () => {
        btnLogin.classList.add('active');
        btnRegister.classList.remove('active');
        loginForm.classList.add('active');
        registerForm.classList.remove('active');
      });

      btnRegister.addEventListener('click', () => {
        btnRegister.classList.add('active');
        btnLogin.classList.remove('active');
        registerForm.classList.add('active');
        loginForm.classList.remove('active');
      });
    });

    function togglePassword(id, el) {
      const input = document.getElementById(id);
      if (input.type === "password") {
        input.type = "text";
        el.textContent = "🙈";
      } else {
        input.type = "password";
        el.textContent = "👁️";
      }
    }
  </script>
</body>
</html>