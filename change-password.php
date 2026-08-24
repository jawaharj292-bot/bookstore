<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

$message = "";
$error = "";

if (isset($_POST['changePassword'])) {

    $username = $_SESSION['admin'];
    $oldPassword = $_POST['oldPassword'] ?? '';
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if ($newPassword != $confirmPassword) {
        $error = "New passwords do not match!";
    } else {

        $stmt = $conn->prepare("SELECT password FROM Admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($oldPassword, $admin['password'])) {

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE Admins SET password=? WHERE username=?");
            $update->bind_param("ss", $hashedPassword, $username);
            $update->execute();

            $message = "Password changed successfully!";
        } else {
            $error = "Old password is incorrect!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow p-4">
                <h4 class="text-center mb-3">Change Password</h4>

                <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>
                <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST">

                    <label>Old Password</label>
                    <input type="password" name="oldPassword" class="form-control" required>

                    <label class="mt-3">New Password</label>
                    <input type="password" name="newPassword" class="form-control" required>

                    <label class="mt-3">Confirm New Password</label>
                    <input type="password" name="confirmPassword" class="form-control" required>

                    <button type="submit" name="changePassword"
                            class="btn btn-dark w-100 mt-4">
                        Update Password
                    </button>

                </form>

                <div class="text-center mt-3">
                    <a href="admin.php">← Back to Dashboard</a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>