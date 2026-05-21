<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "nailart_db"
);

if($conn){
    echo "Koneksi berhasil";
}else{
    echo "Koneksi gagal";
}
?>