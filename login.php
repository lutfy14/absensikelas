<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Absensi kelas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">

  <style>
    :root {
      --primary-color: #3498db;
      --secondary-color: #2980b9;
      --accent-color: #f39c12;
      --danger-color: #e74c3c;
      --success-color: #2ecc71;
      --dark-color: #2c3e50;
      --light-color: #ecf0f1;
      --text-color: #34495e;
      --border-radius: 10px;
      --box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      color: var(--text-color);
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      box-shadow: var(--box-shadow);
      padding: 15px 0;
    }

    .navbar-brand {
      font-weight: 700;
      color: white !important;
      font-size: 1.5rem;
    }

    .navbar-nav .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      margin: 0 10px;
      transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: white !important;
      transform: translateY(-2px);
    }

    .navbar-nav .nav-link.active {
      color: white !important;
      border-bottom: 2px solid white;
    }

    .welcome-section {
      padding: 40px 0;
    }

    .logo-container {
      text-align: center;
      margin-bottom: 30px;
    }

    .logo-img {
      max-width: 120px;
      border-radius: 50%;
      padding: 10px;
      background: white;
      box-shadow: var(--box-shadow);
      transition: transform 0.3s ease;
    }

    .logo-img:hover {
      transform: scale(1.05);
    }

    .welcome-card {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 40px;
      margin-bottom: 30px;
      transition: transform 0.3s ease;
      border-top: 5px solid var(--primary-color);
    }

    .welcome-card:hover {
      transform: translateY(-5px);
    }

    .welcome-title {
      color: var(--dark-color);
      font-weight: 700;
      margin-bottom: 20px;
      font-size: 2.2rem;
    }

    .welcome-text {
      color: var(--text-color);
      line-height: 1.8;
      font-size: 1.1rem;
    }

    .feature-card {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 25px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
      text-align: center;
      border-bottom: 3px solid transparent;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      border-bottom: 3px solid var(--primary-color);
    }

    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      color: var(--primary-color);
    }

    .feature-title {
      font-weight: 600;
      margin-bottom: 10px;
      color: var(--dark-color);
    }

    .feature-text {
      color: var(--text-color);
      font-size: 0.95rem;
    }

    .btn-primary {
      background-color: var(--primary-color);
      border: none;
      border-radius: 30px;
      padding: 10px 25px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);
    }

    .btn-primary:hover {
      background-color: var(--secondary-color);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(52, 152, 219, 0.3);
    }

    /* Animasi */
    .fade-in {
      animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsif */
    @media (max-width: 768px) {
      .welcome-card {
        padding: 25px;
      }

      .welcome-title {
        font-size: 1.8rem;
      }

      .feature-card {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="index.php" title="Sistem Absensi Kelas">
        <i class="fas fa-school" style="font-size: 1.8rem;"></i>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

          <li class="nav-item">
            <a class="nav-link" href="datakehadiransiswa.php"><i class="fas fa-clipboard-list me-1"></i>Kehadiran</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="datasiswa.php"><i class="fas fa-user-graduate me-1"></i>Data Siswa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tambahkelas.php"><i class="fas fa-book me-1"></i>Kelola Kelas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="rekapan.php"><i class="fas fa-chart-bar me-1"></i>Rekapan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="riwayatabsensi.php"><i class="fas fa-history me-1"></i>Riwayat</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="ubahakun.php"><i class="fas fa-user-circle me-1"></i>Profil Admin</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Log out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container fade-in">
    <div class="welcome-section">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- Logo -->
          <div class="logo-container animate__animated animate__fadeIn">
            <img src="logo.jpg" class="logo-img" alt="Logo RPL">
          </div>

          <!-- Teks Sambutan -->
          <div class="welcome-card animate__animated animate__fadeIn animate__delay-1s">
            <h1 class="welcome-title"><i class="fas fa-hand-wave me-2"></i> Hallo Selamat Datang</h1>
            <div class="welcome-text">
              <p>Selamat datang di <strong>Sistem Absensi Kelas</strong>. Sistem ini dirancang untuk mempermudah pengelolaan kehadiran siswa dengan cepat dan efisien.</p>
              <p>Gunakan navigasi di atas untuk mengakses berbagai fitur yang tersedia.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Fitur-fitur -->
      <div class="row justify-content-center animate__animated animate__fadeIn animate__delay-2s">
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-clipboard-list"></i>
            </div>
            <h4 class="feature-title">Kelola Kehadiran</h4>
            <p class="feature-text">Catat dan kelola kehadiran siswa dengan mudah dan efisien.</p>
            <a href="datakehadiransiswa.php" class="btn btn-primary mt-3">Lihat Kehadiran</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-user-graduate"></i>
            </div>
            <h4 class="feature-title">Data Siswa</h4>
            <p class="feature-text">Kelola informasi siswa dengan cepat dan terorganisir.</p>
            <a href="datasiswa.php" class="btn btn-primary mt-3">Lihat Data Siswa</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-chart-bar"></i>
            </div>
            <h4 class="feature-title">Rekapan</h4>
            <p class="feature-text">Lihat laporan dan statistik kehadiran siswa.</p>
            <a href="rekapan.php" class="btn btn-primary mt-3">Lihat Rekapan</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Animasi untuk elemen saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      // Menambahkan kelas untuk animasi pada kartu fitur
      const featureCards = document.querySelectorAll('.feature-card');
      featureCards.forEach((card, index) => {
        card.style.opacity = '0';
        setTimeout(() => {
          card.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
          card.style.opacity = '1';
        }, 200 * index);
      });
    });
  </script>
</body>

</html>