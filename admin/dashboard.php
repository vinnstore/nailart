<?php
include '../koneksi.php';

$totalBooking = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM bookings")
);

$totalUser = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);
?>

<h1>Dashboard Admin</h1>

<h3>Total Booking:
<?php echo $totalBooking; ?>
</h3>

<h3>Total User:
<?php echo $totalUser; ?>
</h3>