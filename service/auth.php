<?php
// Gerbang akses: halaman yang memanggil file ini hanya bisa dibuka setelah login,
// baik sebagai admin maupun sebagai pengunjung.
// Syarat: session_start() sudah dipanggil sebelum include file ini.
if (!isset($_SESSION['admin']) && !isset($_SESSION['pengunjung'])) {
    header("Location: login.php");
    exit();
}
