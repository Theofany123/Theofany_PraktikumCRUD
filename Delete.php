<?php
include 'conn.php';

if (!isset($_GET['id'])) {
    die("Error: ID tidak ditemukan.");
}

$id = intval($_GET['id']); 
$sql = "DELETE FROM datamhs WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: tampilan.php"); 
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
