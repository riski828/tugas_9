<?php
$host = "localhost";
$user = "xirpl2-30";
$pass = "3095552210";
$db   = "db_xirpl2-30_1";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
