<?php

include "koneksi.php";

$id_produk   = $_POST['id_produk'];
$nama_produk = $_POST['nama_produk'];
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];

if($_FILES['gambar']['name']!=""){

    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "upload/".$gambar
    );

    mysqli_query($conn,"
    UPDATE produk SET
    nama_produk='$nama_produk',
    harga='$harga',
    stok='$stok',
    gambar='$gambar'
    WHERE id_produk='$id_produk'
    ");

}else{

    mysqli_query($conn,"
    UPDATE produk SET
    nama_produk='$nama_produk',
    harga='$harga',
    stok='$stok'
    WHERE id_produk='$id_produk'
    ");
}

header("location:produk.php");