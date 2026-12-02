<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
header("Location: login.php");
exit;
}
// Ambil data profil user untuk default pengiriman
$id_user = $_SESSION['id_user'];
$stmt_user = $conn->prepare("SELECT nama_lengkap, alamat FROM user WHERE id =
?");
$stmt_user->bind_param("i", $id_user);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$user_info = $res_user->fetch_assoc();
$stmt_user->close();
// Ambil data dari session keranjang belanja. Jika kosong, inisialisasi
sebagai array kosong.
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_belanja = 0;
foreach ($cart as $item) {
$total_belanja += ($item['harga'] * $item['qty']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Toko Online</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
<div class="container">
<a class="navbar-brand fw-bold" href="katalog.php">← Kembali ke
Katalog</a>
<div class="ms-auto d-flex align-items-center">
<span class="text-light me-3 small">Halo, <?=
htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
<a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
</div>
</div>
</nav>
<div class="container my-5">
<div class="row">
<div class="col-md-7">
<div class="card shadow-sm border-0 p-4 mb-4">
<h4 class="mb-3 text-primary fw-bold">Informasi
Pengiriman</h4>
<?php if (empty($cart)): ?>
<div class="alert alert-warning" role="alert">
Keranjang belanja Anda kosong. Silakan pilih produk
terlebih dahulu di katalog.
</div>
<?php else: ?>
<form id="form-transaksi">
<div class="mb-3">
<label for="nama" class="form-label fwsemibold">Nama Lengkap Penerima</label>
<input type="text" class="form-control" id="nama"
name="nama" required placeholder="Masukkan nama lengkap" value="<?=
htmlspecialchars($user_info['nama_lengkap'] ?? '') ?>">
</div>
<div class="mb-3">
<label for="alamat" class="form-label fwsemibold">Alamat Lengkap Tujuan</label>
<textarea class="form-control" id="alamat"
name="alamat" rows="4" required placeholder="Nama jalan, nomor rumah, RT/RW,
Kecamatan, Kota/Kabupaten"><?= htmlspecialchars($user_info['alamat'] ?? '')
?></textarea>
</div>
<button type="submit" class="btn btn-success btn-lg w100 mt-3" id="btn-proses">
<span class="spinner-border spinner-border-sm dnone" id="loading" role="status" aria-hidden="true"></span>
Konfirmasi & Bayar Sekarang
</button>
</form>
<?php endif; ?>
</div>
</div>
<div class="col-md-5">
<div class="card shadow-sm border-0 p-4">
<h4 class="mb-3 text-secondary fw-bold">Ringkasan Belanja</h4>
<ul class="list-group list-group-flush mb-3" id="daftar-item">
<?php if (empty($cart)): ?>
<li class="list-group-item text-center text-muted bgtransparent py-4">Tidak ada item</li>
<?php else: ?>
<?php foreach ($cart as $item): ?>
<li class="list-group-item d-flex justify-contentbetween align-items-start px-0 bg-transparent">
<div class="ms-2 me-auto">
<div class="fw-bold text-dark"><?=
htmlspecialchars($item['nama_produk']) ?></div>
<small class="text-muted"><?= $item['qty']
?> x Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
</div>
<span class="badge bg-primary rounded-pill">
Rp <?= number_format($item['harga'] *
$item['qty'], 0, ',', '.') ?>
</span>
</li>
<?php endforeach; ?>
<?php endif; ?>
</ul>
<hr>
<div class="d-flex justify-content-between align-items-center
fw-bold fs-5">
<span>Total Pembayaran:</span>
<span class="text-danger" id="total-harga">Rp <?=
number_format($total_belanja, 0, ',', '.') ?></span>
</div>
</div>
</div>
</div>
</div>
<script>
$(document).ready(function() {
$('#form-transaksi').on('submit', function(e) {
e.preventDefault();
let nama = $('#nama').val().trim();
let alamat = $('#alamat').val().trim();
if(nama === "" || alamat === "") {
alert('Mohon isi semua data pengiriman!');
return false;
}
// Efek loading animasi tombol Bootstrap
$('#btn-proses').attr('disabled', true);
$('#loading').removeClass('d-none');
// Kirim data menggunakan AJAX ke backend
$.ajax({
url: 'proses_transaksi.php',
type: 'POST',
data: {
nama_pelanggan: nama,
alamat_pengiriman: alamat
},
dataType: 'json',
success: function(response) {
if(response.status === 'success') {
alert(response.message);
// Arahkan mahasiswa ke halaman sukses membawa ID invoice
baru
window.location.href = 'sukses.php?invoice=' +
response.id_transaksi;
} else {
alert('Gagal: ' + response.message);
$('#btn-proses').attr('disabled', false);
$('#loading').addClass('d-none');
}
},
error: function() {
alert('Terjadi kesalahan sistem saat memproses transaksi.');
$('#btn-proses').attr('disabled', false);
$('#loading').addClass('d-none');
}
});
});
});
</script>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min
.js"></script>
</body>
</html>
