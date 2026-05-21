<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#fff7fb;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .login-card{
            width:100%;
            max-width:450px;
            background:white;
            padding:40px;
            border-radius:35px;
            box-shadow:0 10px 35px rgba(0,0,0,0.08);
        }

        .title{
            text-align:center;
            color:#ff4fa3;
            font-size:38px;
            font-weight:700;
        }

        .subtitle{
            text-align:center;
            color:#777;
            margin-top:10px;
            margin-bottom:35px;
        }

        .form-label{
            font-weight:600;
            margin-bottom:8px;
        }

        .form-control{
            border-radius:15px;
            padding:14px;
            border:1px solid #eee;
        }

        .form-control:focus{
            box-shadow:none;
            border-color:#ff4fa3;
        }

        .btn-login{
            width:100%;
            background:#ff4fa3;
            color:white;
            border:none;
            padding:15px;
            border-radius:50px;
            font-weight:600;
            margin-top:20px;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#ff2f90;
        }

        .bottom-text{
            text-align:center;
            margin-top:25px;
            color:#666;
        }

        .bottom-text a{
            color:#ff4fa3;
            font-weight:600;
            text-decoration:none;
        }

        .btn-home{
            display:block;
            text-align:center;
            margin-top:18px;
            text-decoration:none;
            color:#777;
            font-weight:500;
        }

        .btn-home:hover{
            color:#ff4fa3;
        }

    </style>

</head>
<body>

    <div class="login-card">

        <div class="title">
            Welcome Back
        </div>

        <div class="subtitle">
            Login untuk booking nailart favoritmu
        </div>

        <form
            action="login-process.php"
            method="POST"
        >

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >

            </div>

            <button class="btn-login">

                Login

            </button>

        </form>

        <div class="bottom-text">

            Belum punya akun?

            <a href="register.php">

                Register

            </a>

        </div>

        <a
            href="../index.php"
            class="btn-home"
        >

            ← Kembali ke Home

        </a>

    </div>

</body>
</html>