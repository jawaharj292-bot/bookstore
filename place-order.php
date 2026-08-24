<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: shop.php");
    exit();
}

$userId        = $_SESSION['user_id'];
$address       = $_SESSION['checkout_address'];
$paymentMethod = $_SESSION['checkout_payment'];

$total = 0;

/* Calculate Total */
foreach ($_SESSION['cart'] as $bookId => $qty) {

    $bookId = (int)$bookId;
    $result = $conn->query("SELECT Price FROM Books WHERE BookId=$bookId");
    $book   = $result->fetch_assoc();

    $total += $book['Price'] * $qty;
}

/* Insert into Orders */
$stmt = $conn->prepare("
    INSERT INTO Orders (UserId, TotalAmount, Address, PaymentMethod)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param("idss", $userId, $total, $address, $paymentMethod);
$stmt->execute();

$orderId = $stmt->insert_id;

/* Insert into OrderItems */
foreach ($_SESSION['cart'] as $bookId => $qty) {

    $bookId = (int)$bookId;
    $result = $conn->query("SELECT Price FROM Books WHERE BookId=$bookId");
    $book   = $result->fetch_assoc();

    $stmt2 = $conn->prepare("
        INSERT INTO OrderItems (order_id, book_id, quantity, Price)
        VALUES (?, ?, ?, ?)
    ");

    $stmt2->bind_param("iiid", $orderId, $bookId, $qty, $book['Price']);
    $stmt2->execute();
}

/* Clear Cart */
unset($_SESSION['cart']);
unset($_SESSION['checkout_address']);
unset($_SESSION['checkout_payment']);

header("Location: order-history.php");
exit();
?>