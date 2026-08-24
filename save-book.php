<?php
include 'config.php';

/* -------- INSERT BOOK -------- */
if (isset($_POST['addBook'])) {

    $bookName    = $_POST['bookName'] ?? '';
    $author      = $_POST['author'] ?? '';
    $price       = $_POST['price'] ?? 0;
    $imageUrl    = $_POST['imageUrl'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("
        INSERT INTO Books 
        (BookName, Author, Price, ImageUrl, Description) 
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssdss",
        $bookName,
        $author,
        $price,
        $imageUrl,
        $description
    );

    $stmt->execute();

    header("Location: admin.php");
    exit();
}


/* -------- UPDATE BOOK -------- */
if (isset($_POST['updateBook'])) {

    $id          = $_POST['bookId'] ?? 0;
    $bookName    = $_POST['bookName'] ?? '';
    $author      = $_POST['author'] ?? '';
    $price       = $_POST['price'] ?? 0;
    $imageUrl    = $_POST['imageUrl'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("
        UPDATE Books SET 
        BookName=?,
        Author=?,
        Price=?,
        ImageUrl=?,
        Description=?
        WHERE BookId=?
    ");

    $stmt->bind_param(
        "ssdssi",
        $bookName,
        $author,
        $price,
        $imageUrl,
        $description,
        $id
    );

    $stmt->execute();

    header("Location: admin.php");
    exit();
}
?>