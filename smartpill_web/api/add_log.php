<?php
include "../db.php";
$berat=$_POST['berat'];
$status=$_POST['status'];
mysqli_query($conn,"INSERT INTO log_obat(berat,status) VALUES('$berat','$status')");
echo "OK";
?>