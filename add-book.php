<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bookName = $_POST['bookName'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $imageUrl = $_POST['imageUrl'];

    $stmt = $conn->prepare("INSERT INTO Books (BookName, Author, Price, ImageUrl) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $bookName, $author, $price, $imageUrl);
    $stmt->execute();

    header("Location: admin.php");
}
?>