<?php
include 'config.php';

/* 🔥 AUTO RELEASE SYSTEM */
$conn->query("
    UPDATE Books 
    SET is_released=1 
    WHERE is_new_arrival=1 
    AND release_datetime <= NOW()
");
 

$expired = $conn->query("
    SELECT * FROM new_arrivals
    WHERE release_datetime <= NOW()
");

while ($book = $expired->fetch_assoc()) {

    $stmt = $conn->prepare("
        INSERT INTO Books (BookName, Author, Price, ImageUrl, Description)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("ssdss",
        $book['book_name'],
        $book['author'],
        $book['price'],
        $book['image_url'],
        $book['description']
    );

    $stmt->execute();

    $conn->query("DELETE FROM new_arrivals WHERE id=".$book['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Book Crab</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  
  <style>
    body {
      background-color: wheat;
      overflow-x: hidden;
    }

    /* Header */
    header i {
      color: rgb(66, 63, 56);
    }
    /* Social & Header Text */
    #q { color: rgb(66, 63, 56); }
    #text {
      font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
      color: gray;
    }

    /* Navbar search */
    .search-box {
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.4s ease;
    }

    .search-input {
      width: 0;
      opacity: 0;
      border: none;
      border-bottom: 2px solid transparent;
      background: transparent;
      color: #333;
      font-size: 1rem;
      transition: all 0.4s ease;
    }

    .search-box:hover .search-input,
    .search-input:focus {
      width: 180px;
      opacity: 1;
      padding: 5px 10px;
      border-bottom: 2px solid black;
    }

    .search-btn {
      background-color: black;
      border: none;
      color: white;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      transition: 0.3s;
    }

    .search-btn:hover {
      transform: rotate(360deg);
    }
    .nav-link {
      position: relative;
      transition: color 0.3s ease;
    }
    .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0;
      height: 2px;
      background-color: black; 
      transition: width 0.3s ease;
    }
    .nav-link:hover::after,
    .nav-link.active::after {
		margin-left: 25%;
      width: 50%;
    }

    
    #prev
    {
      margin-top: 300px;
      color: black;
    }

    /* Carousel section */
    .carousel-item img {
      height: 700px;
      object-fit: cover;
      border-radius: 20px;
    }
    .carousel {
      max-width: 1200px;
      margin: 80px auto;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    .carousel-caption {
      background: rgba(0, 0, 0, 0.45);
      border-radius: 10px;
      padding: 15px;
    }
    /* Image Hover Button */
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
      border-radius: 0.5rem;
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

    /* Arrow Button */
    .arrow-btn { transition: all 0.3s ease; }
    .arrow-btn span {
      display: inline-block;
      transition: transform 0.3s ease;
    }
    .arrow-btn:hover span { transform: translateX(6px); }

    /* Icon row */
    #icons{
      background-color: wheat;
    }

    /* Footer */
    footer {
      background-color: #222;
      color: white;
    }

    footer a {
      color: white;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }
    /* logo */
    #logo
    {
      text-align: center;
    }
    
    #logo:hover{
       transform: translateY(-5px);
    transition: 0.3s;
      
    }
    #new
    {
        font-family: 'Indie Flower', cursive;
    }
    #z
    {
        background-color: rgb(223, 205, 171);

    }


#chatToggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: black;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    z-index: 99999;
}

#chatToggle:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 25px rgba(0,0,0,0.4);
}

#chatBox {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 350px;
    height: 450px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    overflow: hidden;

    opacity: 0;
    transform: translateY(30px) scale(0.95);
    pointer-events: none;

    transition: all 0.3s ease-in-out;
    z-index: 99999;
}

#chatBox.active {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
}


#chatHeader {
    background: #000;
    color: white;
    padding: 10px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
}

#chatMessages {
    flex: 1;
    padding: 10px;
    overflow-y: auto;
    background: #f5f5f5;
}

.user-msg {
    text-align: right;
    margin: 5px 0;
}

.bot-msg {
    text-align: left;
    margin: 5px 0;
}

.user-msg span {
    background: #000;
    color: white;
    padding: 6px 10px;
    border-radius: 15px;
    display: inline-block;
}

