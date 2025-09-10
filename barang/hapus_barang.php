<?php
require '../functions.php';

// pastikan ada id_barang
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID barang tidak ditemukan!');
            document.location.href = 'barang.php';
          </script>";
    exit;
}

$id_barang = (int)$_GET['id'];

// ambil barang dulu (opsional untuk validasi)
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id_barang");
if (!$barang) {
    echo "<script>
            alert('Barang tidak ditemukan di database!');
            document.location.href = 'barang.php';
          </script>";
    exit;
}

// gunakan function hapusBarang dari functions.php
if (hapusBarang($id_barang)) {
    echo "<script>
            alert('🗑 Barang berhasil dihapus beserta pembelian terkait!');
            document.location.href = 'barang.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Gagal menghapus barang! Silakan coba lagi.');
            document.location.href = 'barang.php';
          </script>";
}
?>
