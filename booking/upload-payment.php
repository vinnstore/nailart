<?php

include '../koneksi.php';

$id = $_POST['payment_id'];

$proof = $_FILES['proof']['name'];

$tmp = $_FILES['proof']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../uploads/".$proof
);

mysqli_query($conn,

"UPDATE payments

SET
proof='$proof',
status='paid'

WHERE id='$id'"

);

header("Location: success.php?id=$id");

?>