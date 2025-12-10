<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM barang WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: kelola_barang_admin.php");
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>