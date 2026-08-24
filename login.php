<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM Users WHERE Email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['Password'])) {

            $_SESSION['user'] = $user['Name'];
            $_SESSION['user_id'] = $user['UserId'];

            header("Location: shop.php");
            exit();

        } else {
            $error = "Wrong password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            background-image: url('login2.jpeg');
            background-size:cover ;
            background-repeat: no-repeat;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-12 col-md-4 ">

            <form class="login-card shadow-lg" method="POST" action="">
                <h2 class="text-center mb-4">Login</h2>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Type email" name="email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" placeholder="Type password" name="password" required>
                </div>

                <div class="text-center mb-3">
                    <a href="#" class="text-decoration-none">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

                <hr class="my-4">

                <p class="text-center text-primary mb-2">Or sign in using</p>
                <div class="text-center fs-4">
                    <i class="bi bi-facebook text-primary mx-2"></i>
                    <i class="bi bi-twitter text-info mx-2"></i>
                    <i class="bi bi-google mx-2"></i>
                </div>

                <p class="mt-4 text-center">
                    Don’t have an account?  
                    <a href="register.php" class="text-decoration-none">Create account</a>
                </p>

            </form>

        </div>
         <div class="col-12 col-md-8 "></div>
    </div>
</div>




</body>
</html>






