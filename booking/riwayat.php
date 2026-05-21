<?php

include '../koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM bookings"
);

while($d = mysqli_fetch_array($data)){

    echo $d['booking_date'];

    echo "<br>";

}
?>