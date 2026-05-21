<?php

session_start();

include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM bookings
WHERE id='$id'
");

header("Location: riwayat.php");
?>