<?php
include 'config.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM Books WHERE BookId = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?success=Book deleted successfully");
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
}
?>