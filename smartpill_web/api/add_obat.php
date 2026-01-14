<?php
include "../db.php";

$nama  = $_POST['nama_obat'];
$dosis = $_POST['dosis'];
$stok  = $_POST['stok'];
$freq  = $_POST['minum_per_hari'];
$jam   = $_POST['jam']; // "08:00,14:00"

mysqli_query($conn, "INSERT INTO obat (nama_obat, dosis, stok, minum_per_hari)
VALUES ('$nama', '$dosis', '$stok', '$freq')");

$obat_id = mysqli_insert_id($conn);

$jamArray = explode(",", $jam);
foreach ($jamArray as $j) {
    $j = trim($j);
    mysqli_query($conn, "INSERT INTO jadwal (obat_id, jam) VALUES ('$obat_id', '$j')");
}

header("Location: ../index.php");
?>
