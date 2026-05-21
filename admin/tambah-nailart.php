<?php

include '../koneksi.php';

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../uploads/".$image
);

mysqli_query($conn,
"INSERT INTO nailarts
(
name,
description,
price,
image
)

VALUES
(
'$name',
'$description',
'$price',
'$image'
)
");

header("Location: nailart.php");
?>