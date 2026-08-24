<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>Your Cart</h3>

    <?php
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "<p>Your cart is empty.</p>";
    } else {

        $total = 0;

        echo "<table class='table table-bordered'>";
        echo "<tr>
                <th>Book</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Action</th>
              </tr>";

        foreach ($_SESSION['cart'] as $bookId => $qty) {

            $result = $conn->query("SELECT * FROM Books WHERE BookId=$bookId");
            $book = $result->fetch_assoc();

            $subtotal = $book['Price'] * $qty;
            $total += $subtotal;

            echo "<tr>";
            echo "<td>".$book['BookName']."</td>";
            echo "<td>₹".$book['Price']."</td>";
            echo "<td>".$qty."</td>";
            echo "<td>₹".$subtotal."</td>";
            echo "<td>
                    <a href='remove-from-cart.php?id=".$bookId."' 
                       class='btn btn-danger btn-sm'>Remove</a>
                  </td>";
            echo "</tr>";
        }

        echo "<tr>
                <td colspan='3'><strong>Total</strong></td>
                <td colspan='2'><strong>₹".$total."</strong></td>
              </tr>";
              

        echo "</table>";
    }
    ?>
    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>

    <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>

</div>

</body>
</html>