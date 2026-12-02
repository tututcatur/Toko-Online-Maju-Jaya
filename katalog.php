<?php
session_start();
require_once 'koneksi.php';
// 2. Ambil data produk dari database
$query = "SELECT * FROM produk WHERE stok > 0";
$result = $conn->query($query);
// Hitung total item di keranjang saat ini untuk badge navbar
$total_item_keranjang = 0;
if (isset($_SESSION['cart'])) {
foreach ($_SESSION['cart'] as $item) {
$total_item_keranjang += $item['qty'];
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Produk - Toko Online</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold text-primary" href="#">Maju Jaya
Commerce</a>
<div class="ms-auto d-flex align-items-center">
<span class="text-light me-3 small">Halo, <?=
htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?></span>
<a href="checkout.php" class="btn btn-outline-light positionrelative">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
fill="currentColor" class="bi bi-cart4 me-2" viewBox="0 0 16 16">
<path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89
4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61
3H.5a.5.5 0 0 1-.5-.5zM3.14 5l.5 2H5V5H3.14zM6 5v2h2V5H6zm3 0v2h2V5H9zm3
0v2h1.36l.5-2H12zm1.11 3H12v2h.61l.5-2zM11 8H9v2h2V8zM8 8H6v2h2V8zM5 8H3.89l.5
2H5V8zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm6 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
</svg>
Keranjang
<span class="position-absolute top-0 start-100 translate-middle
badge rounded-pill bg-danger" id="badge-keranjang">
<?= $total_item_keranjang ?>
</span>
</a>
<a href="logout.php" class="btn btn-danger ms-3">Logout</a>
</div>
</div>
</nav>
<div class="container my-5">
<h2 class="mb-4 text-center fw-bold">Katalog Produk Kami</h2>
<hr class="mb-5">
<div class="row row-cols-1 row-cols-md-3 g-4">
<?php if ($result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>
<?php
$gambar = 'upload/default.jpg';

if(stripos($row['nama_produk'],'Kaos') !== false){
    $gambar = 'upload/kaos.jpg';
}
elseif(stripos($row['nama_produk'],'Topi') !== false){
    $gambar = 'upload/topi.jpg';
}
elseif(stripos($row['nama_produk'],'Sepatu') !== false){
    $gambar = 'upload/sepatu.jpg';
}
elseif(stripos($row['nama_produk'],'Laptop') !== false){
    $gambar = 'upload/ASUS.jpg';
}
elseif(stripos($row['nama_produk'],'Mouse') !== false){
    $gambar = 'upload/mouse.jpg';
}
elseif(stripos($row['nama_produk'],'Keyboard') !== false){
    $gambar = 'upload/Keyboard.jpg';
}
elseif(stripos($row['nama_produk'],'Headset') !== false){
    $gambar = 'upload/headset.jpg';
}
elseif(stripos($row['nama_produk'],'Monitor') !== false){
    $gambar = 'upload/Samsung.jpg';
}
?>
<div class="col">
<div class="card h-100 shadow-sm border-0 transition-card">
<img src="<?= $gambar ?>"
     class="card-img-top"
     style="height:220px; object-fit:cover;"
     alt="<?= htmlspecialchars($row['nama_produk']) ?>">
<div class="card-body d-flex flex-column">
<h5 class="card-title fw-bold text-dark mb-1"><?=
htmlspecialchars($row['nama_produk']) ?></h5>
<p class="card-text text-muted small mb-3">Sisa Stok:
<span class="badge bg-secondary"><?= $row['stok'] ?> pcs</span></p>
<div class="mt-auto d-flex justify-content-between
align-items-center">
<span class="fs-5 fw-bold text-danger">Rp <?=
number_format($row['harga'], 0, ',', '.') ?></span>
<button class="btn btn-primary btn-sm btn-beli"
data-id="<?= $row['id_produk'] ?>"
data-nama="<?=
htmlspecialchars($row['nama_produk']) ?>"
data-harga="<?= $row['harga'] ?>">
+ Keranjang
</button>
</div>
</div>
</div>
</div>
<?php endwhile; ?>
<?php else: ?>
<div class="col-12 text-center py-5">
<p class="text-muted fs-5">Maaf, produk tidak tersedia atau sedang
habis.</p>
</div>
<?php endif; ?>
</div>
</div>
<script>
$(document).ready(function() {
// Event Handler saat tombol "+ Keranjang" diklik
$('.btn-beli').on('click', function() {
let btn = $(this);
let id_produk = btn.data('id');
let nama_produk = btn.data('nama');
let harga = btn.data('harga');
// Nonaktifkan tombol sementara agar tidak double klik ekstrim
btn.attr('disabled', true).text('Menambahkan...');
// Kirim data ke backend handler menggunakan AJAX
$.ajax({
url: 'tambah_keranjang.php',
type: 'POST',
data: {
id_produk: id_produk,
nama_produk: nama_produk,
harga: harga
},
dataType: 'json',
success: function(response) {
if(response.status === 'success') {
// Update jumlah badge secara asinkronus tanpa reload halaman
$('#badge-keranjang').text(response.total_item);
alert(nama_produk + ' berhasil ditambahkan ke keranjang!');
} else {
alert('Gagal menambahkan produk.');
}
},
error: function() {
alert('Terjadi kesalahan jaringan.');
},
complete: function() {
// Kembalikan status tombol asli
btn.attr('disabled', false).text('+ Keranjang');
}
});
});
});
</script>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
></script>
</body>
</html>
<?php $conn->close(); ?>
