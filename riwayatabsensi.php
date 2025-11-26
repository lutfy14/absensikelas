<?php

include 'Koneksi.php';

$query = "SELECT * FROM kehadiran ORDER BY tanggal DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kehadiran Siswa</title>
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
        
        .container {
            margin-top: 40px;
        }
        
        .table-container {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .table thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .badge-hadir {
            background-color: var(--success-color);
        }
        
        .badge-izin {
            background-color: var(--primary-color);
        }
        
        .badge-sakit {
            background-color: var(--warning-color);
        }
        
        .badge-alfa {
            background-color: var(--danger-color);
        }
        
        .btn {
            border: none;
            font-weight: 500;
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-success {
            background-color: var(--success-color);
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        .btn-danger {
            background-color: var(--danger-color);
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <h2><i class="fas fa-history me-2"></i>Riwayat Kehadiran Siswa</h2>
        <p>Catatan lengkap kehadiran siswa</p>
    </div>

    
    <div class="table-container">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th><i class="fas fa-hashtag me-1"></i>No</th>
                <th><i class="fas fa-user me-1"></i>Nama</th>
                <th><i class="fas fa-graduation-cap me-1"></i>Kelas</th>
                <th><i class="fas fa-calendar-alt me-1"></i>Tanggal</th>
                <th><i class="fas fa-info-circle me-1"></i>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                
                $statusClass = '';
                $statusIcon = '';
                
                switch($row['status']) {
                    case 'Hadir':
                        $statusClass = 'badge-hadir';
                        $statusIcon = 'fas fa-check-circle';
                        break;
                    case 'Izin':
                        $statusClass = 'badge-izin';
                        $statusIcon = 'fas fa-clipboard-check';
                        break;
                    case 'Sakit':
                        $statusClass = 'badge-sakit';
                        $statusIcon = 'fas fa-procedures';
                        break;
                    case 'Alfa':
                        $statusClass = 'badge-alfa';
                        $statusIcon = 'fas fa-times-circle';
                        break;
                    default:
                        $statusClass = '';
                        $statusIcon = 'fas fa-question-circle';
                }
                
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td><strong>" . $row['nama'] . "</strong></td>";
                echo "<td><span class='badge bg-primary'>" . $row['kelas'] . "</span></td>";
                echo "<td>" . $row['tanggal'] . "</td>";
                echo "<td><span class='badge " . $statusClass . "'><i class='" . $statusIcon . " me-1'></i>" . $row['status'] . "</span></td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4 mb-5">
        
        <a href="login.php" class="btn btn-danger me-2 px-4 py-2"><i class="fas fa-home me-1"></i>Kembali</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
