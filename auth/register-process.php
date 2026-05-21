<?php

include '../koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

mysqli_query($conn,

"INSERT INTO users
(name,email,password)

VALUES
(
'$name',
'$email',
'$password'
)"

);

header("Location: login.php");
?>