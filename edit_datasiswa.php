<?php
include 'Koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM datasiswa WHERE idsiswa = $id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $alamat = $_POST['alamat'];
            $Nik = $_POST['Nik'];

            $updateQuery = "UPDATE datasiswa SET 
                            nama = '$nama', 
                            kelas = '$kelas', 
                            alamat = '$alamat', 
                            Nik = '$Nik' 
                            WHERE idsiswa = $id";

            if ($conn->query($updateQuery) === TRUE) {
                header('Location: datasiswa.php');
                exit;
            } else {
                echo "Error updating record: " . $conn->error;
            }
        }
    } else {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Roboto', sans-serif;
            color: #212529;
        }

        .container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.05);
            max-width: 600px;
            margin: 50px auto;
        }

        h2 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
        }

        .form-label {
            font-size: 16px;
            font-weight: 500;
            color: #212529;
        }

        .form-control, .form-select {
            border-radius: 10px;
            font-size: 14px;
            background-color: #ffffff;
            color: #212529;
            border: 1px solid #ced4da;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            font-weight: bold;
            width: 100%;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .form-group {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Siswa</h2>

    <form method="POST">
        <div class="form-group">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="kelas" class="form-label">Kelas</label>
            <select name="kelas" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                <?php
                $kelas_list = [

                    "XII RPL 3"
                ];
                foreach ($kelas_list as $kelas) {
                    $selected = ($row['kelas'] == $kelas) ? 'selected' : '';
                    echo "<option value=\"$kelas\" $selected>$kelas</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($row['alamat']); ?>" required>
        </div>

        <div class="mb-3">
    <label for="Nik" class="form-label">Nik</label>
    <input type="text" name="Nik" class="form-control" required 
           maxlength="12" pattern="\d{10,12}" 
           title="Masukkan 10–12 digit angka tanpa spasi atau simbol"
           placeholder="Contoh: 081234567890">
  </div>
        <div class="form-group text-center mt-4">
            <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
