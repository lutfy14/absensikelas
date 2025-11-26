<?php
include 'Koneksi.php';

// Check if an ID is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $query = "DELETE FROM datasiswa WHERE idsiswa = $id";

    // Execute the query
    if ($conn->query($query) === TRUE) {
        echo "Record deleted successfully";
        // Redirect to the attendance history page
        header('Location: datasiswa.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "";
}
?>
