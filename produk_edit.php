<?php

include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query(
$conn,
"SELECT * FROM produk WHERE id_produk='$id'"
);

$d = mysqli_fetch_array($data);
?>

<form action="produk_update.php"
      method="post"
      enctype="multipart/form-data">

    <input type="hidden"
           name="id_produk"
           value="<?= $d['id_produk'] ?>">

    Nama Produk <br>
    <input type="text"
           name="nama_produk"
           value="<?= $d['nama_produk'] ?>">
    <br><br>

    Harga <br>
    <input type="number"
           name="harga"
           value="<?= $d['harga'] ?>">
    <br><br>

    Stok <br>
    <input type="number"
           name="stok"
           value="<?= $d['stok'] ?>">
    <br><br>

    Foto Lama <br>

    <img src="upload/<?= $d['gambar'] ?>"
         width="120">

    <br><br>

    Foto Baru <br>
    <input type="file" name="gambar">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>