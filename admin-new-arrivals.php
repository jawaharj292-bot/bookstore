<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

/* Insert New Arrival */
if (isset($_POST['add_new_arrival'])) {

    $name        = $_POST['book_name'];
    $author      = $_POST['author'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $image       = $_POST['image_url'];
    $release     = $_POST['release_datetime'];

    $stmt = $conn->prepare("
        INSERT INTO new_arrivals
        (book_name, author, description, price, image_url, release_datetime)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("sssdss",
        $name,
        $author,
        $description,
        $price,
        $image,
        $release
    );

    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Arrival</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
        <a href="admin.php" class="btn btn-secondary">Back to Dashboard</a>

    <h3>Add New Arrival</h3>

    <form method="POST">

        <label>Book Name</label>
        <input type="text" name="book_name" class="form-control" required>

        <label class="mt-2">Author</label>
        <input type="text" name="author" class="form-control" required>

        <label class="mt-2">Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>

        <label class="mt-2">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>

        <label class="mt-2">Image URL</label>
        <input type="text" name="image_url" class="form-control" required>

        <label class="mt-2">Release Date & Time</label>
        <input type="datetime-local" name="release_datetime" class="form-control" required>

        <button name="add_new_arrival" class="btn btn-dark mt-3">
            Add New Arrival
        </button>
    </form>

</div>
</body>
</html>