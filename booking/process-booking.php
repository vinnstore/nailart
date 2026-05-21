<?php
session_start();

include '../koneksi.php';

$name = $_POST['name'];

$nailart_id = $_POST['nailart_id'];

$booking_date = $_POST['booking_date'];

$booking_time = $_POST['booking_time'];

$note = $_POST['note'];

$payment_method = $_POST['payment_method'];

$status = "pending";

mysqli_query($conn,

"INSERT INTO bookings

(
name,
nailart_id,
booking_date,
booking_time,
note,
status
)

VALUES

(
'$name',
'$nailart_id',
'$booking_date',
'$booking_time',
'$note',
'$status'
)"

);

$booking_id = mysqli_insert_id($conn);

$nail = mysqli_query($conn,

"SELECT * FROM nailarts
WHERE id='$nailart_id'"

);

$data = mysqli_fetch_array($nail);

$total = $data['price'];

if(isset($_SESSION['promo'])){

    $discount = $total * 0.05;

    $total = $total - $discount;

}

mysqli_query($conn,

"INSERT INTO payments

(
booking_id,
payment_method,
total,
status
)

VALUES

(
'$booking_id',
'$payment_method',
'$total',
'pending'
)"

);

header("Location: payment.php?id=$booking_id");

?>