<?php

session_start();

include '../koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$data = mysqli_query($conn,

"SELECT * FROM users

WHERE email='$email'

AND password='$password'"

);

$cek = mysqli_num_rows($data);

$user = mysqli_fetch_array($data);

if($cek > 0){

    $_SESSION['login'] = true;

    $_SESSION['user_id'] = $user['id'];

    $_SESSION['user_name'] = $user['name'];

    header("Location: ../index.php");

}else{

    echo "Login gagal";

}
?>