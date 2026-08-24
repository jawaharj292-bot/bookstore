<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

$isAjax = isset($_GET['id']); // chatbot uses GET

if (isset($_POST['book_id'])) {
    $bookId = intval($_POST['book_id']);
} elseif (isset($_GET['id'])) {
    $bookId = intval($_GET['id']);
} else {
    if ($isAjax) {
        echo "error";
    } else {
        header("Location: shop.php");
    }
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$bookId])) {
    $_SESSION['cart'][$bookId] += 1;
    $status = "exists";
} else {
    $_SESSION['cart'][$bookId] = 1;
    $status = "added";
}

/* If AJAX → return text */
/* If normal form → redirect */

if ($isAjax) {
    echo $status;
} else {
    header("Location: cart.php");
}

exit();
?>