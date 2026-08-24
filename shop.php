<?php
session_start();
include 'config.php';

/* -------- PAGINATION -------- */

// Number of books per page
$limit = 8;

// Current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Starting record
$start = ($page - 1) * $limit;

// Get total number of books
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM Books");
$totalBooks = $totalResult->fetch_assoc()['total'];

// Total pages
$totalPages = ceil($totalBooks / $limit);


$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? [];
$maxPrice = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? '';
?>

<?php


$query = "SELECT * FROM Books WHERE 1=1";

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $query .= " AND (BookName LIKE '%$search%' OR Author LIKE '%$search%')";
}

if (!empty($category)) {
    $cats = array_map([$conn, 'real_escape_string'], $category);
    $catList = "'" . implode("','", $cats) . "'";
    $query .= " AND Category IN ($catList)";
}

if (!empty($maxPrice)) {
    $maxPrice = (float)$maxPrice;
    $query .= " AND Price <= $maxPrice";
}

if ($sort == "low") {
    $query .= " ORDER BY Price ASC";
} elseif ($sort == "high") {
    $query .= " ORDER BY Price DESC";
} else {
    $query .= " ORDER BY created_at DESC";
}
$query .= " LIMIT $start, $limit";
$result = $conn->query($query);?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop - Book Crab</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: wheat;
      overflow-x: hidden;
    }

    /* Title */
    .page-title {
      font-weight: 700;
      letter-spacing: 1px;
    }

    /* Filter box */
    .filter-box {
      background: rgb(223, 205, 171);
      border-radius: 15px;
      padding: 18px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.12);
    }

    .filter-box h6 {
      font-weight: 700;
      margin-bottom: 12px;
    }

    /* Product Card */
    

    /* Sort + Search */
    .top-bar {
      background: rgba(255,255,255,0.4);
      border-radius: 15px;
      padding: 15px;
      box-shadow: 0 5px 12px rgba(0,0,0,0.1);
    }

    /* Buttons */
    .btn-dark {
      border-radius: 12px;
    }

    /* Pagination */
    .page-link {
      color: black;
      border-radius: 10px;
    }

    .page-item.active .page-link {
      background: black;
      border-color: black;
    }
    .img-box {
      position: relative;
      width: 100%;
      max-width: 250px;
      margin: auto;
      overflow: hidden;
      border-radius: 0.5rem;
    }

    .img-box img {
      width: 100%;
      height: auto;
      border-radius: 1.5rem;
    }

    .img-box .btn-slide {
      position: absolute;
      bottom: -60px;
      left: 50%;
      transform: translateX(-50%);
      width: 100%;
      transition: bottom 0.4s ease;
    }

    .img-box:hover .btn-slide { bottom: 5px; }

    /* Mobile adjustments */
    @media (max-width: 576px) {
      .product-card img {
        height: 200px;
      }
      .top-bar {
        padding: 12px;
      }
    }
  </style>
</head>

<body>

  <!-- HEADER SIMPLE -->
  <div class="container py-4">
    <a href="home.php" class="position-fixed top-0 start-0 m-4 btn btn-dark rounded-circle">
    <i class="bi bi-arrow-left"></i>
</a>
    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <h2 class="page-title mb-0">SHOP NOW</h2>
      
 
      <?php
       $count = 0;
        if (isset($_SESSION['cart'])) {
      $count = array_sum($_SESSION['cart']);
       }
?>
<?php
if (isset($_SESSION['user'])) {
    echo "Welcome, " . $_SESSION['user'];
    echo " | <a href='logout2.php'>Logout</a>";
} else {
    echo "<a href='login.php'>Login</a> | <a href='register.php'>Register</a>";
}
?>

<a href="cart.php" class="btn btn-warning">
    Cart (<?php echo $count; ?>)
</a>

      <!-- Mobile Filter Button -->
      <button class="btn btn-dark d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileFilters">
        <i class="bi bi-funnel-fill"></i> Filters
      </button>
    </div>
  </div>

  <div class="container pb-5">
<form method="GET">

    <div class="row g-4">

      <!-- LEFT FILTER (Desktop) -->
      <div class="col-lg-3 d-none d-lg-block">
        <div class="filter-box sticky-top" style="top:90px;">
          <h5 class="fw-bold mb-3"><i class="bi bi-funnel"></i> Filters</h5>

          <!-- Category -->
          <h6>Category</h6>
          <div class="form-check">
           <input class="form-check-input" type="checkbox" 
       name="category[]" value="classic">
            <label class="form-check-label" for="cat1">classic</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" 
       name="category[]" value="romance">
            <label class="form-check-label" for="cat2">Romance</label>
          </div>
          <div class="form-check">
           <input class="form-check-input" type="checkbox" 
       name="category[]" value="comics">
            <label class="form-check-label" for="cat3">Comics</label>
          </div>
          <div class="form-check mb-3">
           <input class="form-check-input" type="checkbox" 
       name="category[]" value="drama">
            <label class="form-check-label" for="cat4">drama</label>
          </div>

          <!-- Price -->
          <h6>Price Range</h6>
          <input type="number" 
       name="max_price" 
       class="form-control"
       value="<?php echo htmlspecialchars($maxPrice); ?>"
       placeholder="Enter max price">
          <p class="small mb-3">Up to <b>$50</b></p>

          <!-- Rating -->
          <h6>Rating</h6>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="rating" id="r1">
            <label class="form-check-label" for="r1">4★ & above</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="rating" id="r2">
            <label class="form-check-label" for="r2">3★ & above</label>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="rating" id="r3">
            <label class="form-check-label" for="r3">2★ & above</label>
          </div>

          <button class="btn btn-dark w-100 mt-2" type="submit">
  Apply Filters
