<?php

include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM nailarts
WHERE id='$id'
");

header("Location: nailart.php");
?>