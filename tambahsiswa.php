<?php
include 'Koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $Nik = mysqli_real_escape_string($conn, $_POST['Nik']);

    // Validasi server-side: hanya angka dan simbol plus (+)
    if (!preg_match('/^\+?\d{9,15}$/', $Nik)) {
        $error_message = "Nomor HP hanya boleh berisi angka dan simbol plus (+) di awal.";
    } else {
        $query = "INSERT INTO datasiswa (nama, kelas, alamat, Nik) VALUES ('$nama', '$kelas', '$alamat', '$Nik')";
        $insert = mysqli_query($conn, $query);

        if ($insert) {
            header("Location: datasiswa.php");
            exit;
        } else {
            $error_message = "Gagal menambahkan data siswa.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background-color: #fff;
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--box-shadow);
            max-width: 650px;
            width: 100%;
            margin: 20px auto;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .header h2 {
            color: var(--dark-color);
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }

        .header h2::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            display: block;
            transition: all 0.3s;
        }

        .form-control {
            height: 50px;
            border-radius: 30px;
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f9f9f9;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
            background-color: #fff;
        }

        .form-select {
            height: 50px;
            border-radius: 30px;
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f9f9f9;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .form-select:focus {
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
            background-color: #fff;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .icon-input {
            padding-left: 45px;
        }

        .form-group:hover .input-icon {
            color: var(--secondary-color);
        }

        .btn {
            border-radius: 30px;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            font-size: 16px;
            letter-spacing: 0.5px;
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

        .btn-danger {
            background-color: var(--danger-color);
            border: none;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .alert {
            border-radius: var(--border-radius);
            padding: 15px;
            margin-bottom: 25px;
            font-weight: 500;
            border-left: 5px solid;
        }

        .alert-danger {
            background-color: #fff5f5;
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        .form-floating {
            position: relative;
        }

        .form-floating label {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            padding: 1rem 0.75rem;
            pointer-events: none;
            border: 1px solid transparent;
            transform-origin: 0 0;
            transition: opacity .1s ease-in-out, transform .1s ease-in-out;
        }

        .form-floating .form-control:focus~label,
        .form-floating .form-control:not(:placeholder-shown)~label {
            opacity: .65;
            transform: scale(.85) translateY(-0.5rem) translateX(0.15rem);
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-back i {
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h2>Tambah Data Siswa</h2>
            <p>Silahkan isi formulir di bawah ini dengan data siswa yang benar</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="siswaForm">
            <div class="form-group">
                <label for="nama" class="form-label">Nama Siswa</label>
                <div class="position-relative">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="nama" id="nama" class="form-control icon-input" required placeholder="Masukkan nama lengkap">
                </div>
            </div>

            <div class="form-group">
                <label for="kelas" class="form-label">Kelas</label>
                <div class="position-relative">
                    <i class="fas fa-graduation-cap input-icon"></i>
                    <select name="kelas" id="kelas" class="form-select icon-input" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php
                        $result_kelas = $conn->query("SELECT nama_kelas FROM kelas ORDER BY id_kelas ASC");
                        if ($result_kelas && $result_kelas->num_rows > 0) {
                            while ($kelas = $result_kelas->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($kelas['nama_kelas']) . '">'
                                    . htmlspecialchars($kelas['nama_kelas']) . '</option>';
                            }
                        } else {
                            echo '<option value="">Belum ada kelas</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat" class="form-label">Alamat</label>
                <div class="position-relative">
                    <i class="fas fa-home input-icon"></i>
                    <input type="text" name="alamat" id="alamat" class="form-control icon-input" required placeholder="Masukkan alamat lengkap">
                </div>

                <div class="form-group">
                    <label for="nohp" class="form-label">Nik</label>
                    <div class="position-relative">

                        <input type="text" name="Nik" id="Nik" class="form-control icon-input" required placeholder=""
                            pattern="^\+?\d{9,15}$" inputmode="numeric">
                    </div>

                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Data
                    </button>
                </div>

                <div class="d-grid">
                    <a href="datasiswa.php" class="btn btn-danger btn-back">
                        <i class="fas fa-arrow-left"></i>Kembali
                    </a>
                </div>
        </form>
    </div>

    <script>
        const nohpInput = document.getElementById('Nik');

        // Hanya izinkan input angka dan simbol "+" di awal
        nohpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^\d+]/g, ''); // Menghapus karakter selain angka dan '+'

            // Pastikan '+' hanya muncul di awal
            if (this.value.includes('+') && this.value.indexOf('+') !== 0) {
                this.value = this.value.replace(/\+/g, ''); // Menghapus '+' jika bukan di awal
            }
        });

        document.getElementById('siswaForm').addEventListener('submit', function(e) {
            const nohp = nohpInput.value.trim();
            const phonePattern = /^\+?\d{9,15}$/;

            // Validasi jika Nik tidak sesuai pola
            if (!phonePattern.test(nohp)) {
                alert("Nik tidak valid. Gunakan format seperti 628123456789.");
                e.preventDefault(); // Mencegah pengiriman form
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>