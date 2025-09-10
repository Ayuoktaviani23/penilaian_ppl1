<?php
require '../functions.php';

if (!isset($_POST['id_barang'])) {
    echo "<script>alert('Barang tidak ditemukan!'); window.history.back();</script>";
    exit;
}

$id_barang = (int)$_POST['id_barang'];
$stok_input = (int)$_POST['stok'];


$barang = tampil("SELECT stok FROM barang WHERE id_barang = $id_barang")[0];

if (!$barang) {
    echo "<script>alert('Barang tidak ditemukan di database!'); window.history.back();</script>";
    exit;
}

if (isset($_POST['tambah'])) {
    $new_stok = $barang['stok'] + $stok_input;
    $query = "UPDATE barang SET stok = $new_stok WHERE id_barang = $id_barang";
    $msg = "Stok berhasil ditambahkan!";
} elseif (isset($_POST['kurangi'])) {
    if ($stok_input > $barang['stok']) {
        echo "<script>alert('Stok tidak cukup untuk dikurangi!'); window.history.back();</script>";
        exit;
    }
    $new_stok = $barang['stok'] - $stok_input;
    $query = "UPDATE barang SET stok = $new_stok WHERE id_barang = $id_barang";
    $msg = "Stok berhasil dikurangi!";
} else {
    echo "<script>alert('Aksi tidak dikenali!'); window.history.back();</script>";
    exit;
}

// jalankan query update
if (mysqli_query($conn, $query)) {
    echo "<script>alert('$msg'); window.location.href='detail_barang.php?id=$id_barang';</script>";
} else {
    echo "<script>alert('Gagal update stok!'); window.history.back();</script>";
}
