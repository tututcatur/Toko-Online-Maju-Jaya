<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Produk</h2>

    <a href="produk_tambah.php" class="btn btn-primary mb-3">
        Tambah Produk
    </a>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no=1;

        while($d=mysqli_fetch_array($data)){
        ?>

        <tr>

            <td><?= $no++ ?></td>

            <td>
                <img src="upload/<?= $d['gambar'] ?>"
                     width="100">
            </td>

            <td><?= $d['nama_produk'] ?></td>

            <td>
                Rp <?= number_format($d['harga'],0,",",".") ?>
            </td>

            <td><?= $d['stok'] ?></td>

            <td>

                <a href="produk_edit.php?id=<?= $d['id_produk'] ?>"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="produk_hapus.php?id=<?= $d['id_produk'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus data?')">
                    Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>