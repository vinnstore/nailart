<?php

include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,

"SELECT
bookings.*,
payments.*,
nailarts.name AS nail_name,
nailarts.image

FROM bookings

JOIN payments
ON bookings.id = payments.booking_id

JOIN nailarts
ON bookings.nailart_id = nailarts.id

WHERE bookings.id='$id'"
);

$row = mysqli_fetch_array($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#fff7fb;
    font-family:Poppins,sans-serif;
}

.wrapper{
    padding:60px 0;
}

.card-custom{
    background:white;
    border-radius:25px;
    padding:30px;
    box-shadow:0 5px 25px rgba(0,0,0,0.08);
}

.nail-image{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:20px;
}

.title{
    color:#ff4fa3;
    font-weight:700;
}

.price{
    color:#ff4fa3;
    font-size:35px;
    font-weight:700;
}

.qris{
    width:220px;
    border-radius:20px;
}

.btn-pink{
    background:#ff4fa3;
    color:white;
    border:none;
    border-radius:50px;
    padding:14px;
}

.detail{
    background:#fff2f8;
    padding:15px;
    border-radius:15px;
    margin-top:20px;
}

</style>

</head>
<body>

<div class="container wrapper">

    <div class="row g-4">

        <!-- LEFT -->

        <div class="col-lg-5">

            <div class="card-custom">

                <img
                    src="../uploads/<?php echo $row['image']; ?>"
                    class="nail-image"
                >

                <h2 class="mt-4">
                    <?php echo $row['nail_name']; ?>
                </h2>

                <p class="text-muted">
                    Premium nailart booking
                </p>

                <div class="price">

                    Rp <?php echo number_format($row['total']); ?>

                </div>

                <div class="detail">

                    <p>
                        <b>Customer:</b>
                        <?php echo $row['name']; ?>
                    </p>

                    <p>
                        <b>Date:</b>
                        <?php echo $row['booking_date']; ?>
                    </p>

                    <p>
                        <b>Time:</b>
                        <?php echo $row['booking_time']; ?>
                    </p>

                    <p>
                        <b>Invoice:</b>
                        INV-00<?php echo $row['id']; ?>
                    </p>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-7">

            <div class="card-custom">

                <h1 class="title">
                    QRIS Payment
                </h1>

                <p class="text-muted">
                    Scan QRIS below
                </p>

                <div class="text-center my-4">

                    <img
                        src="../assets/images/dana.jpeg"
                        class="qris"
                    >

                </div>

                <form
                    action="upload-payment.php"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    <input
                        type="hidden"
                        name="payment_id"
                        value="<?php echo $row['id']; ?>"
                    >

                    <label class="mb-2">
                        Upload Bukti Pembayaran
                    </label>

                    <input
                        type="file"
                        name="proof"
                        class="form-control mb-4"
                        required
                    >

                    <button class="btn btn-pink w-100">

                        Konfirmasi Pembayaran

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>