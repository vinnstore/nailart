<?php

session_start();

include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM nailarts");

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MbyNailart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#fff7fb;
            overflow-x:hidden;
        }

        /* NAVBAR */

        .navbar{
            background:white;
            padding:18px 0;
            box-shadow:0 5px 25px rgba(0,0,0,0.05);
        }

        .navbar-brand{
            font-size:28px;
            font-weight:700;
            color:#ff4fa3 !important;
        }

        .nav-link{
            color:#444 !important;
            margin-left:20px;
            font-weight:500;
        }

        .btn-login{
            border:2px solid #ff4fa3;
            color:#ff4fa3;
            border-radius:50px;
            padding:10px 25px;
            text-decoration:none;
            transition:0.3s;
            font-weight:600;
        }

        .btn-login:hover{
            background:#ff4fa3;
            color:white;
        }

        .btn-register{
            background:#ff4fa3;
            color:white;
            border-radius:50px;
            padding:10px 25px;
            text-decoration:none;
            margin-left:10px;
            font-weight:600;
        }

        .btn-register:hover{
            background:#ff2f90;
            color:white;
        }

        /* HERO */

        .hero{
            min-height:100vh;
            display:flex;
            align-items:center;
            padding-top:120px;
        }

        .hero h1{
            font-size:65px;
            font-weight:700;
            color:#ff4fa3;
            line-height:1.2;
        }

        .hero p{
            color:#666;
            margin-top:25px;
            font-size:18px;
        }

        .hero img{
            width:100%;
            border-radius:40px;
            box-shadow:0 20px 40px rgba(0,0,0,0.1);
            object-fit:cover;
        }

        .btn-book{
            background:#ff4fa3;
            color:white;
            border:none;
            padding:16px 35px;
            border-radius:50px;
            margin-top:20px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-book:hover{
            transform:translateY(-5px);
            background:#ff2e90;
        }

        /* TITLE */

        .section-title{
            text-align:center;
            margin-bottom:60px;
        }

        .section-title h2{
            font-size:45px;
            color:#ff4fa3;
            font-weight:700;
        }

        .section-title p{
            color:#777;
            margin-top:10px;
        }

        /* CARD */

        .card-nail{
            background:white;
            border-radius:30px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            transition:0.4s;
            height:100%;
        }

        .card-nail:hover{
            transform:translateY(-10px);
        }

        .card-nail img{
            width:100%;
            height:280px;
            object-fit:cover;
            pointer-events:none;
        }

        .card-body{
            padding:25px;
        }

        .card-body h3{
            font-size:24px;
            font-weight:700;
        }

        .price{
            color:#ff4fa3;
            font-size:24px;
            font-weight:700;
        }

        .btn-card{
            display:block;
            width:100%;
            background:#ff4fa3;
            color:white;
            text-align:center;
            padding:14px;
            border-radius:50px;
            text-decoration:none;
            margin-top:18px;
            font-weight:600;
            transition:0.3s;
            position:relative;
            z-index:999;
        }

        .btn-card:hover{
            background:#ff2f90;
            color:white;
            transform:translateY(-3px);
        }

        /* PROMO */

        .promo{
            margin-top:100px;
            background:linear-gradient(135deg,#ff4fa3,#ff87c5);
            border-radius:40px;
            padding:60px;
            color:white;
        }

        .promo h2{
            font-size:50px;
            font-weight:700;
        }

        /* FOOTER */

        footer{
            margin-top:120px;
            background:#ff4fa3;
            padding:50px;
            text-align:center;
            color:white;
        }

        .user-name{
            margin-right:15px;
            font-weight:600;
            color:#ff4fa3;
        }

    </style>

</head>
<body>
<?php if(isset($_SESSION['promo_success'])){ ?>

<div class="container mt-5 pt-5">

    <div class="alert alert-success text-center rounded-4">

        🎉 Promo 5% berhasil digunakan!

    </div>

</div>

<?php unset($_SESSION['promo_success']); } ?>


<?php if(isset($_SESSION['promo_failed'])){ ?>

<div class="container mt-5 pt-5">

    <div class="alert alert-danger text-center rounded-4">

        ❌ Promo hanya berlaku 1x untuk akun baru

    </div>

</div>

<?php unset($_SESSION['promo_failed']); } ?>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg fixed-top">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="#">

            <img
                src="assets/images/logo.jpeg"
                width="50"
                height="50"
                style="
                    object-fit:cover;
                    border-radius:50%;
                    margin-right:12px;
                "
            >

            MbyNailart

        </a>

        <button
            class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
        >
            ☰
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#catalog">
                        Catalog
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Promo
                    </a>
                </li>

                <?php if(isset($_SESSION['login'])){ ?>

                    <li class="nav-item ms-3">

                        <span class="user-name">

                            Halo,
                            <?php echo $_SESSION['user_name']; ?>

                        </span>

                    </li>

                    <li class="nav-item">

                        <a
                            href="auth/logout.php"
                            class="btn-register"
                        >

                            Logout

                        </a>

                    </li>

                <?php }else{ ?>

                    <li class="nav-item ms-3">

                        <a
                            href="auth/login.php"
                            class="btn-login"
                        >

                            Login

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            href="auth/register.php"
                            class="btn-register"
                        >

                            Register

                        </a>

                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1>

                    Beauty Starts <br>
                    From Your Nails

                </h1>

                <p>

                    Booking nailart aesthetic modern
                    dengan style elegant dan luxury
                    untuk membuat kuku kamu lebih cantik.

                </p>

                <a href="#catalog" class="btn-book text-decoration-none">

                    Booking Sekarang

                </a>

            </div>

        </div>

    </div>

</section>

<!-- CATALOG -->

<section id="catalog" class="py-5">

    <div class="container">

        <div class="section-title">

            <h2>
                Trending Nailart
            </h2>

            <p>
                Pilihan desain nailart modern paling populer
            </p>

        </div>

        <div class="row">

            <?php while($row = mysqli_fetch_array($data)){ ?>

            <div class="col-lg-4 mb-4">

                <div class="card-nail">

                    <img
                        src="uploads/<?php echo $row['image']; ?>"
                    >

                    <div class="card-body">

                        <h3>

                            <?php echo $row['name']; ?>

                        </h3>

                        <p>

                            <?php echo $row['description']; ?>

                        </p>

                        <div class="price">

                            Rp <?php echo number_format($row['price']); ?>

                        </div>

                        <a
                            href="booking/booking.php?id=<?php echo $row['id']; ?>"
                            class="btn-card"
                        >

                            Booking

                        </a>

                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

</section>

<!-- PROMO -->

<section class="container">

    <div class="promo">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h2>

                    Get 5% OFF

                </h2>

                <p class="mt-3">

                    Promo spesial untuk booking pertama.

                </p>

            </div>

            <div class="col-lg-4 text-end">

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer>

    <h3>
        MbyNailart
    </h3>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>