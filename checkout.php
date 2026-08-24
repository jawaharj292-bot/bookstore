<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: shop.php");
    exit();
}

$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['checkout_address'] = $_POST['address'] ?? '';
    $_SESSION['checkout_payment'] = $_POST['payment_method'] ?? '';

    $method = $_POST['payment_method'] ?? '';
    if ($method == "Cash on Delivery") {
        header("Location: place-order.php");
    } else {
        header("Location: payment.php");
    }
    exit();


}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h4>Checkout</h4>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Delivery Address</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Payment Method</label>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method"
                           value="Cash on Delivery" required>
                    <label class="form-check-label">Cash on Delivery (COD)</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method"
                           value="UPI">
                    <label class="form-check-label">UPI Payment</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method"
                           value="Credit/Debit Card">
                    <label class="form-check-label">Credit / Debit Card</label>
                </div>

            </div>

            <button type="submit" class="btn btn-success w-100">
                Place Order
            </button>

        </form>
    </div>
</div>

</body>
</html>