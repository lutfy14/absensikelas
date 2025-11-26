<?php
session_start();
include 'koneksi.php';

// Pastikan user login
if (empty($_SESSION['user_id']) || empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Gunakan prepared statement
    $stmt = $conn->prepare("DELETE FROM kelas WHERE id = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        header('Location: tambahkelas.php?deleted=1');
        exit;
    } else {
        header('Location: tambahkelas.php?error=1');
        exit;
    }
    $stmt->close();
} else {
    header('Location: tambahkelas.php');
    exit;
}