.bot-msg span {
    background: #e0e0e0;
    padding: 6px 10px;
    border-radius: 15px;
    display: inline-block;
}

#chatForm {
    display: flex;
    border-top: 1px solid #ddd;
}

#chatForm input {
    flex: 1;
    border: none;
    padding: 10px;
    outline: none;
}

#chatForm button {
    background: black;
    color: white;
    border: none;
    padding: 10px 15px;
}



.chat-book-card {
    display: flex;
    gap: 10px;
    align-items: center;
    background: white;
    padding: 8px;
    border-radius: 8px;
    margin-bottom: 5px;
}

.chat-book-card img {
    border-radius: 5px;
}



.dots::after {
    content: '';
    animation: dots 1.5s steps(3, end) infinite;
}

@keyframes dots {
    0% { content: ''; }
    33% { content: '.'; }
    66% { content: '..'; }
    100% { content: '...'; }
}

.chat-cart-btn {
    margin-top: 5px;
    background: black;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
    cursor: pointer;
}

.chat-cart-btn:hover {
    background: #333;
}
    

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .carousel-item img {
        height: 400px;
      }
      .carousel-caption-custom h1 {
        font-size: 1.5rem;
      }
      .carousel-caption-custom p {
        font-size: 0.9rem;
      }
      .search-input {
        width: 120px !important;
      }
      .search-btn {
        width: 36px;
        height: 36px;
      }
      @media (max-width: 768px) {
      header h5 i { font-size: 1rem; }
      .search-input { width: 120px !important; }
      .search-btn { width: 36px; height: 36px; }
      #w { margin-left: 0; }
    }
    }

    /* ===== Text Animation ===== */
.fade-up {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 1s ease forwards;
}

.fade-delay-1 { animation-delay: 0.3s; }
.fade-delay-2 { animation-delay: 0.6s; }
.fade-delay-3 { animation-delay: 0.9s; }
.fade-delay-4 { animation-delay: 1.2s; }

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
  </style>
</head>
<body>
  <!-- Header -->
  <header class="py-3 border-bottom">
    <div class="container-fluid">
      <div class="row align-items-center text-center text-md-start ">
        <div class="col-md-4 mb-2 mb-md-0">
          <h5>
            <i class="bi bi-facebook me-2"></i>
            <i class="bi bi-instagram me-2"></i>
            <i class="bi bi-whatsapp me-2"></i>
            <i class="bi bi-twitter"></i>
          </h5>
        </div>

        <div class="col-md-4 mb-2 mb-md-0 text-center">
          <img src="logo (2).png" alt="Logo" style="width: 40px; height: 40px" />
          <h3 class="d-inline ms-2">Book <b>CRAB</b></h3>
        </div>

        <div class="col-md-4 text-md-end">
           <a href="register.php" class="btn btn-info">
    Account
</a>
           <a href="cart.php" class="btn btn-warning">
    Cart 
</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light border-top border-bottom sticky-top " id="icons">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold d-lg-none">Menu</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarMenu"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarMenu">
        <ul class="navbar-nav text-center">
          <li class="nav-item"><a class="nav-link  active me-3" href="home.php">HOME</a></li>
          <li class="nav-item"><a class="nav-link  me-3" href="categories.php">BOOK CATEGORIES</a></li>
          <li class="nav-item"><a class="nav-link me-3" href="shop.php">SHOP NOW</a></li>
          <li class="nav-item"><a class="nav-link   me-3" href="about.php">ABOUT US</a></li>
          <li class="nav-item"><a class="nav-link me-3" href="profile.php">PROFILE</a></li>
        </ul>
      </div>

      <div class="d-none d-lg-block me-3">
        <div class="search-box">
          <input type="text" class="search-input" placeholder="Search here..." />
          <button class="search-btn"><i class="bi bi-search"></i></button>
        </div>
      </div>
    </div>
  </nav>

  <!-- Carousel -->
 <div class="container-fluid px-0 my-5">
  <div id="uniqueCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <div class="carousel-inner">

      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img src="home first.png" class="d-block w-100 img-fluid" alt="Slide 1">
        <div class="carousel-caption d-none d-md-block">
          <h3 class="fw-bold">Find your next read</h3>
          <p>Curated book collection for every reader</p>
          <button type="button" class="btn btn-outline-light">Explore Collection</button>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <img src="secon.png" class="d-block w-100 img-fluid" alt="Slide 2">
      </div>

      <!-- Slide 3 -->
      <div class="carousel-item">
        <img src="discount.png" class="d-block w-100 img-fluid" alt="Slide 3">
        <div class="carousel-caption d-none d-md-block">
          <h5 class="fw-bold">Discount book</h5>
          <p>up-to 50% offer</p>
        </div>
      </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#uniqueCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#uniqueCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#uniqueCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#uniqueCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#uniqueCarousel" data-bs-slide-to="2"></button>
    </div>

  </div>
