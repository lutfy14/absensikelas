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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7;
            padding-bottom: 50px;
        }

        h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        .btn-dark {
            background-color: #34495e;
            border: none;
            font-weight: 500;
        }

        .btn-dark:hover {
            background-color: #2d3436;
        }

        .btn-danger {
            background-color: #e74c3c;
            border: none;
            font-weight: 500;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead {
            background-color: #34495e;
            color: white;
        }

        .table-bordered {
            border: 1px solid #ddd;
        }

        .table tbody td {
            vertical-align: middle;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .search-form input {
            border-radius: 25px;
        }

        .table-responsive {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 20px;
            background-color: white;
        }

        .alert-danger {
            font-weight: 500;
        }

        .row .col-md-3, .row .col-md-2 {
            padding-right: 0;
        }

        .row .col-md-3 {
            padding-left: 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">📋 Daftar Hadir Siswa</h2>

    
    <form class="d-flex mb-4" method="GET" action="">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama siswa..." value="<?= htmlspecialchars($keyword) ?>" style="border-radius: 25px; width: 300px;">
        <div class="col-auto">
            <button type="submit" class="btn btn-dark">Cari</button>
            <a href="datakehadiransiswa.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                $no = 1;
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                        echo "<td>
                                <a class='btn btn-sm btn-dark' href='edit_kehadiran.php?id=" . $row['id'] . "'>Edit</a>
                                <a class='btn btn-sm btn-danger' href='hapus_kehadiran.php?id=" . $row['id'] . "' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Tidak ada data ditemukan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    
    <div class="mt-3 text-center">
        <a class="btn btn-danger" href="login.php" role="button">Kembali</a>
        <a class="btn btn-dark" href="rekapan.php" role="button">Lihat Rekapan</a>
        <a class="btn btn-success" href="tambahkehadiran.php" role="button">Tambah Kehadiran</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
