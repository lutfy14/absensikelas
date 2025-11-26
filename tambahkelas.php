<?php
session_start();
include 'koneksi.php';

// Pastikan user login
if (empty($_SESSION['user_id']) || empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kelas = isset($_POST['id_kelas']) ? intval($_POST['id_kelas']) : 0;
    $nama_kelas = isset($_POST['nama_kelas']) ? trim($_POST['nama_kelas']) : '';

    // Validasi
    if ($id_kelas <= 0) {
        $error_message = "ID Kelas harus lebih dari 0.";
    } elseif (empty($nama_kelas)) {
        $error_message = "Nama Kelas tidak boleh kosong.";
    } else {
        // Gunakan prepared statement
        $stmt = $conn->prepare("INSERT INTO kelas (id_kelas, nama_kelas) VALUES (?, ?)");
        $stmt->bind_param('is', $id_kelas, $nama_kelas);

        if ($stmt->execute()) {
            $success_message = "Kelas berhasil ditambahkan!";
            // Clear form
            $id_kelas = '';
            $nama_kelas = '';
        } else {
            $error_message = "Gagal menambahkan kelas. " . $stmt->error;
        }
        $stmt->close();
    }
}

// Ambil daftar kelas untuk ditampilkan
$result_kelas = $conn->query("SELECT * FROM kelas ORDER BY id_kelas ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - Sistem Absensi Kelas</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            background-color: #fff;
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 700px;
            width: 100%;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-top: -40px;
            margin-left: -40px;
            width: calc(100% + 80px);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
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

        .header h2 i {
            color: var(--primary-color);
            margin-right: 10px;
        }

        .header h2::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .header p {
            color: #999;
            font-size: 15px;
            margin-top: 20px;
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
            border: 2px solid #e0e0e0;
            padding: 12px 20px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f9f9f9;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
            background-color: #fff;
            outline: none;
        }

        .form-select {
            height: 50px;
            border-radius: 30px;
            border: 2px solid #e0e0e0;
            padding: 12px 20px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f9f9f9;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .form-select:focus {
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
            background-color: #fff;
            outline: none;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 18px;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .icon-input {
            padding-left: 55px;
        }

        .form-group:hover .input-icon {
            color: var(--secondary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .btn {
            border-radius: 30px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            font-size: 16px;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--secondary-color), #1e3c72);
            color: white;
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            color: white;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
            color: white;
        }

        .alert {
            border-radius: var(--border-radius);
            padding: 15px 20px;
            margin-bottom: 25px;
            font-weight: 500;
            border-left: 5px solid;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-danger {
            background-color: #fff5f5;
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        .alert-success {
            background-color: #f0fdf4;
            border-color: var(--success-color);
            color: #16a34a;
        }

        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        .kelas-list {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e0e0e0;
        }

        .kelas-list h4 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kelas-list h4 i {
            color: var(--primary-color);
            font-size: 20px;
        }

        .kelas-item {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .kelas-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .kelas-item-info {
            flex-grow: 1;
        }

        .kelas-item-id {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 16px;
        }

        .kelas-item-name {
            color: var(--dark-color);
            font-weight: 600;
            margin-top: 5px;
        }

        .btn-action {
            background-color: var(--danger-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            background-color: #c0392b;
            transform: scale(1.05);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-link a:hover {
            color: var(--secondary-color);
            transform: translateX(-5px);
        }

        @media (max-width: 600px) {
            .form-container {
                padding: 25px;
            }

            .header h2 {
                font-size: 26px;
            }

            .btn-group {
                grid-template-columns: 1fr;
            }

            .kelas-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .btn-action {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <div class="header">
            <h2><i class="fas fa-book"></i> Tambah Kelas</h2>
            <p>Kelola daftar kelas untuk siswa Anda</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?= htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="kelasForm">
            <div class="form-group">
                <label for="id_kelas" class="form-label">ID Kelas</label>
                <div class="position-relative">
                    <i class="fas fa-hashtag input-icon"></i>
                    <input type="number" name="id_kelas" id="id_kelas" class="form-control icon-input"
                        required placeholder="Masukkan nomor kelas (contoh: 1, 2, 3)"
                        value="<?= isset($_POST['id_kelas']) ? htmlspecialchars($_POST['id_kelas']) : '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                <div class="position-relative">
                    <i class="fas fa-graduation-cap input-icon"></i>
                    <input type="text" name="nama_kelas" id="nama_kelas" class="form-control icon-input"
                        required placeholder="Contoh: XII RPL 1, X IPA 2"
                        value="<?= isset($_POST['nama_kelas']) ? htmlspecialchars($_POST['nama_kelas']) : '' ?>">
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Kelas
                </button>
                <a href="login.php" class="btn btn-secondary" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>

        <?php if ($result_kelas && $result_kelas->num_rows > 0): ?>
            <div class="kelas-list">
                <h4><i class="fas fa-list"></i> Daftar Kelas</h4>
                <?php while ($kelas = $result_kelas->fetch_assoc()): ?>
                    <div class="kelas-item">
                        <div class="kelas-item-info">
                            <div class="kelas-item-id">#<?= htmlspecialchars($kelas['id_kelas']) ?></div>
                            <div class="kelas-item-name"><?= htmlspecialchars($kelas['nama_kelas']) ?></div>
                        </div>
                        <a href="hapus_kelas.php?id=<?= urlencode($kelas['id']) ?>"
                            onclick="return confirm('Yakin ingin menghapus kelas ini?')"
                            class="btn-action">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <div class="back-link">
            <a href="datasiswa.php">
                <i class="fas fa-arrow-left"></i>Kembali ke Data Siswa
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('kelasForm').addEventListener('submit', function(e) {
            const idKelas = document.getElementById('id_kelas').value.trim();
            const namaKelas = document.getElementById('nama_kelas').value.trim();

            if (!idKelas) {
                alert("ID Kelas tidak boleh kosong.");
                e.preventDefault();
            } else if (isNaN(idKelas) || parseInt(idKelas) <= 0) {
                alert("ID Kelas harus berupa angka positif.");
                e.preventDefault();
            } else if (!namaKelas) {
                alert("Nama Kelas tidak boleh kosong.");
                e.preventDefault();
            }
        });
    </script>
</body>

</html>