</div>

  <!-- categories-->
  <div class="container " >
   <div class="row">
     <div class=" col-12 col-md-6 col-lg-3  " id="logo">

        <img class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://img.freepik.com/premium-vector/drama-literary-genre-book-icon-flat-illustration-drama-literary-genre-book-vector-icon-isolated-white-background_98396-49471.jpg" alt="">
      
      
     </div>
      
     <div class=" col-12 col-md-6 col-lg-3 " id="logo" >
      <img  class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRko_ORHclkz8uoNb664cKJvwIVfb-u-fWAQXdpkAadmHGYSxxq6ZMOvhFfTrrhY3FAFOE&usqp=CAU" alt="">

      
     </div>
        
     <div class=" col-12 col-md-6 col-lg-3" id="logo" >
      <img  class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://img.freepik.com/premium-vector/3d-style-vector-illustration_1149263-18066.jpg?semt=ais_hybrid&w=740&q=80">
      
     </div>
     <div class=" col-12 col-md-6 col-lg-3 " id="logo">
      <img class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://c8.alamy.com/comp/2D4NC3W/classic-literary-book-icon-flat-illustration-of-classic-literary-book-vector-icon-for-web-design-2D4NC3W.jpg" alt="">

      
     </div>
    </div> 
  </div>
  <!-- FEATURED BOOKS -->
  <section class="container my-5">
    <p class="text-center mb-1" data-aos="fade-right" id="text">
        SOME QUALITY ITEMS
    </p>

    <h2 class="text-center mb-5" data-aos="fade-left">
        Featured Books
    </h2>

    <div class="row g-4 justify-content-center" data-aos="fade-up">

        <?php
        include 'config.php';

        // 🔥 Only 4 books
        $result = $conn->query("SELECT * FROM Books ORDER BY BookId DESC LIMIT 4");

        while ($row = $result->fetch_assoc()) {
        ?>

        

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 text-center">

            <div class="img-box p-3 shadow" id="z">
                <img src="<?php echo $row['ImageUrl']; ?>" 
                     class="img-fluid"
                     style="height:250px; object-fit:cover;" 
                     alt="">

                <!-- Add to Cart Button -->
                <a href="add-to-cart.php?id=<?php echo $row['BookId']; ?>" 
                   class="btn btn-dark btn-slide">
                    ADD TO CART
                </a>
            </div>

            <h5 class="mt-4" id="text">
                <b><?php echo $row['BookName']; ?></b>
            </h5>

            <p><?php echo $row['Author']; ?></p>

            <h5 class="text-dark">
                ₹<?php echo $row['Price']; ?>
            </h5>

            <!-- View Details -->
            <a href="book-details.php?id=<?php echo $row['BookId']; ?>" 
               class="btn btn-outline-dark btn-sm mt-2">
                View Details
            </a>

        </div>

        <?php } ?>

    </div>
</section>


  <!-- VIEW ALL BUTTON -->
  <div class="text-center mb-5">
    <a href="shop.php">
      <button class="btn btn-dark arrow-btn">
        View All Products <span><i class="bi bi-arrow-right"></i></span>
      </button>
    </a>
  </div>
  <!--NEW ARRIVAL-->
 <?php
