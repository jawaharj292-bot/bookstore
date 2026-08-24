<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <div class="card shadow p-5">
        <h2 class="text-success">✔ Payment Successful!</h2>
        <p class="mt-3">Your transaction was completed successfully.</p>

        <a href="place-order.php" class="btn btn-success mt-3">
            Continue
        </a>
    </div>
</div>

</body>
</html>