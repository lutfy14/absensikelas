<?php
include 'Koneksi.php';

$keyword = isset($_GET['search']) ? $_GET['search'] : '';

// Rekapan Per Hari
$query_harian = "
    SELECT 
        nama,
        kelas,
        tanggal,
        SUM(status = 'Hadir') AS hadir,
        SUM(status = 'Izin') AS izin,
        SUM(status = 'Sakit') AS sakit,
        SUM(status = 'Alfa') AS alfa
    FROM kehadiran
    WHERE nama LIKE '%$keyword%'
    GROUP BY nama, kelas, tanggal
    ORDER BY tanggal DESC, nama ASC
";
$result_harian = $conn->query($query_harian);

// Rekapan Per Minggu
$query_mingguan = "
    SELECT 
        nama,
        kelas,
        YEAR(tanggal) AS tahun,
        WEEK(tanggal, 1) AS minggu,
        MIN(tanggal) AS mulai,
        MAX(tanggal) AS akhir,
        SUM(status = 'Hadir') AS hadir,
        SUM(status = 'Izin') AS izin,
        SUM(status = 'Sakit') AS sakit,
        SUM(status = 'Alfa') AS alfa
    FROM kehadiran
    WHERE nama LIKE '%$keyword%'
    GROUP BY nama, kelas, tahun, minggu
    ORDER BY tahun DESC, minggu DESC, nama ASC
";
$result_mingguan = $conn->query($query_mingguan);

// Rekapan Per Bulan
$query_bulanan = "
    SELECT 
        nama,
        kelas,
        MONTH(tanggal) AS bulan,
        YEAR(tanggal) AS tahun,
        SUM(status = 'Hadir') AS hadir,
        SUM(status = 'Izin') AS izin,
        SUM(status = 'Sakit') AS sakit,
        SUM(status = 'Alfa') AS alfa
    FROM kehadiran
    WHERE nama LIKE '%$keyword%'
    GROUP BY nama, kelas, bulan, tahun
    ORDER BY tahun DESC, bulan DESC, nama ASC
";
$result_bulanan = $conn->query($query_bulanan);

// Rekapan Per Tahun
$query_tahunan = "
    SELECT 
        nama,
        kelas,
        YEAR(tanggal) AS tahun,
        SUM(status = 'Hadir') AS hadir,
        SUM(status = 'Izin') AS izin,
        SUM(status = 'Sakit') AS sakit,
        SUM(status = 'Alfa') AS alfa
    FROM kehadiran
    WHERE nama LIKE '%$keyword%'
    GROUP BY nama, kelas, tahun
    ORDER BY tahun DESC, nama ASC
";
$result_tahunan = $conn->query($query_tahunan);

