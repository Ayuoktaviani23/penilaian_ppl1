<?php
require '../functions.php';

$barang = tampil("SELECT * FROM barang");
$pembeli = tampil("SELECT * FROM pembeli");

if (isset($_POST['simpan'])) {
    $data = [
        "id_pembeli" => $_POST['id_pembeli'],
        "id_barang"  => $_POST['id_barang'],
        "jml_beli"   => $_POST['jml_beli']
    ];

    $cek = tampil("SELECT stok FROM barang WHERE id_barang = {$data['id_barang']}")[0];
    if ($data['jml_beli'] > $cek['stok']) {
        echo "<script>alert('Stok tidak cukup!');</script>";
    } else {
        if (tambahPembelian($data)) {
            echo "<script>alert('Pembelian berhasil!');document.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan pembelian!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pembelian</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1e40af;
        --success: #10b981;
        --light: #f8fafc;
    }
    
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f8fafc;
        color: #333;
        margin: 0;
        padding: 0px;
    }
    
    .container {
        max-width: 500px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .header {
        text-align: center;
        margin-bottom: 25px;
        color: var(--primary-dark);
    }
    
    .header i {
        font-size: 28px;
        margin-right: 10px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--primary-dark);
    }
    
    select, input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    select:focus, input:focus {
        outline: none;
        border-color: var(--primary);
    }
    
    .btn {
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        margin-top: 10px;
        transition: 0.3s;
    }
    
    .btn-primary {
        background: var(--primary);
        color: white;
    }
    
    .btn-primary:hover {
        background: var(--primary-dark);
    }
    
    .btn-success {
        background: var(--success);
        color: white;
    }
    
    .btn-back {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }
    
    .btn-back:hover {
        text-decoration: underline;
    }
    
    .stock-info {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }
</style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
    <div class="header">
        <h2><i class="fas fa-cart-plus"></i>Tambah Pembelian</h2>
    </div>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Pembeli</label>
            <select name="id_pembeli" required>
                <option value="">-- Pilih Pembeli --</option>
                <?php foreach ($pembeli as $p): ?>
                    <option value="<?= $p['id_pembeli']; ?>">
                        <?= $p['nama_pembeli']; ?> (<?= $p['no_hp']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="button" onclick="window.open('../pembeli/tambah_pembeli.php', '_blank')" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Pembeli Baru
            </button>
        </div>

        <div class="form-group">
            <label>Barang</label>
            <select name="id_barang" id="barangSelect" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($barang as $b): ?>
                    <option value="<?= $b['id_barang']; ?>" data-stock="<?= $b['stok']; ?>">
                        <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="stock-info" id="stockInfo">Pilih barang untuk melihat stok</div>
        </div>

        <div class="form-group">
            <label>Jumlah Beli</label>
            <input type="number" name="jml_beli" min="1" required placeholder="Masukkan jumlah">
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Pembelian
        </button>
    </form>
    
    <a href="index.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Penjualan
    </a>
</div>

<script>
    // Simple stock info display
    document.getElementById('barangSelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const stock = selected.getAttribute('data-stock');
        document.getElementById('stockInfo').textContent = 'Stok tersedia: ' + stock + ' unit';
    });
</script>
</body>
</html>