<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>
<form action="produk_simpan.php"
      method="post"
      enctype="multipart/form-data">

    Nama Produk <br>
    <input type="text" name="nama_produk">
    <br><br>

    Harga <br>
    <input type="number" name="harga">
    <br><br>

    Stok <br>
    <input type="number" name="stok">
    <br><br>

    Foto Produk <br>
    <input type="file" name="gambar">
    <br><br>

    <button type="submit">
        Simpan
    </button>
</form>
</body>
</html>
