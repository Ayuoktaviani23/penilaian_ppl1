<?php

require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambahpembeli($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan!');
                document.location.href = 'index.php';
              </script>";
    }
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembeli</title>
</head>
<body>
    <h1>Tambah Pembeli</h1>
    <form action="" method="post">
        <label for="nama_pembeli">Nama Pembeli:</label>
        <input type="text" name="nama_pembeli" id="nama_pembeli" required>
        <br>
        <label for="alamat">Alamat:</label>
        <input type="text" name="alamat" id="alamat" required>
        <br>
        <label for="no_hp">No Telepon:</label>
        <input type="text" name="no_hp" id="no_hp" required>
        <br>
        <button type="submit" name="submit">Tambah</button>
    </form>
</body>
</html>