</button>
          <a href="shop.php" class="btn btn-outline-dark w-100 mt-2">
  Reset
</a>
        </div>
        
      </div>
      

      <!-- RIGHT PRODUCTS -->
      <div class="col-lg-9">

        <!-- Search + Sort Bar -->
        
          <div class="row g-3 align-items-center">
            <div class="col-12 col-md-7">
              <div class="input-group">
                <span class="input-group-text bg-dark text-white">
                  <i class="bi bi-search"></i>
                </span>
                <input type="text" 
       name="search"
       value="<?php echo htmlspecialchars($search); ?>"
       class="form-control"
       placeholder="Search books...">
              </div>
            </div>

            <div class="col-12 col-md-5">
              <select class="form-select" name="sort">
    <option value="">Sort By: Default</option>
    <option value="low" <?= $sort=='low'?'selected':'' ?>>Price: Low to High</option>
    <option value="high" <?= $sort=='high'?'selected':'' ?>>Price: High to Low</option>
    <option value="new" <?= $sort=='new'?'selected':'' ?>>Newest</option>
</select>
            </div>
          </div>
</form>


        <!-- Products Grid -->
        <div class="row g-4">

           <?php
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
        ?>

           <!-- Product 1 -->
          <div class="col-sm-3 mt-5 ">
                <div class="text-center img-box"  id="z">
                  <a href="book-details.php?id=<?php echo $row['BookId']; ?>">
    <img src="<?php echo $row['ImageUrl']; ?>"
         class="img-fluid"
         style="height:300px; object-fit:cover; border-radius:10px;">
</a>

     
                 
                  <form method="POST" action="add-to-cart.php">
                   <input type="hidden" name="book_id" value="<?php echo $row['BookId']; ?>">
                     <button class="btn btn-dark btn-slide " style="width: 100%;">ADD TO CART</button>
                   </form>
             </div>
                    <h5 class="mt-3">
                        <?php echo $row['BookName']; ?>
                    </h5>
                    <p class="fw-bold">
                        <?php echo $row['Author']; ?>
                    </p>
                    <div class="item-price ms-3" id="text"><h4>
                         <?php echo number_format($row['Price'], 2); ?>
                    </h4></div>
        </div>
         <?php
            }
        } else {
            echo "<h4>No books found</h4>";
        }
        ?>

        <!-- Pagination -->
      <div class="d-flex justify-content-center mt-5">
    <nav>
        <ul class="pagination">

            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link"
                       href="?page=<?php echo $page - 1; ?>">
                       Previous
                    </a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                    <a class="page-link"
                       href="?page=<?php echo $i; ?>">
                       <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link"
                       href="?page=<?php echo $page + 1; ?>">
                       Next
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </nav>
</div>

      </div>
    </div>
       

        </div>

        
		
	
       
	
  </div>

  <!-- OFFCANVAS FILTERS (Mobile) -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileFilters">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title"><i class="bi bi-funnel"></i> Filters</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
      <div class="filter-box">

        <h6>Category</h6>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="mcat1">
          <label class="form-check-label" for="mcat1">Fiction</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="mcat2">
          <label class="form-check-label" for="mcat2">Business</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="mcat3">
          <label class="form-check-label" for="mcat3">Comics</label>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="mcat4">
          <label class="form-check-label" for="mcat4">Self Help</label>
        </div>

        <h6>Price Range</h6>
        <input type="range" class="form-range" min="0" max="100" value="50">
        <p class="small mb-3">Up to <b>$50</b></p>

        <h6>Rating</h6>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="mrating" id="mr1">
          <label class="form-check-label" for="mr1">4★ & above</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="mrating" id="mr2">
          <label class="form-check-label" for="mr2">3★ & above</label>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="radio" name="mrating" id="mr3">
          <label class="form-check-label" for="mr3">2★ & above</label>
        </div>

        <button class="btn btn-dark w-100 mt-2" data-bs-dismiss="offcanvas">Apply Filters</button>
        <button class="btn btn-outline-dark w-100 mt-2">Reset</button>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <?php include 'chatbot.php'; ?>
</body>
</html>
