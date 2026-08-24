<?php
session_start();
include 'config.php';

/* Protect Admin */
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

/* Handle Status Update */
if (isset($_POST['update_status'])) {
    $orderId = $_POST['order_id'];
    $status  = $_POST['status'];
    $stmt = $conn->prepare("UPDATE Orders SET Status=? WHERE OrderId=?");
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();
    header("Location: admin-orders.php");
    exit();
}

/* Handle Delete Order */
if (isset($_POST['delete_order'])) {
    $orderId = $_POST['order_id'];
    $conn->query("DELETE FROM OrderItems WHERE order_id=$orderId");
    $conn->query("DELETE FROM Orders WHERE OrderId=$orderId");
    header("Location: admin-orders.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>All Orders</h3>

<?php
$orders = $conn->query("
    SELECT Orders.OrderId,
           Orders.TotalAmount,
           Orders.OrderDate,
           Orders.Status,
           Orders.PaymentMethod,
           Orders.Address,
           Users.Name
    FROM Orders
    JOIN Users ON Orders.UserId = Users.UserId
    ORDER BY Orders.OrderDate DESC
");

if (!$orders) {
    die("Query Error: " . $conn->error);
}

if ($orders->num_rows == 0) {
    echo "<p>No orders found.</p>";
}

while ($order = $orders->fetch_assoc()) {
?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
            Order #<?php echo $order['OrderId']; ?> |
            User: <?php echo $order['Name']; ?> |
            Date: <?php echo $order['OrderDate']; ?>
        </div>

        <div class="card-body">

            <p><strong>Payment:</strong> <?php echo $order['PaymentMethod']; ?></p>
            <p><strong>Address:</strong> <?php echo $order['Address']; ?></p>
            <p><strong>Total:</strong> ₹<?php echo number_format($order['TotalAmount'], 2); ?></p>

            <h6>Items:</h6>

            <table class="table table-bordered">
                <tr>
                    <th>Book</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </tr>

<?php
$orderId = $order['OrderId'];

$items = $conn->query("
    SELECT Books.BookName,
           OrderItems.Price,
           OrderItems.quantity
    FROM OrderItems
    JOIN Books ON OrderItems.book_id = Books.BookId
    WHERE OrderItems.order_id = $orderId
");

if ($items && $items->num_rows > 0) {
    while ($item = $items->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$item['BookName']."</td>";
        echo "<td>₹".$item['Price']."</td>";
        echo "<td>".$item['quantity']."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No items found</td></tr>";
}
?>
            </table>

            <!-- Update Status -->
            <form method="POST" class="mt-3">
                <input type="hidden" name="order_id"
                       value="<?php echo $order['OrderId']; ?>">
                       <?php if ($order['Status'] != "Delivered") { ?>
    <!-- Show update form -->
<?php } else { ?>
    <p class="text-success">Order completed. Cannot modify.</p>
<?php } ?>

                <div class="row">
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="Pending" <?php if($order['Status']=="Pending") echo "selected"; ?>>Pending</option>
                            <option value="Shipped" <?php if($order['Status']=="Shipped") echo "selected"; ?>>Shipped</option>
                            <option value="Delivered" <?php if($order['Status']=="Delivered") echo "selected"; ?>>Delivered</option>
                            <option value="Cancelled"
<?php if($order['Status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>
                            <?php
$deliveryDate = date('d M Y', strtotime($order['OrderDate'] . ' +5 days'));
?>

                        </select>
                        <p>
    <strong>Estimated Delivery:</strong> <?php echo $deliveryDate; ?>
</p>
                    </div>

                    <div class="col-md-2">
                        <button type="submit"
                                name="update_status"
                                class="btn btn-primary">
                            Update
                        </button>
                    </div>
                </div>
            </form>

           <?php
$statusClass = "bg-warning text-dark";

if ($order['Status'] == "Shipped") {
    $statusClass = "bg-info text-white";
} elseif ($order['Status'] == "Delivered") {
    $statusClass = "bg-success";
}
?>

<?php if ($order['Status'] === "Delivered") { ?>

<div class="mt-3 text-end">
    <form method="POST"
          onsubmit="return confirm('Are you sure you want to permanently delete this delivered order?');">

        <input type="hidden"
               name="order_id"
               value="<?php echo $order['OrderId']; ?>">

        <button type="submit"
                name="delete_order"
                class="btn btn-danger btn-sm">
            🗑 Delete Completed Order
        </button>
    </form>
</div>

<?php } ?>
<?php
$progress = 33;

if ($order['Status'] == "Shipped") {
    $progress = 66;
} elseif ($order['Status'] == "Delivered") {
    $progress = 100;
}
?>

<div class="progress mt-2" style="height:8px;">
    <div class="progress-bar bg-success"
         role="progressbar"
         style="width: <?php echo $progress; ?>%;">
    </div>
</div>
        </div>
    </div>

<?php } ?>

    <a href="admin.php" class="btn btn-secondary">Back to Dashboard</a>

</div>

</body>
</html>