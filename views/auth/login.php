<?php session_start(); ?>

<!doctype html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card p-3 shadow">

                <h4 class="text-center">Login</h4>

                <form method="POST" action="../../controllers/AuthController.php?action=login">

                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button class="btn btn-primary w-100">Login</button>

                </form>

                <a href="register.php" class="d-block text-center mt-2">Register</a>

            </div>

        </div>
    </div>

</div>

</body>
</html>