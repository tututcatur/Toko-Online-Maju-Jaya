<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah User - Toko Online</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body class="bg-light">
<div class="container my-5">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow-sm border-0">
<div class="card-header bg-primary text-white p-3">
<h5 class="card-title mb-0 fw-bold">Tambah Akun User Baru</h5>
</div>
<div class="card-body p-4">
<form id="form-user">
<div class="mb-3">
<label for="nama_user" class="form-label fwsemibold">Username</label>
<input type="text" class="form-control" id="nama_user"
name="nama_user" required placeholder="Contoh: budi_99">
</div>
<div class="mb-3">
<label for="nama_lengkap" class="form-label fwsemibold">Nama Lengkap</label>
<input type="text" class="form-control"
id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama
lengkap">
</div>
<div class="mb-3">
<label for="e_mail" class="form-label fwsemibold">Alamat E-mail</label>
<input type="email" class="form-control" id="e_mail"
name="e_mail" required placeholder="email@contoh.com">
</div>
<div class="mb-3">
<label for="alamat" class="form-label fwsemibold">Alamat Lengkap</label>
<textarea class="form-control" id="alamat"
name="alamat" rows="3" placeholder="Masukkan alamat lengkap (Jalan, Kota, Kode
Pos)"></textarea>
</div>
<div class="mb-3">
<label for="password" class="form-label fwsemibold">Password</label>
<input type="password" class="form-control"
id="password" name="password" required placeholder="Minimal 6 karakter">
</div>
<div class="mb-4">
<label for="level" class="form-label fwsemibold">Level User</label>
<select class="form-select" id="level" name="level">
<option value="2">Pembeli (Default)</option>
<option value="1">Administrator</option>
</select>
</div>
<div class="d-grid gap-2">
<button type="submit" class="btn btn-primary fw-bold"
id="btn-simpan">
<span class="spinner-border spinner-border-sm dnone" id="loading" role="status" aria-hidden="true"></span>
Simpan Akun
</button>
<a href="login.php" class="btn btn-link textdecoration-none text-center small">Sudah punya akun? Login di sini</a>
</div>
</form>
</div>
</div>
<div id="pesan-feedback" class="mt-3"></div>
</div>
</div>
</div>
<script>
$(document).ready(function() {
$('#form-user').on('submit', function(e) {
e.preventDefault();
// Reset feedback
$('#pesan-feedback').html('');
$('#btn-simpan').attr('disabled', true);
$('#loading').removeClass('d-none');
$.ajax({
url: 'tambah_user.php',
type: 'POST',
data: $(this).serialize(),
dataType: 'json',
success: function(response) {
if (response.status === 'success') {
$('#pesan-feedback').html(`
<div class="alert alert-success alert-dismissible fade
show">
<strong>Berhasil!</strong> ${response.message}.
<button type="button" class="btn-close" data-bsdismiss="alert"></button>
</div>
`);
$('#form-user')[0].reset(); // Kosongkan form
} else {
$('#pesan-feedback').html(`
<div class="alert alert-danger alert-dismissible fade
show">
<strong>Gagal!</strong> ${response.message}.
<button type="button" class="btn-close" data-bsdismiss="alert"></button>
</div>
`);
}
},
error: function() {
alert('Terjadi kesalahan sistem saat menghubungi server.');
},
complete: function() {
$('#btn-simpan').attr('disabled', false);
$('#loading').addClass('d-none');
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
