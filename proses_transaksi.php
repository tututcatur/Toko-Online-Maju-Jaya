<?php
session_start();
header('Content-Type: application/json');

// 1. Koneksi Database
$host = "localhost";
$user = "root";
$pass = "tutut";
$port = 3306; 
$db   = "db_toko_online";

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal terhubung ke database: ' . $conn->connect_error
    ]);
    exit();
}

// 2. Validasi Keranjang & Data Input
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Keranjang belanja Anda kosong!'
    ]);
    exit();
}

if (!isset($_POST['nama_pelanggan']) || !isset($_POST['alamat_pengiriman'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data nama atau alamat tidak lengkap!'
    ]);
    exit();
}

$nama_pelanggan   = $conn->real_escape_string($_POST['nama_pelanggan']);
$alamat_pengiriman = $conn->real_escape_string($_POST['alamat_pengiriman']);

// 3. Hitung Total Bayar dari Session
$total_belanja = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_belanja += ($item['harga'] * $item['qty']);
}
$ongkir = 15000;
$total_bayar = $total_belanja + $ongkir;
// Gunakan Transaction agar jika salah satu insert gagal, data tidak rusak di DB
$conn->begin_transaction();

try {
    // 4. Simpan ke Tabel `transaksi` (Header)
    $query_transaksi = "INSERT INTO transaksi (nama_pelanggan, alamat_pengiriman, total_bayar, ongkir) 
                        VALUES ('$nama_pelanggan', '$alamat_pengiriman', '$total_bayar', '$ongkir')";
    $conn->query($query_transaksi);
    
    // Ambil ID Transaksi yang baru saja terbuat
    $id_transaksi_baru = $conn->insert_id;

    // 5. Simpan ke Tabel `transaksi_detail` & Kurangi Stok Produk
    foreach ($_SESSION['cart'] as $id_produk => $item) {
        $harga_satuan = $item['harga'];
        $jumlah       = $item['qty'];

        // Insert Item Detail
    $query_detail = "INSERT INTO transaksi_detail (id_transaksi, id_produk, harga_satuan, jumlah) 
                     VALUES ($id_transaksi_baru, $id_produk, $harga_satuan, $jumlah)";
    $conn->query($query_detail);

        // Potong Stok Produk di database
        $query_update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = $id_produk";
        $conn->query($query_update_stok);
    }

    // Jika semua proses query di atas sukses, terapkan ke database
    $conn->commit();

    // 6. Kosongkan Keranjang Belanja setelah sukses beli
    unset($_SESSION['cart']);

    // Kirim respons balik ke AJAX checkout.php
    echo json_encode([
        'status' => 'success',
        'message' => 'Transaksi berhasil diproses!',
        'id_transaksi' => $id_transaksi_baru
    ]);

} catch (Exception $e) {
    // Jika ada yang gagal/error di tengah jalan, batalkan semua perubahan
    $conn->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan database: ' . $e->getMessage()
    ]);
}

$conn->close();
exit();