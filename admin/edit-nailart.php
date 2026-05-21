<?php

include '../koneksi.php';

$id = $_POST['id'];

$name = $_POST['name'];

$price = $_POST['price'];

mysqli_query($conn,
"UPDATE nailarts

SET
name='$name',
price='$price'

WHERE id='$id'
");

header("Location: nailart.php");
?>