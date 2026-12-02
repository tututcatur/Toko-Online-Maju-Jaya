<?php
// 1. Koneksi Database
$host = "localhost";
$user = "root";
$pass = "tutut";
$port = 3306;
$db = "db_toko_online";
$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
die("Koneksi gagal: " . $conn->connect_error);
}
