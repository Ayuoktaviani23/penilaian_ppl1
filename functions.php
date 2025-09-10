<?php
$conn = mysqli_connect("localhost", "root", "", "ayuoop");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function tampil($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function tambahBarang($data){
    global $conn;
    $nama_barang = mysqli_real_escape_string($conn, $data["nama_barang"]);
    $stok = (int)$data["stok"];
    $harga = (int)$data["harga"];
    $gambar = mysqli_real_escape_string($conn, $data["gambar"]);
    $query = "INSERT INTO barang (nama_barang, stok, harga, gambar) 
              VALUES ('$nama_barang', $stok, $harga, '$gambar')";
    return mysqli_query($conn, $query);
}

function editBarang($data){
    global $conn;
    $id_barang = (int)$data["id_barang"];
    $nama_barang = mysqli_real_escape_string($conn, $data["nama_barang"]);
    $stok = (int)$data["stok"];
    $harga = (int)$data["harga"];
    $gambar = mysqli_real_escape_string($conn, $data["gambar"]);
    $query = "UPDATE barang SET 
                nama_barang = '$nama_barang',
                stok = $stok,
                harga = $harga,
                gambar = '$gambar'
              WHERE id_barang = $id_barang";
    return mysqli_query($conn, $query);
}

function hapusBarang($id_barang){
    global $conn;
    $id_barang = (int)$id_barang;
    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "DELETE FROM pembelian WHERE id_barang = $id_barang");
        $hapus_barang = mysqli_query($conn, "DELETE FROM barang WHERE id_barang = $id_barang");
        if (!$hapus_barang) throw new Exception(mysqli_error($conn));
        mysqli_commit($conn);
        return true;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}

function tambahPembeli($data){
    global $conn;
    $nama_pembeli = mysqli_real_escape_string($conn, $data["nama_pembeli"]);
    $alamat = mysqli_real_escape_string($conn, $data["alamat"]);
    $no_hp = mysqli_real_escape_string($conn, $data["no_hp"]);
    $query = "INSERT INTO pembeli (nama_pembeli, alamat, no_hp) 
              VALUES ('$nama_pembeli', '$alamat', '$no_hp')";
    return mysqli_query($conn, $query);
}

function editPembeli($data){
    global $conn;
    $id_pembeli = (int)$data["id_pembeli"];
    $nama_pembeli = mysqli_real_escape_string($conn, $data["nama_pembeli"]);
    $alamat = mysqli_real_escape_string($conn, $data["alamat"]);
    $no_hp = mysqli_real_escape_string($conn, $data["no_hp"]);
    $query = "UPDATE pembeli SET 
                nama_pembeli = '$nama_pembeli',
                alamat = '$alamat',
                no_hp = '$no_hp'
              WHERE id_pembeli = $id_pembeli";
    return mysqli_query($conn, $query);
}

function hapusPembeli($id){
    global $conn;
    $id = (int)$id;
    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "DELETE FROM pembelian WHERE id_pembeli = $id");
        $hapus = mysqli_query($conn, "DELETE FROM pembeli WHERE id_pembeli = $id");
        if (!$hapus) throw new Exception(mysqli_error($conn));
        mysqli_commit($conn);
        return true;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        return false;
    }
}

function tambahPembelian($data){
    global $conn;
    $id_pembeli = (int)$data["id_pembeli"];
    $id_barang = (int)$data["id_barang"];
    $jml_beli  = (int)$data["jml_beli"];
    $result = mysqli_query($conn, "SELECT harga FROM barang WHERE id_barang = $id_barang");
    if (!$result || mysqli_num_rows($result) == 0) return false;
    $row = mysqli_fetch_assoc($result);
    $harga = $row["harga"];
    $total_harga = $jml_beli * $harga;
    $query = "INSERT INTO pembelian (id_pembeli, id_barang, jml_beli, total_harga, tgl_pembelian) 
              VALUES ($id_pembeli, $id_barang, $jml_beli, $total_harga, NOW())";
    return mysqli_query($conn, $query);
}

function hapusPembelian($id){
    global $conn;
    $id = (int)$id;
    $query = "DELETE FROM pembelian WHERE id_pembelian = $id";
    return mysqli_query($conn, $query);
}

function tambahRestok($id_barang, $jumlah, $keterangan="") {
    global $conn;
    $id_barang = (int)$id_barang;
    $jumlah = (int)$jumlah;
    $keterangan = mysqli_real_escape_string($conn, $keterangan);
    $query = "INSERT INTO log_restok (id_barang, jumlah, keterangan, tgl_restok) 
              VALUES ($id_barang, $jumlah, '$keterangan', NOW())";
    return mysqli_query($conn, $query);
}
?>
