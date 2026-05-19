<!doctype html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card p-3 shadow">

                <h4 class="text-center">Register</h4>

                <form method="POST" action="../../controllers/AuthController.php?action=register">

                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>

                    <input type="text" name="company_name" class="form-control mb-2" placeholder="Company">

                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button class="btn btn-success w-100">Register</button>

                </form>

                <a href="login.php" class="d-block text-center mt-2">Login</a>

            </div>

        </div>
    </div>

</div>

</body>
</html>