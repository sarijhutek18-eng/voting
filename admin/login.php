<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "12345"){

        $_SESSION['admin'] = true;

        header("Location: dashboard.php");

    } else {

        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="login-box">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="text-center mb-4">
                Login Admin
            </h2>

            <?php if(isset($error)){ ?>

            <div class="alert alert-danger">
                <?= $error; ?>
            </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-3">

                    <label>Username</label>

                    <input type="text"
                    name="username"
                    class="form-control"
                    required>

                </div>

                <div class="mb-3">

                    <label>Password</label>

                    <input type="password"
                    name="password"
                    class="form-control"
                    required>

                </div>

                <button name="login"
                class="btn btn-primary w-100">

                    Login

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>