<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM Admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        // IMPORTANT: use lowercase 'password'
        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin'] = $admin['username'];
            header("Location: admin.php");
            exit();

        } else {
            $error = "Wrong Password!";
        }

    } else {
        $error = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow p-4">
                <h4 class="text-center mb-3">Admin Login</h4>

                <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST">

                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>

                    <label class="mt-3">Password</label>
                    <input type="password" name="password" class="form-control" required>

                    <button type="submit" name="login"
                            class="btn btn-dark w-100 mt-4">
                        Login
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>