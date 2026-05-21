<?php

session_start();

if(!isset($_SESSION['login'])){

    header("Location: ../auth/login.php");

    exit;

}

include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT * FROM nailarts
WHERE id='$id'"

);

$nail = mysqli_fetch_array($data);

/* PROMO */

$price = $nail['price'];

$discount = 0;

if(isset($_GET['promo'])){

    $discount = $price * 0.05;

}

$final_price = $price - $discount;

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Booking Nailart</title>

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

.card-custom{
    background:white;
    border-radius:30px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.nail-image{
    width:100%;
    height:350px;
    object-fit:cover;
    border-radius:25px;
}

.nail-title{
    font-size:35px;
    font-weight:700;
    margin-top:25px;
}

.price{
    color:#ff4fa3;
    font-size:35px;
    font-weight:700;
}

.old-price{
    text-decoration:line-through;
    color:#999;
    font-size:20px;
}

.promo-badge{
    background:#d4edda;
    color:#155724;
    padding:10px 18px;
    border-radius:50px;
    display:inline-block;
    font-weight:600;
    margin-top:15px;
}

.subtitle{
    color:#777;
}

.form-control{
    border-radius:15px;
    padding:14px;
    border:1px solid #eee;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
}

.btn-book{
    width:100%;
    background:#ff4fa3;
    color:white;
    border:none;
    border-radius:50px;
    padding:16px;
    font-size:17px;
    font-weight:600;
    margin-top:20px;
    transition:0.3s;
}

.btn-book:hover{
    background:#ff2f90;
}

.title{
    color:#ff4fa3;
    font-size:35px;
    font-weight:700;
}

.btn-promo{
    display:inline-block;
    background:#28a745;
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:50px;
    margin-top:20px;
    font-weight:600;
    transition:0.3s;
}

.btn-promo:hover{
    background:#218838;
    color:white;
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
                    src="../uploads/<?php echo $nail['image']; ?>"
                    class="nail-image"
                >

                <div class="nail-title">

                    <?php echo $nail['name']; ?>

                </div>

                <p class="subtitle mt-3">

                    <?php echo $nail['description']; ?>

                </p>

                <?php if(isset($_GET['promo'])){ ?>

                    <div class="promo-badge">

                        🎉 Promo 5% Applied

                    </div>

                    <div class="old-price mt-3">

                        Rp <?php echo number_format($price); ?>

                    </div>

                <?php } ?>

                <div class="price">

                    Rp <?php echo number_format($final_price); ?>

                </div>

                <?php if(!isset($_GET['promo'])){ ?>

                <a
                    href="?id=<?php echo $nail['id']; ?>&promo=true"
                    class="btn-promo"
                >

                    🎉 Gunakan Promo 5%

                </a>

                <?php } ?>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-7">

            <div class="card-custom">

                <div class="title mb-4">

                    Booking Form

                </div>

                <form
                    action="process-booking.php"
                    method="POST"
                >

                    <input
                        type="hidden"
                        name="nailart_id"
                        value="<?php echo $nail['id']; ?>"
                    >

                    <input
                        type="hidden"
                        name="total"
                        value="<?php echo $final_price; ?>"
                    >

                    <input
                        type="hidden"
                        name="promo"
                        value="<?php echo isset($_GET['promo']) ? '1' : '0'; ?>"
                    >

                    <div class="mb-3">

                        <label class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Booking Date
                        </label>

                        <input
                            type="date"
                            name="booking_date"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Booking Time
                        </label>

                        <input
                            type="time"
                            name="booking_time"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Payment Method
                        </label>

                        <select
                            name="payment_method"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Choose Payment
                            </option>

                            <option value="QRIS">
                                QRIS
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Note
                        </label>

                        <textarea
                            name="note"
                            rows="5"
                            class="form-control"
                        ></textarea>

                    </div>

                    <button class="btn-book">

                        Continue Payment

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>