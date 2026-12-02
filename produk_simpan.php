<?php

include "koneksi.php";

$nama_produk = $_POST['nama_produk'];
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];
$gambar = $_FILES['gambar']['name'];
$tmp    = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
    $tmp,
    "upload/".$gambar
);

mysqli_query($conn,"
INSERT INTO produk
(
nama_produk,
harga,
stok,
gambar
)
VALUES
(
'$nama_produk',
'$harga',
'$stok',
'$gambar'
)
");
header("location:produk.php");
