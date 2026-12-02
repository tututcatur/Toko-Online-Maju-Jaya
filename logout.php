<?php
session_start();
// Menghapus semua data session
session_destroy();
// Alihkan kembali ke halaman utama (landing page)
header("Location: index.php");
exit;