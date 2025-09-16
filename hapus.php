<?php
include 'koneksi.php';

$id = $_GET['id'];

if ($id) {
    $stmt = $koneksi->prepare("DELETE FROM apotek WHERE id_obat = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;
