<?php
require '../functions.php';

if (isset($_POST["submit"])) {
    // Ambil nama gambar dari input text
    $gambar = isset($_POST['gambar_text']) ? $_POST['gambar_text'] : '';
    $_POST['gambar'] = $gambar;

    if (tambahBarang($_POST)) {
        echo "<script>alert('✅ Data barang berhasil ditambahkan!'); document.location.href = 'barang.php';</script>";
    } else {
        echo "<script>alert('❌ Data barang gagal ditambahkan!'); document.location.href = 'barang.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>
<style>
body { font-family: sans-serif; background: #eaf3fc; margin: 0; }
.container { width: 420px; margin: 60px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow:0 6px 18px rgba(0,0,0,0.1);}
h2 { text-align:center; color:#1565c0; margin-bottom:25px;}
form { display:flex; flex-direction:column; gap:15px; }
label { font-weight:bold; }
input { padding:10px; border-radius:8px; border:1px solid #90caf9;}
button { padding:12px; background:#1565c0; color:white; border:none; border-radius:8px; cursor:pointer;}
button:hover { background:#0d47a1;}
.back { display:block; text-align:center; margin-top:15px; text-decoration:none; color:#1565c0;}
</style>
</head>
<body>
<?php include '../navbar.php'; ?>

<div class="container">
  <h2>➕ Tambah Barang</h2>
  <form action="" method="POST">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Nama File Gambar</label>
    <input type="text" name="gambar_text" placeholder="contoh: kopi.jpg" required>

    <button type="submit" name="submit">Tambah Barang</button>
  </form>
  <a href="barang.php" class="back">← Kembali ke Data Barang</a>
</div>
</body>
</html>
