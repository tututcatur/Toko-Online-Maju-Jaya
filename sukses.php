<?php
session_start();
require_once 'koneksi.php';
// 2. Ambil ID Transaksi dari URL (Validasi parameter)
$id_transaksi = isset($_GET['invoice']) ? intval($_GET['invoice']) : 0;
if ($id_transaksi <= 0) {
die("<h3>Invoice tidak valid atau tidak ditemukan.</h3>");
}
// 3. Ambil data utama transaksi (Header)
$query_transaksi = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi =
?");
$query_transaksi->bind_param("i", $id_transaksi);
$query_transaksi->execute();
$result_transaksi = $query_transaksi->get_result();
if ($result_transaksi->num_rows === 0) {
die("<h3>Data transaksi tidak ditemukan di database.</h3>");
}
$transaksi = $result_transaksi->fetch_assoc();
$query_transaksi->close();
// 4. Ambil data detail item yang dibeli (Detail)
// Catatan: Pada aplikasi nyata, Anda bisa menambahkan JOIN ke tabel produk jika
ingin mengambil nama produk dari database.
// Di sini kita asumsikan data produk sudah tersimpan atau disimulasikan sesuai
langkah praktikum sebelumnya.
$query_detail = $conn->prepare("SELECT * FROM transaksi_detail WHERE id_transaksi
= ?");
$query_detail->bind_param("i", $id_transaksi);
$query_detail->execute();
$result_detail = $query_detail->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice #<?= $transaksi['id_transaksi'] ?> - Toko Online</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
<style>
/* Mengatur tampilan khusus saat dicetak (Print Mode) */
@media print {
.no-print {
display: none !important;
}
.card {
border: none !important;
box-shadow: none !important;
}
body {
background-color: #fff !important;
}
}
</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm no-print mb-4">
<div class="container">
<a class="navbar-brand fw-bold" href="katalog.php">Maju Jaya Commerce</a>
<div class="ms-auto d-flex align-items-center">
<span class="text-light me-3 small">Halo, <?=
htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?></span>
<a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
</div>
</div>
</nav>
<div class="container my-5">
<div class="alert alert-success alert-dismissible fade show d-flex alignitems-center no-print mb-4" role="alert">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
fill="currentColor" class="bi bi-check-circle-fill me-3" viewBox="0 0 16 16">
<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-
1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0
1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
</svg>
<div>
<strong>Pembayaran Berhasil!</strong> Terima kasih telah berbelanja.
Transaksi Anda telah aman disimpan.
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" arialabel="Close"></button>
</div>
<div class="card shadow-sm border-0 p-5">
<div class="row mb-4">
<div class="col-sm-6">
<h2 class="text-primary fw-bold">Maju Jaya Commerce</h2>
<p class="text-muted">Jl. Teknokrat No. 45, Komplek
Edukasi<br>Yogyakarta, Indonesia</p>
</div>
<div class="col-sm-6 text-sm-end">
<h3 class="text-uppercase text-secondary fw-semibold">Invoice</h3>
<h4 class="text-muted">#INV-<?=
str_pad($transaksi['id_transaksi'], 5, '0', STR_PAD_LEFT) ?></h4>
<p class="mb-0"><strong>Tanggal Transaksi:</strong></p>
<p class="text-muted"><?= date('d F Y H:i',
strtotime($transaksi['tanggal'])) ?></p>
</div>
</div>
<hr class="my-4">
<div class="row mb-4">
<div class="col-12">
<h5 class="text-dark fw-bold mb-2">Tujuan Pengiriman:</h5>
<p class="mb-1 fw-semibold text-secondary"><?=
htmlspecialchars($transaksi['nama_pelanggan']) ?></p>
<p class="text-muted" style="max-width: 400px;"><?=
nl2br(htmlspecialchars($transaksi['alamat_pengiriman'])) ?></p>
</div>
</div>
<div class="table-responsive mb-4">
<table class="table table-striped align-middle">
<thead class="table-primary">
<tr>
<th scope="col" style="width: 8%">No</th>
<th scope="col">ID Produk</th>
<th scope="col" class="text-end">Harga Satuan</th>
<th scope="col" class="text-center" style="width:
12%">Jumlah</th>
<th scope="col" class="text-end">Subtotal</th>
</tr>
</thead>
<tbody>
<?php
$no = 1;
while ($detail = $result_detail->fetch_assoc()):
$subtotal = $detail['harga_satuan'] * $detail['jumlah'];
?>
<tr>
<td><?= $no++ ?></td>
<td><strong>PROD-<?= $detail['id_produk'] ?></strong></td>
<td class="text-end">Rp <?=
number_format($detail['harga_satuan'], 0, ',', '.') ?></td>
<td class="text-center"><?= $detail['jumlah'] ?></td>
<td class="text-end fw-semibold">Rp <?=
number_format($subtotal, 0, ',', '.') ?></td>
</tr>
<?php endwhile; ?>
</tbody>
<tfoot>
<tr class="fs-5 table-light">
<td colspan="4" class="text-end fw-bold">Total
Pembayaran:</td>
<td class="text-end fw-bold text-danger">Rp <?=
number_format($transaksi['total_bayar'], 0, ',', '.') ?></td>
</tr>
</tfoot>
</table>
</div>
<div class="row mt-4">
<div class="col-md-7">
<p class="text-muted small"><em>* Invoice ini sah dan diproses
secara otomatis oleh komputer sistem toko online. Tidak memerlukan tanda tangan
basah.</em></p>
</div>
<div class="col-md-5 text-end no-print">
<button onclick="window.print()" class="btn btn-outline-primary
me-2">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
fill="currentColor" class="bi bi-printer me-2" viewBox="0 0 16 16">
<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0
2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2
0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0
0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7
2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
</svg> Cetak Invoice
</button>
<a href="katalog.php" class="btn btn-success">Kembali Belanja</a>
<a href="logout.php" class="btn btn-danger ms-2">Logout</a>
</div>
</div>
</div>
</div>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
></script>
</body>
</html>
<?php
$query_detail->close();
$conn->close();
?>
