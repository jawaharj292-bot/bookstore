<?php
session_start();

if (!isset($_SESSION['checkout_payment'])) {
    header("Location: shop.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .payment-box { margin-top:100px; }
    </style>
</head>

<body>

<div class="container text-center payment-box">
    <div class="card shadow p-5">

        <h3>Processing Payment...</h3>

        <div class="spinner-border text-success mt-3"></div>

        <script>
            setTimeout(function(){
                window.location = "payment-success.php";
            }, 3000);
        </script>

    </div>
</div>

</body>
</html>