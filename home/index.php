<?php session_start();
require '../functions.php'; 

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login/");
    exit;
}
// ambil keyword search
$keyword = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($keyword != '') {
    $penjualan = tampil("
        SELECT pembelian.id_pembelian, pembeli.nama_pembeli, pembeli.no_hp, pembeli.alamat,
               barang.nama_barang, barang.stok, pembelian.jml_beli, pembelian.total_harga, pembelian.tgl_pembelian
        FROM pembelian
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang ON pembelian.id_barang = barang.id_barang
        WHERE pembeli.nama_pembeli LIKE '%$keyword%'
           OR barang.nama_barang LIKE '%$keyword%'
           OR pembelian.id_pembelian LIKE '%$keyword%'
        ORDER BY pembelian.tgl_pembelian DESC
    ");
} else {
    $penjualan = tampil("
        SELECT pembelian.id_pembelian, pembeli.nama_pembeli, pembeli.no_hp, pembeli.alamat,
               barang.nama_barang, barang.stok, pembelian.jml_beli, pembelian.total_harga, pembelian.tgl_pembelian
        FROM pembelian
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang ON pembelian.id_barang = barang.id_barang
        ORDER BY pembelian.tgl_pembelian DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Penjualan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* ambil CSS dari versi pertama (yang modern) */
    :root {
        --primary: #2563eb;
        --primary-dark: #1e40af;
        --secondary: #3b82f6;
        --light: #f0f7ff;
        --accent: #ffd700;
        --text: #1e293b;
        --border: #dbeafe;
    }
    body { background: #f8fafc; color: var(--text); font-family: "Segoe UI", sans-serif; }
    .container { max-width: 1400px; margin: 30px auto; padding: 0 20px; }
    .card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08); }
    .card-header { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
    .page-title { display: flex; align-items: center; gap: 12px; font-size: 24px; font-weight: 600; }
    .header-actions { display: flex; gap: 15px; align-items: center; }
    .search-container { position: relative; }
    .search-input { padding: 12px 45px 12px 15px; border: none; border-radius: 10px; width: 280px; font-size: 15px; background: rgba(255, 255, 255, 0.9); transition: all 0.3s ease; }
    .search-button { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--primary); cursor: pointer; font-size: 18px; }
    .btn-primary { background: var(--accent); color: var(--text); padding: 12px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px; }
    .card-body { padding: 25px; overflow-x: auto; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th { background: #eff6ff; padding: 16px; text-align: left; font-weight: 600; color: var(--primary-dark); border-bottom: 2px solid var(--border); font-size: 14px; text-transform: uppercase; }
    .data-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 14px; }
    .text-center { text-align: center; }
    .badge-success { background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .price { font-weight: 700; color: var(--primary); }
    .empty-state { text-align: center; padding: 40px; color: #64748b; }
</style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div class="page-title">
                <i class="fas fa-receipt"></i>
                <span>Data Penjualan</span>
            </div>
            <div class="header-actions">
                <form method="GET" action="" class="search-container">
                    <input type="text" name="cari" class="search-input" placeholder="Cari penjualan..." value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
                </form>
                <a href="tambah_penjualan.php" class="btn-primary"><i class="fas fa-plus"></i> Tambah Penjualan</a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pembeli</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Barang</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($penjualan) > 0): ?>
                        <?php foreach($penjualan as $row): ?>
                        <tr>
                            <td>#<?= $row['id_pembelian'] ?></td>
                            <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                            <td><?= htmlspecialchars($row['no_hp']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td class="text-center"><span class="badge-success"><?= $row['stok'] ?></span></td>
                            <td class="text-center"><?= $row['jml_beli'] ?></td>
                            <td class="price">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tgl_pembelian'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9"><div class="empty-state"><i class="fas fa-inbox"></i><p>❌ Tidak ada data penjualan</p></div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
