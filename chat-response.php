<?php
include 'config.php';

$message = strtolower($_POST['message']);

$author = "";
$price  = 100000;

// Detect price
if (preg_match('/under (\d+)/', $message, $match)) {
    $price = $match[1];
}

// Detect author from database
$result = $conn->query("SELECT DISTINCT Author FROM Books");
while ($row = $result->fetch_assoc()) {
    if (strpos($message, strtolower($row['Author'])) !== false) {
        $author = $row['Author'];
    }
}

// Build query
$query = "SELECT * FROM Books WHERE Price <= $price";

if (!empty($author)) {
    $query .= " AND Author='$author'";
}

$result = $conn->query($query);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "
        <div class='chat-book-card'>
            <img src='{$row['ImageUrl']}' width='60'>
            <div class='chat-book-info'>
                <strong>{$row['BookName']}</strong><br>
                <small>By {$row['Author']}</small><br>
                <b>₹{$row['Price']}</b><br>

                <button 
                    class='chat-cart-btn'
                    onclick='addToCart({$row['BookId']})'>
                    Add to Cart
                </button>
            </div>
        </div>
        ";
    }

} else {
    echo "Sorry 😔 No books found.";
}
?>