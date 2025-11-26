<?php
include 'Koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM kehadiran WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $tanggal = $_POST['tanggal'];
            $status = $_POST['status'];

            $updateQuery = "UPDATE kehadiran SET nama = ?, kelas = ?, tanggal = ?, status = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("ssssi", $nama, $kelas, $tanggal, $status, $id);

            if ($updateStmt->execute()) {
                header('Location: datakehadiransiswa.php');
                exit;
            } else {
                echo "Gagal mengupdate data: " . $conn->error;
            }
        }
    } else {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak tersedia!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kehadiran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        .container {
            margin-top: 30px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            max-width: 600px; /* Limits the form width */
            margin-left: auto;
            margin-right: auto; /* Centers the form */
        }

        h2 {
            font-weight: 600;
            color: #34495e;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .form-control, .btn-primary {
            border-radius: 6px;
        }

        .form-control {
            padding: 10px;
            font-size: 14px;
        }

        select.form-control {
            height: 35px;
        }

        .btn-primary {
            background-color: #2c3e50;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #34495e;
        }

        .mb-3 label {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-control:focus {
            box-shadow: 0 0 5px rgba(41, 128, 185, 0.5);
            border-color: #2980b9;
        }

        .form-group {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Kehadiran Siswa</h2>

    <form method="POST">
        <!-- Nama -->
        <div class="mb-3 form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>

        <!-- Kelas -->
        <div class="mb-3 form-group">
            <label for="kelas">Kelas</label>
            <select name="kelas" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                <?php
                $kelas_list = [
                    "XII RPL 3"
                ];
                foreach ($kelas_list as $kelas) {
                    $selected = ($kelas == $row['kelas']) ? 'selected' : '';
                    echo "<option value=\"$kelas\" $selected>$kelas</option>";
                }
                ?>
            </select>
        </div>

        <!-- Tanggal -->
        <div class="mb-3 form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal'] ?>" required>
        </div>

        <!-- Status -->
        <div class="mb-3 form-group">
            <label for="status">Status Kehadiran</label>
            <select name="status" class="form-control" required>
                <option value="Hadir" <?= $row['status'] == 'Hadir' ? 'selected' : '' ?>>Hadir</option>
                <option value="Izin" <?= $row['status'] == 'Izin' ? 'selected' : '' ?>>Izin</option>
                <option value="Sakit" <?= $row['status'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                <option value="Alpa" <?= $row['status'] == 'Alpa' ? 'selected' : '' ?>>Alpa</option>
            </select>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