// Nama Bulan
$bulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapan Kehadiran Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --text-color: #2c3e50;
            --light-color: #ecf0f1;
            --dark-color: #34495e;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --border-radius: 8px;
            --box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding-bottom: 50px; 
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
            text-align: center;
        }
        
        .page-header h2 {
            margin: 0;
            font-weight: 600;
        }
        
        .page-header p {
            margin-top: 5px;
            opacity: 0.9;
        }
        
        h2, h3 { 
            font-weight: 600; 
            color: var(--text-color); 
        }
        
        .btn {
            border: none;
            font-weight: 500;
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #95a5a6;
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .table thead { 
            background-color: var(--primary-color); 
            color: white; 
        }
        
        .table-responsive { 
            box-shadow: var(--box-shadow); 
            border-radius: var(--border-radius); 
            padding: 20px; 
            background-color: white; 
            margin-bottom: 40px; 
        }
        
        .table-responsive h3 {
            color: var(--primary-color);
            border-bottom: 2px solid var(--light-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .form-control { 
            border-radius: 25px; 
            padding: 10px 20px;
            border: 1px solid #ddd;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .form-control::placeholder { 
            font-style: italic; 
            color: #aaa; 
        }
        
        .search-container {
            position: relative;
            max-width: 300px;
            margin: 0 auto;
        }
        
        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }
        
        .search-input {
            padding-left: 40px !important;
        }
        
        .container { 
            margin-top: 40px; 
        }
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <h2>📊 Rekapan Kehadiran Siswa</h2>
        <p>Laporan lengkap kehadiran siswa per hari, minggu, bulan, dan tahun</p>
    </div>

    <form class="d-flex mb-4 justify-content-center" method="GET">
        <div class="search-container me-2">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control search-input" placeholder="Cari Nama Siswa..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i> Cari</button>
            <a href="rekapan.php" class="btn btn-secondary"><i class="fas fa-undo me-1"></i> Reset</a>
        </div>
    </form>

    <!-- TABEL PER HARI -->
    <div class="table-responsive">
        <h3><i class="fas fa-calendar-day me-2"></i>Rekapan Per Hari</h3>
        <table class="table table-bordered table-hover text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th><i class="fas fa-check-circle text-success me-1"></i>Hadir</th>
                    <th><i class="fas fa-info-circle text-primary me-1"></i>Izin</th>
                    <th><i class="fas fa-procedures text-warning me-1"></i>Sakit</th>
                    <th><i class="fas fa-times-circle text-danger me-1"></i>Alfa</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                if ($result_harian->num_rows > 0) {
                    while ($row = $result_harian->fetch_assoc()) {
                        echo "<tr>
                              <td>$no</td>
                              <td><strong>{$row['nama']}</strong></td>
                              <td><span class='badge bg-primary'>{$row['kelas']}</span></td>
                              <td>{$row['tanggal']}</td>
                              <td>{$row['hadir']}</td>
                              <td>{$row['izin']}</td>
                              <td>{$row['sakit']}</td>
                              <td>{$row['alfa']}</td>
                              </tr>";
                        $no++;
                    }
                } else echo "<tr><td colspan='8' class='text-center py-3'>Tidak ada data ditemukan.</td></tr>"; ?>
            </tbody>
        </table>
    </div>

    <!-- TABEL PER MINGGU -->
    <div class="table-responsive">
        <h3><i class="fas fa-calendar-week me-2"></i>Rekapan Per Minggu</h3>
        <table class="table table-bordered table-hover text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Minggu Ke-</th>
                    <th><i class="fas fa-check-circle text-success me-1"></i>Hadir</th>
                    <th><i class="fas fa-info-circle text-primary me-1"></i>Izin</th>
                    <th><i class="fas fa-procedures text-warning me-1"></i>Sakit</th>
                    <th><i class="fas fa-times-circle text-danger me-1"></i>Alfa</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                if ($result_mingguan->num_rows > 0) {
                    while ($row = $result_mingguan->fetch_assoc()) {
                        $periode = date('d M', strtotime($row['mulai'])) . " - " . date('d M Y', strtotime($row['akhir']));
                        echo "<tr>
                              <td>$no</td>
                              <td><strong>{$row['nama']}</strong></td>
                              <td><span class='badge bg-primary'>{$row['kelas']}</span></td>
                              <td>Minggu {$row['minggu']}<br><small class='text-muted'>$periode</small></td>
                              <td>{$row['hadir']}</td>
                              <td>{$row['izin']}</td>
                              <td>{$row['sakit']}</td>
                              <td>{$row['alfa']}</td>
                              </tr>";
                        $no++;
                    }
                } else echo "<tr><td colspan='9' class='text-center py-3'>Tidak ada data ditemukan.</td></tr>"; ?>
            </tbody>
        </table>
    </div>

    <!-- TABEL PER BULAN -->
    <div class="table-responsive">
        <h3><i class="fas fa-calendar-alt me-2"></i>Rekapan Per Bulan</h3>
        <table class="table table-bordered table-hover text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Bulan</th>
                    <th><i class="fas fa-check-circle text-success me-1"></i>Hadir</th>
                    <th><i class="fas fa-info-circle text-primary me-1"></i>Izin</th>
                    <th><i class="fas fa-procedures text-warning me-1"></i>Sakit</th>
                    <th><i class="fas fa-times-circle text-danger me-1"></i>Alfa</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                if ($result_bulanan->num_rows > 0) {
                    while ($row = $result_bulanan->fetch_assoc()) {
                        $bulan = $bulanIndo[(int)$row['bulan']] . ' ' . $row['tahun'];
                        echo "<tr>
                              <td>$no</td>
                              <td><strong>{$row['nama']}</strong></td>
                              <td><span class='badge bg-primary'>{$row['kelas']}</span></td>
                              <td>$bulan</td>
                              <td>{$row['hadir']}</td>
                              <td>{$row['izin']}</td>
                              <td>{$row['sakit']}</td>
                              <td>{$row['alfa']}</td>
                              </tr>";
                        $no++;
                    }
                } else echo "<tr><td colspan='8' class='text-center py-3'>Tidak ada data ditemukan.</td></tr>"; ?>
            </tbody>
        </table>
    </div>

    <!-- TABEL PER TAHUN -->
    <div class="table-responsive">
        <h3><i class="fas fa-calendar me-2"></i>Rekapan Per Tahun</h3>
        <table class="table table-bordered table-hover text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Tahun</th>
                    <th><i class="fas fa-check-circle text-success me-1"></i>Hadir</th>
                    <th><i class="fas fa-info-circle text-primary me-1"></i>Izin</th>
                    <th><i class="fas fa-procedures text-warning me-1"></i>Sakit</th>
                    <th><i class="fas fa-times-circle text-danger me-1"></i>Alfa</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                if ($result_tahunan->num_rows > 0) {
                    while ($row = $result_tahunan->fetch_assoc()) {
                        echo "<tr>
                              <td>$no</td>
                              <td><strong>{$row['nama']}</strong></td>
                              <td><span class='badge bg-primary'>{$row['kelas']}</span></td>
                              <td>{$row['tahun']}</td>
                              <td>{$row['hadir']}</td>
                              <td>{$row['izin']}</td>
                              <td>{$row['sakit']}</td>
                              <td>{$row['alfa']}</td>
                              </tr>";
                        $no++;
                    }
                } else echo "<tr><td colspan='8' class='text-center py-3'>Tidak ada data ditemukan.</td></tr>"; ?>
            </tbody>
        </table>
    </div>
    

    <!-- Tombol Kembali -->
    <div class="text-center mt-4">
        <a href="login.php" class="btn btn-danger">⬅ Kembali</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
