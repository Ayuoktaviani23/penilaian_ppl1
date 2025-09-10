<?php
require '../functions.php';

// cek apakah ada id
if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Barang tidak ditemukan!');
            document.location.href = 'barang.php';
        </script>
    ";
    exit;
}

$id = $_GET['id'];

// ambil data barang
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id");

if (!$barang) {
    echo "
        <script>
            alert('Barang tidak ditemukan di database!');
            document.location.href = 'barang.php';
        </script>
    ";
    exit;
}

$barang = $barang[0];

if (isset($_POST['update'])) {
    $nama_barang = htmlspecialchars($_POST['nama_barang']);
    $harga = (int)$_POST['harga'];
    $gambar = htmlspecialchars($_POST['gambar']);

    // hitung selisih stok (stok baru - stok lama)
    $stok_input = (int)$_POST['stok'];
    $stok_lama = (int)$barang['stok'];
    $selisih_stok = $stok_input - $stok_lama;

    // update stok: stok lama + selisih
    $query = "UPDATE barang 
              SET nama_barang = '$nama_barang', 
                  stok = stok + ($selisih_stok), 
                  harga = $harga, 
                  gambar = '$gambar'
              WHERE id_barang = $id";

    if (mysqli_query($conn, $query)) {
        echo "
            <script>
                alert('Data barang berhasil diupdate!');
                document.location.href = 'detail_barang.php?id=$id';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Gagal mengupdate barang!');
                document.location.href = 'edit_barang.php?id=$id';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Barang</title>
  <style>
    body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: #ecf0f1; margin: 0; padding: 0; }
    .container { width: 600px; margin: 50px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; }
    form label { display: block; margin-top: 15px; font-weight: bold; color: #34495e; }
    form input { width: 100%; padding: 10px; margin-top: 8px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; }
    .btn { margin-top: 20px; padding: 10px 16px; text-decoration: none; border-radius: 8px; font-size: 14px; transition: 0.3s; cursor: pointer; border: none; }
    .btn-update { background: #2980b9; color: white; }
    .btn-update:hover { background: #1f6391; }
    .btn-back { background: #27ae60; color: white; margin-left: 10px; }
    .btn-back:hover { background: #219150; }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>Edit Barang</h2>
  <form action="" method="POST">
    <label for="nama_barang">Nama Barang</label>
    <input type="text" name="nama_barang" id="nama_barang" value="<?= $barang['nama_barang']; ?>" required>

    <label for="stok">Stok (<?= $barang['stok']; ?>)</label>
    <input type="number" name="stok" id="stok" value="<?= $barang['stok']; ?>" required>

    <label for="harga">Harga</label>
    <input type="number" name="harga" id="harga" value="<?= $barang['harga']; ?>" required>

    <label for="gambar">Gambar (nama file)</label>
    <input type="text" name="gambar" id="gambar" value="<?= $barang['gambar']; ?>">

    <button type="submit" name="update" class="btn btn-update">💾 Update</button>
    <a href="detail_barang.php?id=<?= $barang['id_barang']; ?>" class="btn btn-back">← Batal</a>
  </form>
</div>

</body>
</html>
