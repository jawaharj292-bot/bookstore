
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {

        // Check if email already exists
        $check = $conn->prepare("SELECT UserId FROM Users WHERE Email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            $error = "Email already registered!";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO Users (Name, Email, Password) VALUES (?, ?, ?)");
            
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("sss", $name, $email, $hashed);

            if ($stmt->execute()) {
                $message = "Registration Successful!";
            } else {
                $error = "Insert Failed: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <title>Document</title>

    <style>
        #q {
            background-color: rgba(113, 0, 126);
            min-height: 100vh;
        }

        #w {
            background-color: rgba(113, 0, 126);
            width: 100%;
        }

        #e {
            width: 100%;
            height: auto;
        }

        @media (min-width: 768px) {
            #e {
                width: 400px;
                height: 610px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- LEFT SIDE SECTION -->
            <div class="col-12 col-md-6 d-flex justify-content-center align-items-center" id="q">
                <img src="qwe.png" id="e" alt="">
            </div>

            <!-- RIGHT SIDE SECTION -->
            <div class="col-12 col-md-6 d-flex justify-content-center align-items-start">
                <div class="col-12 col-md-7 my-5 shadow-lg p-4 bg-body rounded">

                    <form class="my-4" method="POST" action="register.php">
                        <h1 class="text-center">Sign Up</h1>
                        <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>
                <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>


                        <div class="mb-3 mt-5">
                            <label class="form-label">User Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gmail</label>
                           <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                             <input type="password" name="password" class="form-control" required>
                        </div>

                        
                        <button type="submit" class="btn text-light mt-3" id="w" >Sign Up</button>

                        <div class="text-center mt-3">
                    <a href="login.php">Already have account? Login</a>
                </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

</body>
</html>

