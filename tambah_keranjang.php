<?php
session_start();
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$id_produk = isset($_POST['id_produk']) ? intval($_POST['id_produk']) : 0;
$nama_produk = isset($_POST['nama_produk']) ? trim($_POST['nama_produk']) :
'';
$harga = isset($_POST['harga']) ? intval($_POST['harga']) : 0;
if ($id_produk > 0) {
// Jika session cart belum ada, buat array baru
if (!isset($_SESSION['cart'])) {
$_SESSION['cart'] = [];
}
// Cek apakah produk tersebut sudah ada di keranjang
if (isset($_SESSION['cart'][$id_produk])) {
$_SESSION['cart'][$id_produk]['qty'] += 1; // Jika ada, tambahkan
quantity-nya
} else {
// Jika belum ada, masukkan sebagai item baru
$_SESSION['cart'][$id_produk] = [
'id_produk' => $id_produk,
'nama_produk' => $nama_produk,
'harga' => $harga,
'qty' => 1
];
}
// Hitung total item yang ada di keranjang sekarang untuk
 // dikembalikan ke jQuery
$total_item = 0;
foreach ($_SESSION['cart'] as $item) {
$total_item += $item['qty'];
}
echo json_encode([
'status' => 'success',
'total_item' => $total_item
]);
exit;
}
}
echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
