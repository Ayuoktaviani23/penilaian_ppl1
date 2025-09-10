<?php
require '../functions.php';

if (!isset($_GET['id'])) {
    header("Location: pembeli.php");
    exit;
}

$id = (int)$_GET['id'];

if (hapusPembeli($id)) {
    echo "<script>alert('Data berhasil dihapus'); window.location='pembeli.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='pembeli.php';</script>";
}
?>
