<?php
require '../functions.php';

// cek id
if (!isset($_GET['id'])) {
    header("Location: pembeli.php");
    exit;
}
$id = (int)$_GET['id'];

$pembeli = tampil("SELECT * FROM pembeli WHERE id_pembeli = $id");
if (!$pembeli) {
    echo "<script>alert('Data tidak ditemukan'); window.location='pembeli.php';</script>";
    exit;
}
$data = $pembeli[0];

if (isset($_POST['submit'])) {
    if (editPembeli($_POST)) {
        echo "<script>alert('Data berhasil diupdate'); window.location='pembeli.php';</script>";
    } else {
        echo "<script>alert('Gagal update data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pembeli</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #ecf0f1;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 600px;
      margin: 50px auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }
    form label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #34495e;
    }
    form input {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    .btn {
      margin-top: 20px;
      padding: 10px 16px;
      text-decoration: none;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
      cursor: pointer;
      border: none;
    }
    .btn-update {
      background: #2980b9;
      color: white;
    }
    .btn-update:hover {
      background: #1f6391;
    }
    .btn-back {
      background: #27ae60;
      color: white;
      margin-left: 10px;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }
    .btn-back:hover {
      background: #219150;
    }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>Edit Pembeli</h2>
  <form method="post">
    <input type="hidden" name="id_pembeli" value="<?= $data['id_pembeli']; ?>">

    <label for="nama_pembeli">Nama Pembeli</label>
    <input type="text" name="nama_pembeli" id="nama_pembeli" value="<?= $data['nama_pembeli']; ?>" required>

    <label for="alamat">Alamat</label>
    <input type="text" name="alamat" id="alamat" value="<?= $data['alamat']; ?>" required>

    <label for="no_hp">No HP</label>
    <input type="text" name="no_hp" id="no_hp" value="<?= $data['no_hp']; ?>" required>

    <button type="submit" name="submit" class="btn btn-update">💾 Update</button>
    <a href="pembeli.php" class="btn btn-back">← Batal</a>
  </form>
</div>

</body>
</html>
