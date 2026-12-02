<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Maju Jaya Commerce</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.hero{
    background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
    url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80');

    background-size: cover;
    background-position: center;
    height: 90vh;
    display:flex;
    align-items:center;
    color:white;
}

.feature-card{
    transition:0.3s;
}

.feature-card:hover{
    transform:translateY(-10px);
}

.footer{
    background:#212529;
    color:white;
    padding:20px;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="#">
🛒 Maju Jaya Commerce
</a>

<div class="ms-auto">

<?php if(isset($_SESSION['login'])){ ?>

<a href="katalog.php" class="btn btn-primary">
Masuk Katalog
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

<?php } else { ?>

<a href="login.php" class="btn btn-outline-light me-2">
Login
</a>

<a href="form_user.php" class="btn btn-warning">
Daftar
</a>

<?php } ?>

</div>
</div>
</nav>

<section class="hero">
<div class="container text-center">

<h1 class="display-3 fw-bold">
Selamat Datang di Maju Jaya Commerce
</h1>

<p class="lead">
Tempat Belanja Online Mudah, Cepat dan Terpercaya
</p>

<a href="form_user.php" class="btn btn-warning btn-lg">
Daftar Sekarang
</a>

<a href="login.php" class="btn btn-light btn-lg">
Login
</a>

</div>
</section>

<section class="container py-5">

<h2 class="text-center mb-5">
Mengapa Memilih Kami?
</h2>

<div class="row">

<div class="col-md-4">
<div class="card feature-card shadow border-0">
<div class="card-body text-center">
<h3>🚚</h3>
<h4>Pengiriman Cepat</h4>
<p>
Produk dikirim dengan cepat dan aman.
</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card feature-card shadow border-0">
<div class="card-body text-center">
<h3>💰</h3>
<h4>Harga Terjangkau</h4>
<p>
Harga bersaing dengan kualitas terbaik.
</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card feature-card shadow border-0">
<div class="card-body text-center">
<h3>⭐</h3>
<h4>Produk Berkualitas</h4>
<p>
Semua produk telah melalui proses seleksi.
</p>
</div>
</div>
</div>

</div>

</section>

<section class="container pb-5">

<h2 class="text-center mb-4">
Produk Unggulan
</h2>

<div class="row">

<div class="col-md-4">
<div class="card shadow">
<img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853" class="card-img-top" height="250">
<div class="card-body">
<h5>Laptop ASUS</h5>
<p>Performa tinggi untuk pekerjaan dan kuliah.</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow">
<img src="https://images.unsplash.com/photo-1587829741301-dc798b83add3" class="card-img-top" height="250">
<div class="card-body">
<h5>Keyboard Mechanical</h5>
<p>Nyaman digunakan untuk gaming dan coding.</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow">
<img src="https://images.unsplash.com/photo-1545127398-14699f92334b" class="card-img-top" height="250">
<div class="card-body">
<h5>Headset Gaming</h5>
<p>Suara jernih dan desain modern.</p>
</div>
</div>
</div>

</div>

</section>

<footer class="footer text-center">
<p class="mb-0">
© 2026 Maju Jaya Commerce
</p>
</footer>

</body>
</html>