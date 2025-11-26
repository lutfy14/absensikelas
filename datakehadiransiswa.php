<?php
include 'Koneksi.php';

$keyword = isset($_GET['search']) ? $_GET['search'] : '';
$searchQuery = "";

if (!empty($keyword)) {
    $searchQuery = "WHERE nama LIKE '%$keyword%'";
}
$query = "SELECT * FROM kehadiran $searchQuery ORDER BY tanggal DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran Siswa</title>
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
            padding-bottom: 50px;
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

        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px 0;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 0;
            font-size: 2rem;
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .search-container {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--box-shadow);
            margin-bottom: 25px;
        }

        .search-input {
            border-radius: 30px;
            padding: 12px 20px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
        }

        .btn {
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-success {
            background-color: var(--success-color);
            border: none;
        }

        .btn-success:hover {
            background-color: #27ae60;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border: none;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-dark {
            background-color: var(--dark-color);
            border: none;
        }

        .btn-dark:hover {
            background-color: #1e2b38;
        }

        .table-container {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            margin-bottom: 25px;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 15px;
            vertical-align: middle;
            border: none;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-top: 1px solid #f0f0f0;
            font-size: 0.95rem;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
            display: inline-block;
        }

        .status-hadir {
            background-color: rgba(46, 204, 113, 0.15);
            color: #27ae60;
        }

        .status-izin {
            background-color: rgba(243, 156, 18, 0.15);
            color: #d35400;
        }

        .status-sakit {
            background-color: rgba(52, 152, 219, 0.15);
            color: #2980b9;
        }

        .status-alpha {
            background-color: rgba(231, 76, 60, 0.15);
            color: #c0392b;
        }

        .action-buttons .btn {
            padding: 6px 12px;
            margin: 0 3px;
            font-size: 0.85rem;
        }

        .action-buttons .btn i {
            margin-right: 5px;
        }

        .footer-buttons {
            margin-top: 30px;
        }

        .footer-buttons .btn {
            margin: 0 8px;
            padding: 10px 25px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #d1d8e0;
            margin-bottom: 20px;
        }

        .empty-state p {
            color: #a4b0be;
            font-size: 1.1rem;
        }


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


        @media (max-width: 768px) {
            .page-title {
                font-size: 1.5rem;
            }

            .search-container {
                padding: 15px;
            }

            .table-container {
                padding: 15px;
            }

            .table thead th {
                font-size: 0.75rem;
                padding: 10px;
            }

            .table tbody td {
                padding: 10px;
                font-size: 0.85rem;
            }

            .action-buttons .btn {
                padding: 4px 8px;
                font-size: 0.75rem;
            }

            .footer-buttons .btn {
                margin: 5px;
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-school me-2"></i>Sistem Absensi Kelas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="datakehadiransiswa.php"><i class="fas fa-clipboard-list me-1"></i>Kehadiran</a>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container fade-in">

        <div class="page-heder text-center animate__animated animate__fadeIn">
            <h1 class="page-title"><i class="fas fa-clipboard-check me-2"></i>Daftar Kehadiran Siswa</h1>
            <p class="text-white-50 mt-2">Kelola dan pantau kehadiran siswa dengan mudah</p>
        </div>


        <div class="search-container animate__animated animate__fadeIn animate__delay-1s">
            <form class="row g-3 align-items-center" method="GET" action="">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control search-input border-start-0"
                            placeholder="Cari berdasarkan nama siswa..." value="<?= htmlspecialchars($keyword) ?>">
                    </div>
                </div>
                <div class="col-md-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    <a href="datakehadiransiswa.php" class="btn btn-secondary">
                        <i class="fas fa-redo-alt me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>


        <div class="table-container animate__animated animate__fadeIn animate__delay-2s">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Riwayat Kehadiran</h5>
                <a href="tambahkehadiran.php" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i>Tambah Kehadiran
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="25%">Nama Siswa</th>
                            <th width="15%">Kelas</th>
                            <th width="15%">Tanggal</th>
                            <th width="10%">Waktu</th>
                            <th width="15%">Status</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {

                                $statusClass = '';
                                switch (strtolower($row['status'])) {
                                    case 'hadir':
                                        $statusClass = 'status-hadir';
                                        $statusIcon = 'fas fa-check-circle';
                                        break;
                                    case 'izin':
                                        $statusClass = 'status-izin';
                                        $statusIcon = 'fas fa-calendar-minus';
                                        break;
                                    case 'sakit':
                                        $statusClass = 'status-sakit';
                                        $statusIcon = 'fas fa-procedures';
                                        break;
                                    case 'alpha':
                                    case 'alpa':
                                        $statusClass = 'status-alpha';
                                        $statusIcon = 'fas fa-times-circle';
                                        break;
                                    default:
                                        $statusClass = '';
                                        $statusIcon = 'fas fa-circle';
                                }


                                $tanggal = date('d F Y', strtotime($row['tanggal']));
                                $waktu_display = '';
                                if (!empty($row['waktu'])) {
                                    // tampilkan jam:menit
                                    $waktu_display = date('H:i', strtotime($row['waktu']));
                                }

                                echo "<tr>";
                                echo "<td class='text-center'>" . $no++ . "</td>";
                                echo "<td><strong>" . htmlspecialchars($row['nama']) . "</strong></td>";
                                echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
                                echo "<td>" . $tanggal . "</td>";
                                echo "<td>" . htmlspecialchars($waktu_display) . "</td>";
                                echo "<td><span class='status-badge {$statusClass}'><i class='{$statusIcon} me-1'></i>" . htmlspecialchars($row['status']) . "</span></td>";
                                echo "<td class='text-center action-buttons'>
                                    <a class='btn btn-sm btn-primary' href='edit_kehadiran.php?id=" . $row['id'] . "'>
                                        <i class='fas fa-edit'></i> Edit
                                    </a>
                                    <a class='btn btn-sm btn-danger' href='hapus_kehadiran.php?id=" . $row['id'] . "' 
                                       onclick=\"return confirm('Yakin ingin menghapus data ini?')\"> 
                                        <i class='fas fa-trash'></i> Hapus
                                    </a>
                                  </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='6' class='empty-state'>
                                    <i class='fas fa-search'></i>
                                    <p>Tidak ada data kehadiran ditemukan.</p>
                                </td>
                              </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>


        <div class="footer-buttons text-center animate__animated animate__fadeIn animate__delay-3s">
            <a class="btn btn-dark" href="rekapan.php">
                <i class="fas fa-chart-pie me-1"></i>Lihat Rekapan
            </a>
            <a class="btn btn-primary" href="datasiswa.php">
                <i class="fas fa-user-graduate me-1"></i>Data Siswa
            </a>
            <a class="btn btn-danger" href="login.php">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                setTimeout(() => {
                    row.style.transition = 'opacity 0.3s ease-in-out';
                    row.style.opacity = '1';
                }, 100 * index);
            });
        });
    </script>
</body>

</html>