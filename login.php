<?php
session_start();
require_once 'koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nama_user = isset($_POST['nama_user']) ? trim($_POST['nama_user']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
if (!empty($nama_user) && !empty($password)) {
// Query untuk mencari user berdasarkan nama_user
$stmt = $conn->prepare("SELECT id, nama_user, nama_lengkap, password,
level FROM user WHERE nama_user = ?");
$stmt->bind_param("s", $nama_user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 1) {
$row = $result->fetch_assoc();
// Verifikasi password yang sudah di-hash
if (password_verify($password, $row['password'])) {
// Simpan data user ke dalam session
$_SESSION['login'] = true;
$_SESSION['id_user'] = $row['id'];
$_SESSION['nama_lengkap'] = $row['nama_lengkap'];
$_SESSION['level'] = $row['level'];
header("Location: katalog.php");
exit;
} else {
$error = "Username atau password salah.";
}
} else {
$error = "Username atau password salah.";
}
$stmt->close();
} else {
$error = "Silakan masukkan username dan password.";
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Toko Online</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body p-4">
<h3 class="text-center fw-bold mb-4 textprimary">Login</h3>
<?php if ($error): ?>
<div class="alert alert-danger py-2 small"><?= $error
?></div>
<?php endif; ?>
<form method="POST">
<div class="mb-3">
<label for="nama_user" class="formlabel">Username</label>
<input type="text" name="nama_user" id="nama_user"
class="form-control" required autofocus>
</div>
<div class="mb-4">
<label for="password" class="formlabel">Password</label>
<input type="password" name="password"
id="password" class="form-control" required>
</div>
<button type="submit" class="btn btn-primary w-100 fwbold">Masuk</button>
</form>
</div>
</div>
</div>
</div>
</div>
</body>
</html>
<?php $conn->close(); ?>