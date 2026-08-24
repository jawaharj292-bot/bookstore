<?php
include 'config.php';

if(isset($_GET['id'])){
    $id=$_GET['id'];

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("DELETE FROM form where email=?");
        $stmt->bind_param("s", $id);
        
        if ($stmt->execute()) {
            echo "Record Deleted successfully";
        } else {
            echo "Error deleting record: " . $conn->error;
        }

        $stmt->close();
        $conn->close();

        header("Location: ex3.php");
        exit();
    } 
} else {
    echo"<h1>Wrong Request</h1>";
}
?>