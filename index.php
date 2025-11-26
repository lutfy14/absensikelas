<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
  $email = isset($_POST['email']) ? trim($_POST['email']) : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';

  // Ambil user berdasarkan username/email
  $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($res && $res->num_rows > 0) {
    $userData = $res->fetch_assoc();
    $stored = $userData['password'];

    // Verifikasi password. Dukungan untuk MD5 lama dan password_hash
    $ok = false;
    if ($stored === $password) $ok = true; // plain (not recommended)
    if (!$ok && $stored === md5($password)) $ok = true; // legacy MD5
    if (!$ok && function_exists('password_verify') && password_verify($password, $stored)) $ok = true; // modern hash

    if ($ok) {
      // Sukses login
      session_regenerate_id(true);
      $_SESSION['user_id'] = $userData['id'];
      $_SESSION['username'] = $userData['username'];
      $_SESSION['logged_in'] = true;

      header('location: login.php');
      exit;
    }
  }

  // jika sampai sini, gagal login
  header('location: index.php?error=1');
  exit;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Absensi Kelas</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom CSS -->
  <style>
    :root {
      --primary-color: #4e73df;
      --secondary-color: #f8f9fc;
      --accent-color: #2e59d9;
      --text-color: #5a5c69;
      --shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .15);
    }

    body {
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background-color: var(--secondary-color);
      color: var(--text-color);
    }

    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: var(--shadow);
      background-color: white;
    }

    .login-header {
      padding: 2rem 0;
      text-align: center;
    }

    .login-logo {
      width: 80px;
      height: 80px;
      margin-bottom: 1rem;
    }

    .form-control {
      border-radius: 10px;
      padding: 0.75rem 1rem;
      border: 1px solid #d1d3e2;
      font-size: 0.9rem;
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }

    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      border-radius: 10px;
      padding: 0.75rem 1rem;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn-primary:hover {
      background-color: var(--accent-color);
      border-color: var(--accent-color);
      transform: translateY(-2px);
    }

    .login-image {
      background-color: var(--primary-color);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .login-image img {
      max-width: 100%;
      height: auto;
    }

    .login-title {
      color: #333;
      font-weight: 700;
    }

    .login-subtitle {
      color: var(--text-color);
      margin-bottom: 2rem;
    }

    .input-group-text {
      background-color: var(--primary-color);
      color: white;
      border: none;
      border-radius: 10px 0 0 10px;
    }

    .alert {
      border-radius: 10px;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
          <div class="login-card">
            <div class="row g-0">
              <!-- Left Column - Login Form -->
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="login-header">
                    <img src="logo.jpg" alt="Logo Absensi" class="login-logo rounded-circle">
                    <h1 class="login-title">Sistem Absensi Kelas</h1>
                    <p class="login-subtitle">Masukkan kredensial untuk mengakses sistem</p>
                  </div>

                  <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger mb-4" role="alert">
                      <i class="fas fa-exclamation-circle me-2"></i>
                      Login gagal! Email atau password salah.
                    </div>
                  <?php endif; ?>

                  <form method="POST" action="index.php" class="user">
                    <!-- Email Input -->
                    <div class="mb-4">
                      <label class="form-label fw-bold" for="email">Email</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control"
                          placeholder="Masukkan email" required />
                      </div>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-4">
                      <label class="form-label fw-bold" for="password">Password</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control"
                          placeholder="Masukkan password" required />
                      </div>
                    </div>

                    <!-- Remember Me Checkbox -->
                    <div class="form-check mb-4">
                      <input class="form-check-input" type="checkbox" id="rememberMe">
                      <label class="form-check-label" for="rememberMe">
                        Ingat saya
                      </label>
                    </div>

                    <!-- Login Button -->
                    <div class="d-grid mb-4">
                      <button class="btn btn-primary btn-user btn-block" type="submit" name="login">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                      </button>
                    </div>
                  </form>

                  <div class="text-center">
                    <p class="small">© 2025 Sistem Absensi Kelas. All Rights Reserved.</p>
                  </div>
                </div>
              </div>

              <!-- Right Column - Image -->
              <div class="col-lg-6 d-none d-lg-block login-image">
                <img src="https://www.papercash.in/web-assets/images/user/login.svg" alt="Login Illustration" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS and dependencies -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>