<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}
?>

<?php
include 'config.php';

$editMode = false;
$editData = null;


/* -------- EDIT BOOK -------- */
if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM Books WHERE BookId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editData = $result->fetch_assoc();
}

/* -------- INSERT BOOK -------- */
if (isset($_POST['addBook'])) {
    $bookName    = $_POST['bookName'] ?? '';
    $author      = $_POST['author'] ?? '';
    $price       = $_POST['price'] ?? 0;
    $imageUrl    = $_POST['imageUrl'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("INSERT INTO Books (BookName, Author, Price, ImageUrl, Description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $bookName, $author, $price, $imageUrl, $description);
    $stmt->execute();
}

/* -------- UPDATE BOOK -------- */
if (isset($_POST['updateBook'])) {
    $id          = $_POST['bookId'] ?? 0;
    $bookName    = $_POST['bookName'] ?? '';
    $author      = $_POST['author'] ?? '';
    $price       = $_POST['price'] ?? 0;
    $imageUrl    = $_POST['imageUrl'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("UPDATE Books SET BookName=?, Author=?, Price=?, ImageUrl=?, Description=? WHERE BookId=?");
    $stmt->bind_param("ssdssi", $bookName, $author, $price, $imageUrl, $description, $id);
    $stmt->execute();
}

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

                <!-- ADD BOOK FORM -->
                <div class="col-md-12">
                    <div class="card shadow p-4">
                        <h5>➕ Add Book</h5>

                       <form method="POST" action="save-book.php">
                        <label class="mt-2">Book Description</label>
<textarea name="description"
          rows="4"
          class="form-control"><?php echo $editMode ? $editData['Description'] : ''; ?></textarea>




    <input type="hidden" name="bookId"
           value="<?php echo $editMode ? $editData['BookId'] : ''; ?>">

    <label>Book Name</label>
    <input type="text" name="bookName"
           value="<?php echo $editMode ? $editData['BookName'] : ''; ?>"
           required class="form-control">

    <label class="mt-2">Author</label>
    <input type="text" name="author"
           value="<?php echo $editMode ? $editData['Author'] : ''; ?>"
           required class="form-control">

    <label class="mt-2">Price</label>
    <input type="number" step="0.01" name="price"
           value="<?php echo $editMode ? $editData['Price'] : ''; ?>"
           required class="form-control">

    <label class="mt-2">Image URL</label>
    <input type="text" name="imageUrl"
           value="<?php echo $editMode ? $editData['ImageUrl'] : ''; ?>"
           required class="form-control">
    

    <?php if ($editMode) { ?>
        <button type="submit" name="updateBook"
                class="btn btn-warning mt-3 w-100">
            Update Book
        </button>
    <?php } else { ?>
        <button type="submit" name="addBook"
                class="btn btn-dark mt-3 w-100">
            Insert Book
        </button>
    <?php } ?>

</form>
                    </div>
                </div>

                
                
            </div>

        </div>

    </div>
</div>

</body>
</html>