<?php
session_start();
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$id = (int)$_GET['id'];

/* -------- GET BOOK DETAILS -------- */
$stmt = $conn->prepare("SELECT * FROM Books WHERE BookId=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Book not found!";
    exit();
}

$book = $result->fetch_assoc();

/* -------- SUBMIT REVIEW -------- */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {

    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login to review');</script>";
    } else {

        $rating  = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $comment = $_POST['comment'];
        $userId  = $_SESSION['user_id'];

        $stmt = $conn->prepare("
            INSERT INTO Reviews (book_id, user_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiis", $id, $userId, $rating, $comment);
        $stmt->execute();
    }
}

/* -------- AVERAGE RATING -------- */
$avgResult = $conn->query("
    SELECT AVG(rating) as avgRating, COUNT(*) as totalReviews
    FROM Reviews
    WHERE book_id = $id
");

$avgData = $avgResult->fetch_assoc();
$avgRating = $avgData['avgRating'] ? round($avgData['avgRating'], 1) : 0;
$totalReviews = $avgData['totalReviews'];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $book['BookName']; ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f5f5f5; }

        .book-img {
            max-height:500px;
            object-fit:contain;
        }

        .price-box {
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        .add-cart-btn {
            background:#FFD814;
            border:none;
        }

        .buy-now-btn {
            background:#FFA41C;
            border:none;
        }

        .rating i {
            color:#f39c12;
        }

        .badge-stock {
            font-size:16px;
        }
        .image-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.main-book-img {
    width: 100%;
    max-height: 650px;
    object-fit: contain;
    transition: transform 0.4s ease;
}

.main-book-img:hover {
    transform: scale(1.05);
}
    </style>
</head>

<body>

<div class="container mt-5">
    <a href="shop.php" class="position-fixed top-0 start-0 m-4 btn btn-dark rounded-circle">
    <i class="bi bi-arrow-left"></i>
</a>

    <div class="row g-5">

        <!-- LEFT COLUMN : BOOK IMAGE -->
        <div class="col-md-6">

            <div class="image-box text-center">
                <img src="<?php echo $book['ImageUrl']; ?>"
                     class="main-book-img">
            </div>

        </div>


        <!-- RIGHT COLUMN : BOOK DETAILS -->
        <div class="col-md-6">

            <h2 class="fw-bold">
                <?php echo $book['BookName']; ?>
            </h2>

            <p class="text-muted fs-5">
                by <strong><?php echo $book['Author']; ?></strong>
            </p>

            <!-- Rating -->
            <div class="mb-2 text-warning fs-5">
                ★★★★☆
                <span class="text-dark ms-2">(4.5)</span>
            </div>

            <hr>

            <h3 class="text-danger fw-bold">
                ₹<?php echo number_format($book['Price'],2); ?>
            </h3>

            <p class="text-success fw-semibold">
                In Stock
            </p>

            <p class="text-muted">
                FREE Delivery within 3-5 days.
            </p>

            <div class="d-grid gap-2 mt-3">

                <form method="POST" action="add-to-cart.php">
                    <input type="hidden"
                           name="book_id"
                           value="<?php echo $book['BookId']; ?>">

                    <button class="btn btn-warning btn-lg">
                        Add to Cart
                    </button>
                </form>

                <a href="checkout.php"
                   class="btn btn-dark btn-lg">
                    Buy Now
                </a>

            </div>

            <hr class="mt-4">

            <h5>Description</h5>
            <p class="text-secondary">
                <?php echo nl2br($book['Description']); ?>
            </p>

        </div>

    </div>

</div>

    <!-- RELATED BOOKS SECTION -->
    <div class="mt-5">
        <h4 class="fw-bold">Related Books</h4>
        <div class="row mt-3">

            <?php
            $related = $conn->query("
                SELECT * FROM Books
                WHERE BookId != $id
                ORDER BY RAND()
                LIMIT 4
            ");

            while ($r = $related->fetch_assoc()) {
            ?>
                <div class="col-md-3 text-center">
                    <a href="book-details.php?id=<?php echo $r['BookId']; ?>">
                        <img src="<?php echo $r['ImageUrl']; ?>"
                             class="img-fluid rounded"
                             style="height:200px; object-fit:cover;">
                    </a>
                    <p class="mt-2 fw-semibold">
                        <?php echo $r['BookName']; ?>
                    </p>
                </div>
            <?php } ?>

        </div>
    </div>
    <div class="mt-5">

    <h4 class="fw-bold">Customer Reviews</h4>

    <p>
        <strong><?php echo $avgRating ?: 0; ?> ★</strong>
        (<?php echo $totalReviews; ?> reviews)
    </p>

    <hr>

    <!-- Review Form -->
    <!-- Review Form -->
<?php if (isset($_SESSION['user_id'])): ?>

<div class="card p-3 mb-4">
    <h5>Write a Review</h5>

    <form method="POST">
        <div class="mb-2">
            <label>Rating</label>
            <select name="rating" class="form-select" required>
                <option value="">Select Rating</option>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Average</option>
                <option value="1">1 - Poor</option>
            </select>
        </div>

        <div class="mb-2">
            <textarea name="comment"
                      class="form-control"
                      rows="3"
                      required></textarea>
        </div>

        <button type="submit"
                name="submit_review"
                class="btn btn-dark">
            Submit Review
        </button>
    </form>
</div>

<?php else: ?>

<p>Please <a href="login.php">login</a> to write a review.</p>

<?php endif; ?>
    <?php
$reviews = $conn->query("
    SELECT Reviews.*, Users.Name
    FROM Reviews
    JOIN Users ON Reviews.user_id = Users.UserId
    WHERE Reviews.book_id = $id
    ORDER BY Reviews.created_at DESC
");

if ($reviews->num_rows == 0) {
    echo "<p>No reviews yet.</p>";
}

while ($review = $reviews->fetch_assoc()) {
?>

    <div class="card p-3 mb-3 shadow-sm">
        <strong><?php echo $review['Name']; ?></strong>

        <div class="text-warning">
            <?php
            for ($i = 1; $i <= 5; $i++) {
                echo ($i <= $review['rating']) ? "★" : "☆";
            }
            ?>
        </div>

        <p class="mt-2"><?php echo $review['comment']; ?></p>

        <small class="text-muted">
            <?php echo $review['created_at']; ?>
        </small>
    </div>

<?php } ?>

</div>

</div>

</body>
</html>