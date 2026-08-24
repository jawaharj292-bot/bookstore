<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

/* Fetch User */
$user = $conn->query("SELECT * FROM users WHERE UserId=$userId")->fetch_assoc();

/* Update Profile */
if (isset($_POST['update_profile'])) {

    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    $stmt = $conn->prepare("UPDATE users SET Name=?, Email=?, phone=?, address=? WHERE UserId=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $address, $userId);
    $stmt->execute();

    header("Location: profile.php");
    exit();
}

/* Order Stats */
$totalOrdersR = $conn->query("SELECT COUNT(*) as total FROM Orders WHERE UserId=$userId");
$totalOrders  = $totalOrdersR ? $totalOrdersR->fetch_assoc()['total'] : 0;

$pendingOrdersR = $conn->query("SELECT COUNT(*) as total FROM Orders WHERE UserId=$userId AND Status='Pending'");
$pendingOrders  = $pendingOrdersR ? $pendingOrdersR->fetch_assoc()['total'] : 0;

$deliveredOrdersR = $conn->query("SELECT COUNT(*) as total FROM Orders WHERE UserId=$userId AND Status='Delivered'");
$deliveredOrders  = $deliveredOrdersR ? $deliveredOrdersR->fetch_assoc()['total'] : 0;

/* Recent Orders */
$recentOrders = $conn->query("
    SELECT * FROM Orders 
    WHERE UserId=$userId 
    ORDER BY OrderDate DESC 
    LIMIT 3
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .profile-card {
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .stat-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }

        .recent-order {
            border-left: 4px solid #000;
            padding-left: 10px;
            margin-bottom: 10px;
        }

        <style>
body.dark-mode {
    background-color: #121212 !important;
    color: #ffffff !important;
}

body.dark-mode .card {
    background-color: #1e1e1e;
    color: white;
}

body.dark-mode .stat-box {
    background-color: #2a2a2a;
}

body.dark-mode .form-control {
    background-color: #2a2a2a;
    color: white;
    border: 1px solid #444;
}

body.dark-mode .form-control:focus {
    background-color: #2a2a2a;
    color: white;
}

.dark-toggle {
    position: fixed;
    top: 20px;
    right: 20px;
    background: black;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 20px;
    cursor: pointer;
    z-index: 9999;
}

.back-arrow {
    position: fixed;
    top: 20px;
    left: 20px;
    background: #000;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    text-decoration: none;
    z-index: 9999;
    transition: 0.2s;
}

.back-arrow:hover {
    background: #333;
}
</style>
    </style>
</head>

<body class="bg-light">

<button class="dark-toggle" onclick="toggleDarkMode()">
    Dark Mode
</button>
<a href="home.php" class="back-arrow">
    ← Back to Home
</a>

<div class="container mt-5">
    <div class="row">

        <!-- LEFT PROFILE SUMMARY -->
        <div class="col-md-4">
            <div class="card profile-card p-4 text-center">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     width="100" class="mb-3">

                <h4><?php echo $user['Name']; ?></h4>
                <p class="text-muted"><?php echo $user['Email']; ?></p>

                <hr>

                <div class="row">
                    <div class="col-4">
                        <div class="stat-box">
                            <h6><?php echo $totalOrders; ?></h6>
                            <small>Total</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h6><?php echo $pendingOrders; ?></h6>
                            <small>Pending</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h6><?php echo $deliveredOrders; ?></h6>
                            <small>Delivered</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-8">

            <!-- Update Profile -->
            <div class="card profile-card p-4 mb-4">
                <h5 class="mb-3">Update Profile</h5>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" name="name"
                                   value="<?php echo $user['Name']; ?>"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="email" name="email"
                                   value="<?php echo $user['Email']; ?>"
                                   class="form-control" required>
                        </div>
                    </div>

                    <label class="mt-3">Phone</label>
                   <input type="text" name="phone"
       value="<?php echo $user['Phone'] ?? ''; ?>"
       class="form-control">
                           <label class="mt-3">Address</label>

<textarea name="address"
          class="form-control"><?php echo $user['Address'] ?? ''; ?></textarea>
                    <button type="submit"
                            name="update_profile"
                            class="btn btn-dark mt-3">
                        Save Changes
                    </button>
                </form>
            </div>

            <!-- Recent Orders -->
            <div class="card profile-card p-4">
                <h5 class="mb-3">Recent Orders</h5>

                <?php
                if ($recentOrders->num_rows > 0) {
                    while ($order = $recentOrders->fetch_assoc()) {

                        echo "<div class='recent-order'>";
                        echo "<strong>Order #".$order['OrderId']."</strong>";
                        echo "<br>Total: ₹".$order['TotalAmount'];
                        echo "<br>Status: <span class='badge bg-dark'>".$order['Status']."</span>";
                        echo "<br><small>".$order['OrderDate']."</small>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No recent orders.</p>";
                }
                ?>

                <a href="order-history.php" class="btn btn-outline-dark btn-sm mt-2">
                    View All Orders
                </a>

            </div>

        </div>
    </div>
</div>


<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("darkMode", "enabled");
    } else {
        localStorage.setItem("darkMode", "disabled");
    }
}

// Keep mode after refresh
if (localStorage.getItem("darkMode") === "enabled") {
    document.body.classList.add("dark-mode");
}
</script>
</body>
</html>