$newArrivals = $conn->query("
    SELECT * FROM new_arrivals
    WHERE release_datetime > NOW()
    ORDER BY release_datetime ASC
    LIMIT 3
");
?>

<?php if ($newArrivals->num_rows > 0) { ?>

<div class="container-fluid mt-5 py-5" id="new">
  <div id="newArrivalHero" class="carousel slide carousel-fade"
       data-bs-ride="carousel"
       data-bs-interval="4000">

    <div class="carousel-inner">

<?php
$active = true;
while ($book = $newArrivals->fetch_assoc()) {
?>

<div class="carousel-item <?php if($active){echo 'active'; $active=false;} ?>">
  <div class="row align-items-center justify-content-center text-center text-lg-start">

    <!-- LEFT CONTENT -->
    <div class="col-12 col-md-6 col-lg-5 mt-4">

     <h3 class="mt-3 fw-bold fade-up">
    Introducing <?php echo $book['book_name']; ?>
</h3>

<h5 class="mt-3 text-muted fade-up fade-delay-1">
    BY <?php echo $book['author']; ?>
</h5>

<h4 class="mt-4 fade-up fade-delay-2">
    A<u>BOU</u>T
</h4>

<p class="mt-3 fade-up fade-delay-3">
    <b><?php echo $book['book_name']; ?></b><br>
    <?php echo substr($book['description'],0,200); ?>...
</p>

<div class="fade-up fade-delay-3">
    <h5 class="mt-3 text-danger">Release In:</h5>
    <div id="countdown<?php echo $book['id']; ?>" 
         class="fs-5 fw-bold"></div>
</div>

<button class="btn btn-outline-dark mt-3 fade-up fade-delay-4">
    Pre-Order ₹<?php echo $book['price']; ?>
</button>

    </div>

    <!-- RIGHT IMAGE (BIGGER) -->
    <div class="col-12 col-md-6 col-lg-6 mt-5 mb-5 text-center">
      <img
        src="<?php echo $book['image_url']; ?>"
        class="img-fluid shadow-lg rounded"
        style="max-height: 550px; width: auto;">
    </div>

  </div>
</div>

<!-- Countdown Script -->
<script>
var countDownDate<?php echo $book['id']; ?> =
    new Date("<?php echo $book['release_datetime']; ?>").getTime();

var x<?php echo $book['id']; ?> = setInterval(function() {

var now = new Date().getTime();
var distance = countDownDate<?php echo $book['id']; ?> - now;

var days = Math.floor(distance / (1000 * 60 * 60 * 24));
var hours = Math.floor((distance % (1000 * 60 * 60 * 24))
             / (1000 * 60 * 60));
var minutes = Math.floor((distance % (1000 * 60 * 60))
             / (1000 * 60));

document.getElementById("countdown<?php echo $book['id']; ?>")
.innerHTML = days + "d " + hours + "h " + minutes + "m ";

if (distance < 0) {
    clearInterval(x<?php echo $book['id']; ?>);
    document.getElementById("countdown<?php echo $book['id']; ?>")
    .innerHTML = "Now Available!";
}

}, 1000);
</script>

<?php } ?>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#newArrivalHero"
            data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#newArrivalHero"
            data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

  </div>
</div>

<?php } ?>

 
 
  


  <!--  Icons -->
  <div class="container-fluid py-4" >
    <div class="row text-center">
      <div class="col-6 col-md-3 mb-4" data-aos="fade-right">
        <img src="https://cdn-icons-png.flaticon.com/512/9198/9198191.png" width="80px" />
        <h6>Cash on Delivery</h6>
      </div>
      <div class="col-6 col-md-3 mb-4" data-aos="fade-up">
        <img src="https://cdn-icons-png.flaticon.com/512/225/225993.png" width="80px" />
        <h6>Library</h6>
      </div>
      <div class="col-6 col-md-3 mb-4" data-aos="fade-down">
        <img src="https://cdn-icons-png.flaticon.com/512/8148/8148456.png" width="80px" />
        <h6>Trustable</h6>
      </div>
      <div class="col-6 col-md-3 mb-4" data-aos="fade-left">
        <img src="https://cdn-icons-png.flaticon.com/512/6453/6453936.png" width="80px" />
        <h6>Secure Payment</h6>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="pt-5 pb-3">
    <div class="container-fluid">
      <div class="row text-center text-md-start">
        <div class="col-md-4 mb-4">
          <h5><b>ABOUT US</b></h5>
          <p>
            Welcome to Book Crab — a place for book lovers to discover a wide variety of titles across all genres,
            handpicked to suit every reader's taste.
          </p>
          <a href="#">Learn more</a>
        </div>
        <div class="col-md-4 mb-4">
          <h5><b>NAVIGATION</b></h5>
          <ul class="list-unstyled">
            <li><a href="#">Home</a></li>
            <li><a href="#">Book Author</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Team</a></li>
          </ul>
        </div>
        <div class="col-md-4 mb-4">
          <h5><b>CONTACT</b></h5>
          <form>
            <input type="text" class="form-control mb-2" placeholder="Name" />
            <input type="email" class="form-control mb-2" placeholder="Email" />
            <textarea class="form-control mb-2" placeholder="Message" rows="3"></textarea>
            <button class="btn btn-light w-100">Submit</button>
          </form>
        </div>
      </div>
      <hr class="bg-light" />
      <div class="text-center">
        <div class="mb-2">
          <i class="bi bi-facebook me-2"></i>
          <i class="bi bi-instagram me-2"></i>
          <i class="bi bi-whatsapp me-2"></i>
          <i class="bi bi-twitter"></i>
        </div>
        © 2025 Book Crab — All rights reserved.
      </div>
    </div>
  </footer>
  <!-- FLOATING CHAT BUTTON -->
<div id="chatToggle">💬</div>

<!-- CHAT WINDOW -->
<div id="chatBox">
    <div id="chatHeader">
        Book AI Assistant
        <span id="closeChat">✖</span>
    </div>

    <div id="chatMessages"></div>

    <form id="chatForm">
        <input type="text" id="userMessage" placeholder="Ask for book suggestions..." required>
        <button type="submit">Send</button>
    </form>
</div>

<script>
const chatToggle = document.getElementById("chatToggle");
const chatBox = document.getElementById("chatBox");
const closeChat = document.getElementById("closeChat");
const chatForm = document.getElementById("chatForm");
const chatMessages = document.getElementById("chatMessages");

// 🔥 Smooth Open
chatToggle.onclick = () => {
    chatBox.classList.add("active");
};

// 🔥 Smooth Close
closeChat.onclick = () => {
    chatBox.classList.remove("active");
};

chatForm.addEventListener("submit", function(e){
    e.preventDefault();

    let message = document.getElementById("userMessage").value;

    // Show user message
    chatMessages.innerHTML += `<div class="user-msg"><span>${message}</span></div>`;

    // Show typing animation
    let typingDiv = document.createElement("div");
    typingDiv.classList.add("bot-msg");
    typingDiv.id = "typing";
    typingDiv.innerHTML = `<span>Typing<span class="dots"></span></span>`;
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;

    fetch("chat-response.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "message=" + message
    })
    .then(response => response.text())
    .then(data => {

        // Remove typing animation
        let typing = document.getElementById("typing");
        if (typing) typing.remove();

        // Show bot response
        chatMessages.innerHTML += `<div class="bot-msg"><span>${data}</span></div>`;
        chatMessages.scrollTop = chatMessages.scrollHeight;
    });

    document.getElementById("userMessage").value = "";
});
</script>
<script>
function addToCart(bookId) {

    fetch("add-to-cart.php?id=" + bookId)
    .then(response => response.text())
    .then(data => {

        let message = "";

        if (data === "added") {
            message = "✅ Book added to cart!";
        } else if (data === "exists") {
            message = "⚠ This book is already in your cart!";
        } else {
            message = "❌ Something went wrong!";
        }

        chatMessages.innerHTML += 
        `<div class="bot-msg">
            <span>${message}</span>
        </div>`;

        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
}
</script>

<script>
var carousel = document.getElementById('newArrivalHero');

carousel.addEventListener('slide.bs.carousel', function () {

    let elements = document.querySelectorAll('.fade-up');

    elements.forEach(el => {
        el.style.animation = 'none';
        el.offsetHeight; 
        el.style.animation = null;
    });

});
</script>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>AOS.init();</script>
</body>
</html>
