<?php
session_start();
require "koneksi.php";

// Pastikan user login
if (empty($_SESSION['user_id']) || empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$user_id = intval($_SESSION['user_id']);
$message = '';
$errors = [];

// Ambil data user saat ini
$stmt = $conn->prepare("SELECT id, username FROM user WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: logout.php');
    exit;
}

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new_username = isset($_POST['new_email']) ? trim($_POST['new_email']) : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validasi server-side
    if ($current_password === '') {
        $errors[] = 'Masukkan password saat ini untuk melakukan perubahan.';
    }

    if ($new_username === '') {
        $errors[] = 'Email/username tidak boleh kosong.';
    } elseif (!filter_var($new_username, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    // Cek apakah username baru sudah digunakan
    if (empty($errors) && $new_username !== $user['username']) {
        $check_username = $conn->prepare("SELECT id FROM user WHERE username = ? AND id != ?");
        $check_username->bind_param('si', $new_username, $user_id);
        $check_username->execute();
        if ($check_username->get_result()->num_rows > 0) {
            $errors[] = 'Email/username sudah digunakan oleh akun lain.';
        }
        $check_username->close();
    }

    // Jika pengguna ingin mengubah password
    $change_password = false;
    if ($new_password !== '' || $confirm_password !== '') {
        $change_password = true;
        if (strlen($new_password) < 6) $errors[] = 'Password baru minimal 6 karakter.';
        if ($new_password !== $confirm_password) $errors[] = 'Password baru dan konfirmasi tidak cocok.';
    }

    // Verifikasi current password
    if (empty($errors)) {
        $cur_hashed = md5($current_password);
        $check = $conn->prepare('SELECT id FROM user WHERE id = ? AND password = ?');
        $check->bind_param('is', $user_id, $cur_hashed);
        $check->execute();
        $g = $check->get_result();

        if ($g->num_rows === 0) {
            $errors[] = 'Password saat ini salah.';
        } else {
            // Update username dan/atau password
            if ($change_password) {
                $new_hashed = md5($new_password);
                $upd = $conn->prepare('UPDATE user SET username = ?, password = ? WHERE id = ?');
                $upd->bind_param('ssi', $new_username, $new_hashed, $user_id);
            } else {
                $upd = $conn->prepare('UPDATE user SET username = ? WHERE id = ?');
                $upd->bind_param('si', $new_username, $user_id);
            }

            if ($upd->execute()) {
                $message = 'Profil berhasil diperbarui!';
                $_SESSION['username'] = $new_username;
                $user['username'] = $new_username;
                session_regenerate_id(true);
            } else {
                $errors[] = 'Gagal memperbarui profil. Silakan coba lagi.';
            }
            $upd->close();
        }
        $check->close();
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Admin - Sistem Absensi Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --text-color: #34495e;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --border-radius: 12px;
            --box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .profile-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .back-button:hover {
            transform: translateX(-8px);
            opacity: 0.9;
        }

        .profile-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            align-items: start;
        }

        .profile-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 35px 25px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 48px;
            margin: 0 auto 15px;
            border: 4px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 1;
        }

        .profile-name {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .profile-role {
            font-size: 13px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .profile-body {
            padding: 25px;
        }

        .profile-info {
            margin-bottom: 20px;
        }

        .profile-info:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            color: #95a5a6;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark-color);
            word-break: break-word;
            padding: 10px 12px;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 3px solid var(--primary-color);
        }

        .profile-divider {
            height: 1px;
            background: #e0e0e0;
            margin: 20px 0;
        }

        .edit-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px;
            animation: slideUp 0.6s ease 0.1s backwards;
        }

        .edit-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-title i {
            color: var(--primary-color);
            font-size: 28px;
        }

        .edit-subtitle {
            font-size: 14px;
            color: #95a5a6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--dark-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            background-color: #f9fbff;
        }

        .form-text {
            font-size: 12px;
            color: #95a5a6;
            margin-top: 6px;
        }

        .form-divider {
            border-top: 2px solid #e0e0e0;
            margin: 30px 0;
        }

        .divider-label {
            font-size: 11px;
            font-weight: 700;
            color: #95a5a6;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .password-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .alert {
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-left: 4px solid;
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-success {
            background-color: #f0fdf4;
            border-color: var(--success-color);
            color: #16a34a;
        }

        .alert-success i {
            color: var(--success-color);
        }

        .alert-danger {
            background-color: #fff5f5;
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        .alert-danger i {
            color: var(--danger-color);
        }

        .alert ul {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }

        .alert ul li {
            margin-bottom: 5px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 35px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(52, 152, 219, 0.4);
            color: white;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
            box-shadow: 0 4px 15px rgba(149, 165, 166, 0.3);
            flex: 1;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
            transform: translateY(-2px);
            color: white;
        }

        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }

            .edit-card {
                padding: 25px;
            }

            .password-row {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .back-button {
                margin-bottom: 20px;
            }

            body {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="profile-wrapper">
        <a href="datasiswa.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="profile-container">
            <!-- Profile Card (Kiri) -->
            <div class="profile-card">
                <div class="profile-header">
                    <div class="avatar">
                        <?= strtoupper(substr(htmlspecialchars($user['username']), 0, 2)) ?>
                    </div>
                    <div class="profile-name">Admin</div>
                    <div class="profile-role">Pengelola Sistem</div>
                </div>
                <div class="profile-body">
                    <div class="profile-info">
                        <div class="info-label">Username / Email</div>
                        <div class="info-value"><?= htmlspecialchars($user['username']) ?></div>
                    </div>
                    <div class="profile-divider"></div>
                    <div class="profile-info">
                        <div class="info-label">ID User</div>
                        <div class="info-value">#<?= htmlspecialchars($user['id']) ?></div>
                    </div>
                    <div class="profile-info">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <i class="fas fa-check-circle" style="color: var(--success-color); margin-right: 5px;"></i>
                            Aktif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Card (Kanan) -->
            <div class="edit-card">
                <div class="edit-title">
                    <i class="fas fa-sliders-h"></i> Pengaturan Profil
                </div>
                <div class="edit-subtitle">Ubah informasi akun Anda dengan aman</div>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terjadi Kesalahan:</strong>
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="profileForm" method="POST" novalidate>
                    <input type="hidden" name="update_profile" value="1">

                    <div class="form-group">
                        <label class="form-label">Email (Username)</label>
                        <input type="email" name="new_email" class="form-control" 
                               value="<?= htmlspecialchars($user['username']) ?>" required>
                        <div class="form-text">Email Anda akan digunakan untuk login ke sistem</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password Saat Ini <span style="color: var(--danger-color);">*</span></label>
                        <input type="password" name="current_password" class="form-control" 
                               placeholder="Masukkan password saat ini" required>
                        <div class="form-text">Wajib diisi untuk melakukan perubahan data</div>
                    </div>

                    <div class="form-divider"></div>

                    <div class="divider-label">
                        <i class="fas fa-lock me-2"></i>Ubah Password (Opsional)
                    </div>

                    <p style="font-size: 13px; color: #95a5a6; margin-bottom: 20px;">
                        Kosongkan kedua kolom di bawah jika tidak ingin mengganti password
                    </p>

                    <div class="password-row">
                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" 
                                   placeholder="Min. 6 karakter">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" 
                                   placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="logout.php" class="btn btn-secondary">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            function isValidEmail(e) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);
            }
            var form = document.getElementById('profileForm');
            form && form.addEventListener('submit', function(e) {
                var email = form.querySelector('input[name="new_email"]').value.trim();
                var cur = form.querySelector('input[name="current_password"]').value;
                var np = form.querySelector('input[name="new_password"]').value.trim();
                var cp = form.querySelector('input[name="confirm_password"]').value.trim();

                if (!email) {
                    alert('Email tidak boleh kosong.');
                    e.preventDefault();
                    return;
                }
                if (!isValidEmail(email)) {
                    alert('Format email tidak valid.');
                    e.preventDefault();
                    return;
                }
                if (!cur) {
                    alert('Masukkan password saat ini untuk verifikasi.');
                    e.preventDefault();
                    return;
                }
                if (np || cp) {
                    if (np.length < 6) {
                        alert('Password baru minimal 6 karakter.');
                        e.preventDefault();
                        return;
                    }
                    if (np !== cp) {
                        alert('Password baru dan konfirmasi tidak cocok.');
                        e.preventDefault();
                        return;
                    }
                }
            });
        })();
    </script>
</body>

</html>
