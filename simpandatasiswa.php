<?php
// Menghubungkan dengan koneksi database
include 'Koneksi.php';

// Mengecek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menangkap data dari form
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $Nik = $_POST['Nik'];

    // Query untuk memasukkan data siswa ke dalam database
    $query = "INSERT INTO siswa (nama, kelas, alamat, Nik) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $nama, $kelas, $alamat, $nohp);

    // Mengeksekusi query dan mengecek apakah berhasil
    if ($stmt->execute()) {
        // Jika berhasil, redirect ke halaman data siswa
        header("Location: datasiswa.php");
        exit;
    } else {
        // Jika gagal, menampilkan pesan error
        $error_message = "Gagal menambahkan data siswa.";
    }
}
?>

<!-- Form untuk menambah siswa -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style ="background-color:rgba(68, 23, 23, 0.2);">

<div class="container mt-4">
    <h2 class="text-center">Tambah Data Siswa</h2>

    <!-- Menampilkan pesan error jika ada -->
    <?php
    if (isset($error_message)) {
        echo "<div class='alert alert-danger'>$error_message</div>";
    }
    ?>

    <!-- Form Tambah Siswa -->
    <div class="card p-3 mb-3">
        <h5>Tambah Siswa</h5>
        <form method="POST" action="simpandatasiswa.php">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Siswa" required><br>
                </div>
                <div class="col-md-2">
                    <input type="text" name="kelas" class="form-control" placeholder="Kelas" required><br>
                </div>
                <div class="col-md-3">
                    <input type="text" name="alamat" class="form-control" placeholder="Alamat" required><br>
                </div>
                <div class="col-md-3">
                    <input type="text" name="Nik" class="form-control" placeholder="Nik" required><br>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark">Tambah</button><br>
                    <a type="submit" href="login.php" class="btn btn-danger">kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
