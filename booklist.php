<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}
?>

<?php
include 'config.php';



/* -------- DELETE BOOK -------- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Books WHERE BookId=$id");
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
            height: 1000vh;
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
            <h4>📚 Book Admin</h4>
            <a href="admin.php">Dashboard</a>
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

               

                <!-- BOOK TABLE -->
                <div class="col-md-12">
                    <div class="card shadow p-4">
                        <h5>📖 Book List</h5>

                        <table class="table table-bordered table-hover text-center align-middle mt-3">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Author</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php
                            $result = $conn->query("SELECT * FROM Books  ORDER BY created_at DESC");

                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>".$row['BookId']."</td>";
                                echo "<td><img src='".$row['ImageUrl']."' width='60'></td>";
                                echo "<td>".$row['BookName']."</td>";
                                echo "<td>".$row['Author']."</td>";
                                echo "<td>₹".$row['Price']."</td>";
                              
                                echo "<td>
                                        <a href='insert.php?edit=".$row['BookId']."'
                                         class='btn btn-primary btn-sm'>Edit</a>
                                         <a href='booklist.php?delete=".$row['BookId']."'
                                        class='btn btn-danger btn-sm'
                                         onclick='return confirm(\"Delete this book?\")'>
                                      Delete
                                     </a>
                                     </td>";
                                echo "</tr>";
                            }
                            ?>

                            </tbody>
                        </table>

                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>