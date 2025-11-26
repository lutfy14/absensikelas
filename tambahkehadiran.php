<?php
include 'Koneksi.php';

// Jika form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kelas = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];

    if (isset($_POST['status'])) {

        foreach ($_POST['status'] as $idSiswa => $status) {

            // Lewatkan jika tidak memilih status
            if ($status == "") continue;

            // Ambil nama siswa
            $stmt = $conn->prepare("SELECT nama FROM datasiswa WHERE idsiswa = ?");
            $stmt->bind_param("i", $idSiswa);
            $stmt->execute();
            $res = $stmt->get_result();
            $data = $res->fetch_assoc();
            $nama = $data['nama'];

            // Insert kehadiran: gunakan waktu dari database (CURRENT_TIME()) untuk sinkronisasi
            $keterangan = '';

            $insert = $conn->prepare("INSERT INTO kehadiran (nama, kelas, status, tanggal, waktu, keterangan) VALUES (?, ?, ?, ?, CURRENT_TIME(), ?)");
            $insert->bind_param("sssss", $nama, $kelas, $status, $tanggal, $keterangan);
            $insert->execute();
        }

        header("Location: datakehadiransiswa.php");
        exit;
    }
}

// Ambil data siswa
$siswa_list = [];
$result = $conn->query("SELECT idsiswa, nama FROM datasiswa ORDER BY nama ASC");
while ($row = $result->fetch_assoc()) {
    $siswa_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Massal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h3 class="text-center mb-4">📋 Absensi Semua Siswa</h3>

            <form method="POST">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Kelas</label>
                        <select name="kelas" class="form-select" required>
                            <option value="">Pilih Kelas</option>
                            <option value="XII RPL 3">XII RPL 3</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($siswa_list as $siswa): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($siswa['nama']); ?></td>
                                <td>
                                    <select name="status[<?= $siswa['idsiswa']; ?>]" class="form-select" required>
                                        <option value="">Pilih Status</option>
                                        <option value="Hadir" selected>Hadir</option>
                                        <option value="Izin">Izin</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Alfa">Alfa</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="d-flex justify-content-between mt-3">
                    <a href="login.php" class="btn btn-danger">← Kembali</a>
                    <button type="submit" class="btn btn-primary">💾 Simpan Semua Absensi</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>