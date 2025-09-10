<?php
require '../functions.php';

// cek id di URL
if (!isset($_GET['id'])) {
    header("Location: pembeli.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data pembeli saja
$detail = tampil("SELECT * FROM pembeli WHERE id_pembeli = $id");

if (!$detail) {
    echo "<script>alert('Data pembeli tidak ditemukan'); window.location='pembeli.php';</script>";
    exit;
}

$data = $detail[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pembeli</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
    .container {
      width: 60%; margin: 30px auto; background: #fff; padding: 25px;
      border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 { text-align: center; color: #1565c0; margin-bottom: 20px; }
    .info { font-size: 16px; line-height: 1.8; }
    .info strong { color: #1565c0; }
    .btn {
      display: inline-block; margin-top: 20px; padding: 10px 18px;
      color: white; border-radius: 6px; text-decoration: none; transition: 0.2s;
    }
    .btn:hover { opacity: 0.9; }
    .btn-back { background: #42a5f5; }
    .btn-edit { background: #ffa726; }
    .btn-delete { background: #e53935; }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>🧑 Detail Pembeli</h2>
  <div class="info">
    <p><strong>ID Pembeli:</strong> <?= $data['id_pembeli']; ?></p>
    <p><strong>Nama Pembeli:</strong> <?= $data['nama_pembeli']; ?></p>
    <p><strong>No HP:</strong> <?= $data['no_hp']; ?></p>
    <p><strong>Alamat:</strong> <?= $data['alamat']; ?></p>
  </div>

  <a href="edit_pembeli.php?id=<?= $data['id_pembeli']; ?>" class="btn btn-edit">✏ Edit</a>
  <a href="hapus_pembeli.php?id=<?= $data['id_pembeli']; ?>" 
     class="btn btn-delete"
     onclick="return confirm('Yakin ingin menghapus data ini?');">🗑 Hapus</a>
  <a href="pembeli.php" class="btn btn-back">⬅ Kembali</a>
</div>

</body>
</html>
