<?php

include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT

payments.id AS payment_id,
payments.total,
payments.status,
payments.proof,

bookings.name,
bookings.booking_date,
bookings.booking_time,

nailarts.name AS nail_name,
nailarts.image

FROM payments

JOIN bookings
ON payments.booking_id = bookings.id

JOIN nailarts
ON bookings.nailart_id = nailarts.id

WHERE payments.id='$id'
");

$row = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bukti Booking</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{
    background:#fff7fb;
}

.wrapper{
    padding:60px 0;
}

.invoice-box{
    background:white;
    border-radius:35px;
    padding:40px;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
}

.logo{
    color:#ff4fa3;
    font-size:38px;
    font-weight:700;
}

.status{
    background:#d4edda;
    color:#155724;
    padding:10px 20px;
    border-radius:50px;
    display:inline-block;
    font-weight:600;
}

.nail-image{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:25px;
}

.title{
    font-size:32px;
    font-weight:700;
    margin-top:20px;
}

.price{
    font-size:40px;
    font-weight:700;
    color:#ff4fa3;
}

.detail-box{
    background:#fff3f8;
    padding:25px;
    border-radius:25px;
    margin-top:25px;
}

.detail-item{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}

.detail-item:last-child{
    margin-bottom:0;
}

.btn-print{
    background:#ff4fa3;
    color:white;
    border:none;
    border-radius:50px;
    padding:15px 35px;
    font-weight:600;
}

</style>

</head>
<body>

<div class="container wrapper">

    <div class="col-lg-8 mx-auto">

        <div class="invoice-box">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <div class="logo">
                        NailArt Beauty
                    </div>

                    <p class="text-muted">
                        Booking Payment Invoice
                    </p>

                </div>

                <div class="status">

                    PAYMENT SUCCESS

                </div>

            </div>

            <hr class="my-4">

            <div class="row">

                <div class="col-lg-5">

                    <img
                        src="../uploads/<?php echo $row['image']; ?>"
                        class="nail-image"
                    >

                </div>

                <div class="col-lg-7">

                    <div class="title">

                        <?php echo $row['nail_name']; ?>

                    </div>

                    <p class="text-muted mt-2">
                        Premium aesthetic nailart booking
                    </p>

                    <div class="price">

                        Rp <?php echo number_format($row['total']); ?>

                    </div>

                </div>

            </div>

            <div class="detail-box">

                <div class="detail-item">

                    <div>Customer</div>

                    <div>
                        <b>
                            <?php echo $row['name']; ?>
                        </b>
                    </div>

                </div>

                <div class="detail-item">

                    <div>Booking Date</div>

                    <div>
                        <b>
                            <?php echo $row['booking_date']; ?>
                        </b>
                    </div>

                </div>

                <div class="detail-item">

                    <div>Booking Time</div>

                    <div>
                        <b>
                            <?php echo $row['booking_time']; ?>
                        </b>
                    </div>

                </div>

                <div class="detail-item">

                    <div>Transaction ID</div>

                    <div>
                        <b>
                            INV-00<?php echo $row['payment_id']; ?>
                        </b>
                    </div>

                </div>

            </div>

            <div class="text-center mt-5">

                <h5 class="mb-4">

                    Proof of Payment

                </h5>

                <img
                    src="../uploads/<?php echo $row['proof']; ?>"
                    width="250"
                    class="rounded-4 shadow"
                >

            </div>

            <div class="text-center mt-5">

                <button
                    onclick="window.print()"
                    class="btn-print"
                >

                    Print Invoice

                </button>

            </div>

        </div>

    </div>

</div>

</body>
</html>