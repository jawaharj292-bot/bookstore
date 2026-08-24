<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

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
     /* Icon row */
    #z {
      background-color: wheat;
    }
    #bg
    {
        background-color: rgb(223, 205, 171);

    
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
    #logo:hover{
       transform: scale(0.9);
      transition: transform 0.3s ease-in-out;
    
      
    }
    /* TEXT */
    #new
    {
        font-family: 'Indie Flower', cursive;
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
    .card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
  }
  .bg-box {
     background-color: rgb(223, 205, 171);
      border-radius: 10px;
      padding: 20px;
      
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
  <nav class="navbar navbar-expand-lg navbar-light border-top border-bottom sticky-top " id="z">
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
          <li class="nav-item"><a class="nav-link  me-3" href="home.php">HOME</a></li>
          <li class="nav-item"><a class="nav-link  me-3" href="categories.php">BOOK CATEGORIES</a></li>
          <li class="nav-item"><a class="nav-link me-3" href="shop.php">SHOP NOW</a></li>
          <li class="nav-item"><a class="nav-link  active me-3" href="about.php">ABOUT US</a></li>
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
  <!-- image-->
   <div class="container mt-5">
    <div class="row">
        <div class="col-12">

    
   <div class="carousel-item active">
        <img src="Aged Book on Textured Wood (2).png" class="d-block w-100" alt="Slide 1">
        <div class="carousel-caption d-none d-md-block">
          <h3>Our mission</h3>
          <p> to foster a community of reader and create a space where story comes to life,one page at time</p>
        </div>
      </div>
      </div>
      </div>
    </div>  
  <!-- story-->
 <div class="container-fluid">
    <div class="row mt-5">
        <div class="d-none d-md-block col-md-2"></div>
        <div class="col-10">
            <h2>OUR STORY</h2>
             <h3 class="ms-2 mt-5"><i class="bi bi-lightbulb "></i>  The Idea</h3>
             <p class="ms-5">2023: A dream to buid a heaven for book reader in our commnutiy</p>
             <h3 class="ms-2 mt-5" ><i class="bi bi-shop"></i>  Our grand opening</h3>
             <p class="ms-5">2024: we open our door,filled with carefully curated books and a lots of hope</p>
              <h3 class="ms-2 mt-5"><i class="bi bi-magic"></i></i>  First community event</h3>
             <p class="ms-5">2025:hosted our first author signing bringing our community together</p>
        </div>
    </div>
 </div>
 <!-- story 2-->
 <div class="container-fluid mt-5">
  <h2 class="mb-3 ms-4">Our Core Values</h2>
  <div class="row g-4 mx-5">
    
    <div class="col-12 col-md-4">
      <div class="card shadow-lg text-center p-4 border-0 h-100">
        <h1><i class="bi bi-people text-warning"></i></h1>
        <h3>Community</h3>
        <p class="text-muted">We believe in the power of shared stories to bring people together.</p>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card shadow-lg text-center p-4 border-0 h-100">
        <h1><i class="bi bi-search text-warning"></i></h1>
        <h3>Curiosity</h3>
        <p class="text-muted">We encourage a lifelong love of learning and reading.</p>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card shadow-lg text-center p-4 border-0 h-100">
        <h1><i class="bi bi-patch-check text-warning"></i></h1>
        <h3>Quality</h3>
        <p class="text-muted">We are dedicated to offering a curated selection of high-quality books.</p>
      </div>
    </div>

  </div>
</div>
 <!-- shop with us-->
  <div class="container-fluid mt-5">
  <h2 class="mb-3 ms-4">Why Shop With Us?</h2>
  
  <div class="row g-4 mx-5">
    
    <div class="col-12 col-md-4">
      <div class="bg-box d-flex align-items-center mt-3">
        <h1 class="me-3"><i class="bi bi-truck text-warning"></i></h1>
        <div>
          <h4>Fast Shipping</h4>
          <p>Get your books quickly delivered to your door.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="bg-box d-flex align-items-center mt-3">
        <h1 class="me-3"><i class="bi bi-shield-lock-fill text-warning"></i></h1>
        <div>
          <h4>Secure Checkout</h4>
          <p>Your personal information is safe with us.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="bg-box d-flex align-items-center mt-3">
        <h1 class="me-3"><i class="bi bi-chat-right-heart-fill text-warning"></i></h1>
        <div>
          <h4>Customer Reviews</h4>
          <p>See what our readers say about us.</p>
        </div>
      </div>
    </div>

  </div>
</div>
    <!-- Footer -->
  <footer class="pt-5 pb-3 mt-5">
    <div class="container">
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

  


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>AOS.init();</script>
</body>
</html>
