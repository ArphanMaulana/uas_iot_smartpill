<?php
$conn = new mysqli("localhost", "root", "", "smartpill");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
