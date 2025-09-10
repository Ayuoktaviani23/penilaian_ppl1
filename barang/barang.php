<?php
session_start();
require '../functions.php'; 

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login/");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang</title>
  <style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1e40af;
        --secondary: #3b82f6;
        --light: #f0f7ff;
        --accent: #ffd700;
        --text: #1e293b;
        --border: #dbeafe;
    }
    body { 
        background: #f8fafc; 
        color: var(--text); 
        font-family: "Segoe UI", sans-serif; 
        margin: 0;
        padding: 0;
    }
    .container { 
        max-width: 1400px; 
        margin: 30px auto; 
        padding: 0 20px; 
    }
    .card { 
        background: white; 
        border-radius: 16px; 
        overflow: hidden; 
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08); 
    }
    .card-header { 
        background: linear-gradient(135deg, var(--primary), var(--primary-dark)); 
        color: white; 
        padding: 20px 30px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        flex-wrap: wrap; 
        gap: 15px; 
    }
    .page-title { 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        font-size: 24px; 
        font-weight: 600; 
    }
    .header-actions { 
        display: flex; 
        gap: 15px; 
        align-items: center; 
    }
    .search-container { 
        position: relative; 
    }
    .search-input { 
        padding: 12px 45px 12px 15px; 
        border: none; 
        border-radius: 10px; 
        width: 280px; 
        font-size: 15px; 
        background: rgba(255, 255, 255, 0.9); 
        transition: all 0.3s ease; 
    }
    .search-input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
    }
    .search-button { 
        position: absolute; 
        right: 10px; 
        top: 50%; 
        transform: translateY(-50%); 
        background: none; 
        border: none; 
        color: var(--primary); 
        cursor: pointer; 
        font-size: 18px; 
    }
    .btn-primary { 
        background: var(--accent); 
        color: var(--text); 
        padding: 12px 20px; 
        border-radius: 10px; 
        text-decoration: none; 
        font-weight: 600; 
        display: flex; 
        align-items: center; 
        gap: 8px; 
        transition: all 0.2s ease;
    }
    .btn-primary:hover {
        background: #facc15;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
    }
    .card-body { 
        padding: 25px; 
        overflow-x: auto; 
    }
    .data-table { 
        width: 100%; 
        border-collapse: collapse; 
    }
    .data-table th { 
        background: #eff6ff; 
        padding: 16px; 
        text-align: left; 
        font-weight: 600; 
        color: var(--primary-dark); 
        border-bottom: 2px solid var(--border); 
        font-size: 14px; 
        text-transform: uppercase; 
    }
    .data-table td { 
        padding: 14px 16px; 
        border-bottom: 1px solid var(--border); 
        font-size: 14px; 
    }
    .text-center { 
        text-align: center; 
    }
    .badge-success { 
        background: #dcfce7; 
        color: #166534; 
        padding: 6px 12px; 
        border-radius: 20px; 
        font-size: 12px; 
        font-weight: 600; 
    }
    .price { 
        font-weight: 700; 
        color: var(--primary); 
    }
    .empty-state { 
        text-align: center; 
        padding: 40px; 
        color: #64748b; 
    }
    .product-image {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid var(--border);
    }
    .action-btn {
        background: var(--secondary);
        color: white;
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .action-btn:hover {
        background: var(--primary);
        transform: translateY(-2px);
    }
    .stok-info {
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-block;
    }
    .stok-high {
        background: #dcfce7;
        color: #166534;
    }
    .stok-low {
        background: #fef3c7;
        color: #92400e;
    }
    .stok-empty {
        background: #fee2e2;
        color: #b91c1c;
    }
  </style>
</head>
<body>


<?php include '../navbar.php'; ?>

<div class="container">
  <div class="card">
    <div class="card-header">
      <div class="page-title">
        <span>📦 Data Barang</span>
      </div>
      
      <div class="header-actions">
        <!-- Form Search -->
        <form method="GET" action="" class="search-container">
          <input type="text" name="cari" class="search-input" placeholder="Cari barang..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
          <button type="submit" class="search-button">🔍</button>
        </form>

        <!-- Tombol Tambah -->
        <a href="tambah_barang.php" class="btn-primary">
          <span>+</span> Tambah Barang
        </a>
      </div>
    </div>

    <div class="card-body">
      <?php
      if (isset($_GET['cari']) && $_GET['cari'] != '') {
          $cari = $_GET['cari'];
          $barang = tampil("SELECT * FROM barang WHERE nama_barang LIKE '%$cari%'");
      } else {
          $barang = tampil("SELECT * FROM barang");
      }
      ?>

      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(count($barang) > 0): ?>
            <?php foreach ($barang as $row): 
              // Determine stock status
              $stok_class = '';
              if ($row['stok'] == 0) {
                  $stok_class = 'stok-empty';
              } elseif ($row['stok'] < 10) {
                  $stok_class = 'stok-low';
              } else {
                  $stok_class = 'stok-high';
              }
            ?>
            <tr>
              <td><?= $row['id_barang']; ?></td>
              <td><?= $row['nama_barang']; ?></td>
              <td>
                <span class="stok-info <?= $stok_class ?>">
                  <?= $row['stok']; ?>
                </span>
              </td>
              <td class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
              <td>
                <img src="../uploads/<?= $row['gambar']; ?>" alt="<?= $row['nama_barang']; ?>" class="product-image">
              </td>
              <td>
                <a href="detail_barang.php?id=<?= $row['id_barang']; ?>" class="action-btn">
                  <span>Detail</span>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="empty-state">
                ❌ Tidak ada data barang
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>