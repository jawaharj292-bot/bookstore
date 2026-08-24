
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}
?>

<?php
include 'config.php';

/* -------- ORDER STATISTICS -------- */

// Total Orders
$totalOrdersResult = $conn->query("SELECT COUNT(*) AS total FROM Orders");
$totalOrders = $totalOrdersResult ? $totalOrdersResult->fetch_assoc()['total'] : 0;

// Total Revenue
$totalRevenueResult = $conn->query("SELECT SUM(TotalAmount) AS revenue FROM Orders");
$totalRevenue = $totalRevenueResult ? $totalRevenueResult->fetch_assoc()['revenue'] : 0;
if (!$totalRevenue) $totalRevenue = 0;

// Today's Orders
$todayOrdersResult = $conn->query("
    SELECT COUNT(*) AS today 
    FROM Orders 
    WHERE DATE(OrderDate) = CURDATE()
");
$todayOrders = $todayOrdersResult ? $todayOrdersResult->fetch_assoc()['today'] : 0;

// Pending Orders
$pendingOrdersResult = $conn->query("
    SELECT COUNT(*) AS pending 
    FROM Orders 
    WHERE Status = 'Pending'
");
$pendingOrders = $pendingOrdersResult ? $pendingOrdersResult->fetch_assoc()['pending'] : 0;

// Delivered Orders
$deliveredOrdersResult = $conn->query("
    SELECT COUNT(*) AS delivered 
    FROM Orders 
    WHERE Status = 'Delivered'
");
$deliveredOrders = $deliveredOrdersResult ? $deliveredOrdersResult->fetch_assoc()['delivered'] : 0;


/* -------- DASHBOARD COUNTS -------- */

// Total Books
$totalBooksResult = $conn->query("SELECT COUNT(*) AS total FROM Books");
$totalBooks = $totalBooksResult ? $totalBooksResult->fetch_assoc()['total'] : 0;

// Total Price Value
$totalValueResult = $conn->query("SELECT SUM(Price) AS totalValue FROM Books");
$totalValue = $totalValueResult ? $totalValueResult->fetch_assoc()['totalValue'] : 0;
if (!$totalValue) $totalValue = 0;

// Total Authors (Distinct)
$totalAuthorsResult = $conn->query("SELECT COUNT(DISTINCT Author) AS totalAuthors FROM Books");
$totalAuthors = $totalAuthorsResult ? $totalAuthorsResult->fetch_assoc()['totalAuthors'] : 0;

// Latest Book
$latestResult = $conn->query("SELECT BookName FROM Books ORDER BY created_at DESC LIMIT 1");
$latestBook = $latestResult->num_rows > 0 
              ? $latestResult->fetch_assoc()['BookName'] 
              : "No Books";

/* -------- INSERT BOOK -------- */
if (isset($_POST['addBook'])) {
    $bookName = $_POST['bookName'];
    $author   = $_POST['author'];
    $price    = $_POST['price'];
    $imageUrl = $_POST['imageUrl'];

    $stmt = $conn->prepare("INSERT INTO Books (BookName, Author, Price, ImageUrl) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $bookName, $author, $price, $imageUrl);
    $stmt->execute();
}

/* -------- DELETE BOOK -------- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Books WHERE BookId=$id");
}


/* -------- FETCH BOOK FOR EDIT -------- */
$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {

    $editMode = true;

    $id = $_GET['edit'];

    $result = $conn->query("SELECT * FROM Books WHERE BookId = $id");

    $editData = $result->fetch_assoc();
}


/* -------- UPDATE BOOK -------- */
if (isset($_POST['updateBook'])) {

    $id       = $_POST['bookId'];
    $bookName = $_POST['bookName'];
    $author   = $_POST['author'];
    $price    = $_POST['price'];
    $imageUrl = $_POST['imageUrl'];

    $stmt = $conn->prepare("UPDATE Books 
                            SET BookName=?, Author=?, Price=?, ImageUrl=? 
                            WHERE BookId=?");
    $stmt->bind_param("ssdsi", $bookName, $author, $price, $imageUrl, $id);
    $stmt->execute();
}
?>




<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: black;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
        }

        .sidebar a:hover {
            background: #343a40;
            color: white;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
        }

        /* Main content */
        .content {
            padding: 20px;
        }

        img {
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4> Book Admin</h4>
            <a href="admin">Dashboard</a>
            <a href="insert.php">Add Books</a>
            <a href="booklist.php">Manage Books</a>
            <a href="admin-orders.php">Manage Orders</a>
            <a href="admin-new-arrivals.php">New arrivals</a>
            <a href="logout.php">Logout</a>
            <a href="change-password.php">Change Password</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 content">

            <!-- Top Navbar -->
            <nav class="navbar navbar-light bg-white shadow-sm mb-4">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h5">
                        Admin Dashboard
                    </span>
                </div>
            </nav>

            <div class="row">


                <!-- DASHBOARD CARDS -->
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h6>Total Books</h6>
            <h3 class="text-primary"><?php echo $totalBooks; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h6>Total Value</h6>
            <h3 class="text-success">₹<?php echo number_format($totalValue, 2); ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h6>Total Authors</h6>
            <h3 class="text-warning"><?php echo $totalAuthors; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h6>Latest Book</h6>
            <h6 class="text-dark"><?php echo $latestBook; ?></h6>
        </div>
    </div>

</div>
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h6>Total Orders</h6>
            <h3 class="text-primary"><?php echo $totalOrders; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h6>Total Revenue</h6>
            <h3 class="text-success">₹<?php echo number_format($totalRevenue, 2); ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h6>Today's Orders</h6>
            <h3 class="text-warning"><?php echo $todayOrders; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h6>Pending Orders</h6>
            <h3 class="text-danger"><?php echo $pendingOrders; ?></h3>
        </div>
    </div>

</div>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow text-center p-3">
            <h6>Delivered Orders</h6>
            <h3 class="text-dark"><?php echo $deliveredOrders; ?></h3>
        </div>
    </div>

</div>
                

            </div>

        </div>

    </div>
</div>

</body>
</html>