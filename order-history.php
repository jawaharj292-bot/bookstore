<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Your Orders</h3>

<?php
$orders = $conn->query("
    SELECT * 
    FROM Orders 
    WHERE UserId=$userId 
    ORDER BY OrderDate DESC
");

if (!$orders || $orders->num_rows == 0) {
    echo "<p>No orders found.</p>";
}

while ($order = $orders->fetch_assoc()) {

    // 🔥 Delivery Date (+5 days)
    $deliveryDate = date('d M Y', strtotime($order['OrderDate'] . ' +5 days'));

    // 🔥 Status Badge Color
    $statusClass = "bg-warning text-dark";
    $progress = 25;
    $trackingMessage = "📦 Your order is being prepared.";

    if ($order['Status'] == "Shipped") {
        $statusClass = "bg-info text-white";
        $progress = 60;
        $trackingMessage = "🚚 Your order is on the way.";
    } elseif ($order['Status'] == "Delivered") {
        $statusClass = "bg-success";
        $progress = 100;
        $trackingMessage = "✅ Your order has been delivered.";
    } elseif ($order['Status'] == "Cancelled") {
        $statusClass = "bg-danger";
        $progress = 100;
        $trackingMessage = "❌ This order was cancelled.";
    }

    echo "<div class='card mb-4 shadow-sm'>";
    echo "<div class='card-header bg-dark text-white'>";
    echo "Order ID: " . $order['OrderId'] . " | Date: " . $order['OrderDate'];
    echo "<br><strong>Payment:</strong> " . $order['PaymentMethod'];
    echo "<br><strong>Delivery Address:</strong> " . $order['Address'];
    echo "</div>";

    echo "<div class='card-body'>";

    // 🔥 Status Section
    echo "<p><strong>Status:</strong> 
          <span class='badge $statusClass'>
          ".$order['Status']."
          </span></p>";

    echo "<p><strong>Estimated Delivery:</strong> $deliveryDate</p>";
    echo "<p><strong>Tracking Info:</strong> $trackingMessage</p>";

    // 🔥 Progress Bar
    echo "
    <div class='progress mb-4' style='height:8px;'>
        <div class='progress-bar bg-success'
             role='progressbar'
             style='width: $progress%;'>
        </div>
    </div>
    ";

    $orderId = $order['OrderId'];

    $items = $conn->query("
        SELECT Books.BookName, 
               OrderItems.quantity, 
               OrderItems.Price
        FROM OrderItems
        JOIN Books ON OrderItems.book_id = Books.BookId
        WHERE OrderItems.order_id = $orderId
    ");

    echo "<table class='table'>";
    echo "<tr>
            <th>Book</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
          </tr>";

    if ($items && $items->num_rows > 0) {
        while ($item = $items->fetch_assoc()) {
            $subtotal = $item['Price'] * $item['quantity'];

            echo "<tr>";
            echo "<td>".$item['BookName']."</td>";
            echo "<td>₹".$item['Price']."</td>";
            echo "<td>".$item['quantity']."</td>";
            echo "<td>₹".$subtotal."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No items found</td></tr>";
    }

    echo "</table>";

    echo "<h5 class='text-end'>Total: ₹".$order['TotalAmount']."</h5>";
    echo "</div></div>";
}
?>

    <a href="shop.php" class="btn btn-secondary">Back to Shop</a>
</div>

</body>
</html>