<?php
session_start();
header('Content-Type: application/json');
require_once 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// Mengambil dan membersihkan input
$nama_user = isset($_POST['nama_user']) ? trim($_POST['nama_user']) : '';
$nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) :
'';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
$e_mail = isset($_POST['e_mail']) ? trim($_POST['e_mail']) : '';
$level = isset($_POST['level']) ? $_POST['level'] : '2'; // Default ke '2' (pembeli)
// Validasi input minimal
if (empty($nama_user) || empty($password) || empty($e_mail)) {
echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap
(nama_user, password, dan e-mail wajib diisi)']);
exit;
}
// Enkripsi password sebelum disimpan ke database
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
// Prepared statement untuk keamanan
// Asumsi variabel $conn adalah objek koneksi mysqli Anda
$query = "INSERT INTO user (nama_user, nama_lengkap, password, e_mail, level,
alamat) VALUES (?, ?, ?, ?, ?, ?)";
try {
$stmt = $conn->prepare($query);
$stmt->bind_param("ssssss", $nama_user, $nama_lengkap, $hashed_password,
$e_mail, $level, $alamat);
if ($stmt->execute()) {
echo json_encode([
'status' => 'success',
'message' => 'Akun user berhasil ditambahkan'
]);
} else {
echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan
user']);
}
$stmt->close();
} catch (Exception $e) {
// Menangkap error jika ada duplikasi pada field UNIQUE (nama_user atau e_mail)
echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
}
exit;
}
echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
?>
