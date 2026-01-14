<?php
$conn = mysqli_connect("localhost", "smartpill", "", "smartpill");

if (!$conn) {
    die("Database error: " . mysqli_connect_error());
}
?>
