<?php
include 'Koneksi.php';

// Ambil keyword pencarian (jika ada)
$keyword = isset($_GET['search']) ? $_GET['search'] : '';

// Validasi nomor telepon (hanya angka dan simbol +)
if (!empty($keyword) && !preg_match('/^\+?\d*$/', $keyword)) {
    echo "<script>alert('Pencarian hanya boleh berisi angka atau tanda plus (+).'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    exit;
}

// Query data siswa
$sql = "SELECT * FROM datasiswa";
if (!empty($keyword)) {
    $sql .= " WHERE 
                nama LIKE '%$keyword%' OR 
                kelas LIKE '%$keyword%' OR 
                alamat LIKE '%$keyword%' OR 
                nohp LIKE '%$keyword%'";
}
$sql .= " ORDER BY alamat DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sistem Absensi Kelas</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --accent-color: #2e59d9;
            --text-color: #5a5c69;
            --shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .15);
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--secondary-color);
            color: var(--text-color);
            padding-bottom: 50px;
        }

        .navbar {
            background-color: white;
            box-shadow: var(--shadow);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-link {
            color: var(--text-color);
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.35rem;
            margin: 0 0.25rem;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color);
            background-color: rgba(78, 115, 223, 0.1);
        }

        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin: 0;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .table th {
            font-weight: 700;
            color: var(--text-color);
            background-color: #f8f9fc;
            border-color: #e3e6f0;
        }

        .table td {
            vertical-align: middle;
            color: var(--text-color);
            border-color: #e3e6f0;
        }

        .table-striped>tbody>tr:nth-of-type(odd) {
            background-color: rgba(78, 115, 223, 0.05);
        }

        .search-box {
            position: relative;
        }

        .search-box .form-control {
            padding-left: 2.5rem;
            border-radius: 10rem;
            height: calc(1.5em + 1rem + 2px);
        }

        .search-box .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #d1d3e2;
        }

        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            margin: 0 0.1rem;
        }

        .badge {
            font-weight: 600;
            padding: 0.35em 0.65em;
            border-radius: 0.35rem;
        }

        .badge-primary {
            background-color: var(--primary-color);
        }

        .footer {
            background-color: white;
            padding: 1.5rem 0;
            box-shadow: 0 -0.15rem 1.75rem 0 rgba(58, 59, 69, .15);
            margin-top: 3rem;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .pagination .page-link {
            color: var(--primary-color);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#" title="Sistem Absensi Kelas">
                <i class="fas fa-school" style="font-size: 1.5rem;"></i>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="datasiswa.php">
                            <i class="fas fa-user-graduate me-1"></i> Data Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tambahkelas.php"><i class="fas fa-book me-1"></i>Kelola Kelas</a>
                    </li>
                </ul>
            </div>
    </nav>

    <div class="container">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Data Siswa</h1>
            <div class="d-flex gap-2">
                <a href="tambahkelas.php" class="btn btn-secondary">
                    <i class="fas fa-book me-1"></i> Kelola Kelas
                </a>
                <a href="tambahsiswa.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Siswa Baru
                </a>
                  <a href="login.php" class="btn btn-danger" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Content Row -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-table me-1"></i> Daftar Siswa</h5>
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari siswa..."
                        value="<?= htmlspecialchars($keyword); ?>">
                </div>
            </div>
            <div class="card-body">
                <!-- Tabel Data Siswa -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="datasiswaTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Alamat</th>
                                <th>Nik</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $Nik = preg_replace('/[^\d+]/', '', $row['Nik']); // Bersihkan dari karakter selain angka dan +
                                    echo "<tr>
                                                <td>{$no}</td>
                                                <td>" . htmlspecialchars($row['nama']) . "</td>
                                                <td><span class='badge bg-primary'>" . htmlspecialchars($row['kelas']) . "</span></td>
                                                <td>" . htmlspecialchars($row['alamat']) . "</td>
                                                <td>" . htmlspecialchars($Nik) . "</td>
                                                <td class='action-buttons'>
                                                    <a class='btn btn-sm btn-primary' href='edit_datasiswa.php?id=" . urlencode($row['idsiswa']) . "'>
                                                        <i class='fas fa-edit'></i> Edit
                                                    </a>
                                                    <a class='btn btn-sm btn-danger' href='hapus_datasiswa.php?id=" . urlencode($row['idsiswa']) . "' 
                                                       onclick=\"return confirm('Yakin ingin menghapus data ini?')\">
                                                        <i class='fas fa-trash-alt'></i> Hapus
                                                    </a>
                                                </td>
                                              </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center'>Data tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> SUNAN LUTFI ALBUKHORY </p>

            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables
            var table = $('#datasiswaTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                responsive: true,
                pageLength: 10,
                lengthMenu: [
                    [5, 10, 25, 50, -1],
                    [5, 10, 25, 50, "Semua"]
                ],
                dom: '<"row"<"col-md-6"l><"col-md-6"f>>rtip'
            });

            // Pencarian real-time dengan input kustom
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Highlight baris saat hover
            $('#datasiswaTable tbody').on('mouseenter', 'tr', function() {
                $(this).addClass('bg-light');
            }).on('mouseleave', 'tr', function() {
                $(this).removeClass('bg-light');
            });
        });
    </script>
</body>

</html>