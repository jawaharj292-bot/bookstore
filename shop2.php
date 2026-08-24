<?php
include 'config.php';

$result = $conn->query("SELECT * FROM Books ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#e6d2ad;">

<div class="container py-5">
    <div class="row">

        <?php
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
        ?>

            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card p-3 text-center shadow">

                    <img src="<?php echo $row['ImageUrl']; ?>"
                         class="img-fluid"
                         style="height:300px; object-fit:cover; border-radius:10px;">

                    <h5 class="mt-3">
                        <?php echo $row['BookName']; ?>
                    </h5>

                    <p class="fw-bold">
                        <?php echo $row['Author']; ?>
                    </p>

                    <h4>
                        $ <?php echo number_format($row['Price'], 2); ?>
                    </h4>

                </div>
            </div>

        <?php
            }
        } else {
            echo "<h4>No books found</h4>";
        }
        ?>
    
       

    </div>
</div>

</body>
</html>
  <?php
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
        ?>

           <!-- Product 1 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
             <img src="<?php echo $row['ImageUrl']; ?>"
                         class="img-fluid"
                         style="height:300px; object-fit:cover; border-radius:10px;">

              <div class="card-body">
                 <h5 class="mt-3">
                        <?php echo $row['BookName']; ?>
                    </h5>
                 <p class="fw-bold">
                        <?php echo $row['Author']; ?>
                    </p>
                 <h4>
                        $ <?php echo number_format($row['Price'], 2); ?>
                    </h4>
                <button class="btn btn-dark w-100">Add to Cart</button>
              </div>
            </div>
          </div>

        <?php
            }
        } else {
            echo "<h4>No books found</h4>";
        }
        ?>