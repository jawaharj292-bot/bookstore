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
       transform: translateY(-5px);
    transition: 0.3s;
    
      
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



    <style>
body.dark-mode {
    background-color: #121212 !important;
    color: #ffffff !important;
}

body.dark-mode .card {
    background-color: #1e1e1e;
    color: white;
}

body.dark-mode .stat-box {
    background-color: #2a2a2a;
}

body.dark-mode .form-control {
    background-color: #2a2a2a;
    color: white;
    border: 1px solid #444;
}

body.dark-mode .form-control:focus {
    background-color: #2a2a2a;
    color: white;
}

.dark-toggle {
    position: fixed;
    top: 20px;
    right: 20px;
    background: black;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 20px;
    cursor: pointer;
    z-index: 9999;
}
</style>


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
          <li class="nav-item"><a class="nav-link active me-3" href="categories.php">BOOK CATEGORIES</a></li>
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
  <!---row 1-->
   <div class=  "container mt-5" >
   <div class="row">
     <div class=" col-12 col-md-6 col-lg-3 text-center " id="logo"  >

        <img class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://img.freepik.com/premium-vector/drama-literary-genre-book-icon-flat-illustration-drama-literary-genre-book-vector-icon-isolated-white-background_98396-49471.jpg" alt="">
      <h5 class="mt-3 mb-3" id="new"> DRAMA <i class="bi bi-arrow-right"></i></h5>
      
     </div>
      
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo">
      <img  class="rounded-circle img-fluid " style="width: 200px;height: 200px;" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRko_ORHclkz8uoNb664cKJvwIVfb-u-fWAQXdpkAadmHGYSxxq6ZMOvhFfTrrhY3FAFOE&usqp=CAU" alt="">
      <h5 class="mt-3 mb-3" id="new"> ROMANCE <i class="bi bi-arrow-right"></i></h5>
      
     </div>
        
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo"  >
      <img  class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://img.freepik.com/premium-vector/3d-style-vector-illustration_1149263-18066.jpg?semt=ais_hybrid&w=740&q=80">
      <h5 class="mt-3 mb-3" id="new"> MANGA <i class="bi bi-arrow-right"></i></h5>
     </div>
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo" >
      <img class="rounded-circle img-fluid" style="width: 200px;height: 200px;" src="https://c8.alamy.com/comp/2D4NC3W/classic-literary-book-icon-flat-illustration-of-classic-literary-book-vector-icon-for-web-design-2D4NC3W.jpg" alt="">
       <h5 class="mt-3 mb-3" id="new"> CLASSIC <i class="bi bi-arrow-right"></i></h5>
      
     </div>
    </div> 
  </div>
  <!---row 2-->
   <div class="container mt-5 " >
   <div class="row">
     <div class=" col-12 col-md-6 col-lg-3 text-center " id="logo"  >

        <img class="rounded-circle" style="width: 200px;height: 200px;" src="https://img.freepik.com/premium-vector/horror-book-icon-flat-illustration-horror-book-vector-icon-isolated-white-background_98396-49514.jpg" alt="">
      <h5 class="mt-3 mb-3" id="new"> HORROR <i class="bi bi-arrow-right"></i></h5>
      
     </div>
      
     <div class=" col-12 col-md-6 col-lg-3  text-center" id="logo" >
      <img  class="rounded-circle" style="width: 200px;height: 200px;" src="data:image/png;base64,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
" alt="">
<h5 class="mt-3 mb-3" id="new"> FICTION <i class="bi bi-arrow-right"></i></h5>

      
     </div>
        
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo"  >
      <img  class="rounded-circle" style="width: 200px;height: 200px;" src="fiction.png">
      <h5 class="mt-3 mb-3" id="new">  HISTORICALFICTION <i class="bi bi-arrow-right"></i></h5>
     </div>
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo" >
      <img class="rounded-circle" style="width: 200px;height: 200px;" src="science.png" alt="">
       <h5 class="mt-3 mb-3" id="new"> SCIENCE  <i class="bi bi-arrow-right"></i></h5>
      
     </div>
    </div> 
  </div>
   <!---row 3-->
   <div class="container mt-5 " >
   <div class="row">
     <div class=" col-12 col-md-6 col-lg-3 text-center " id="logo"  >

        <img class="rounded-circle" style="width: 200px;height: 200px;" src="thriller.png" alt="">
      <h5 class="mt-3 mb-3" id="new"> THRILLER <i class="bi bi-arrow-right"></i></h5>
      
     </div>
      
     <div class=" col-12 col-md-6 col-lg-3  text-center" id="logo" >
      <img  class="rounded-circle" style="width: 200px;height: 200px;" src="mystroy.png" alt="">
      <h5 class="mt-3 mb-3" id="new"> mystery <i class="bi bi-arrow-right"></i></h5>

      
     </div>
        
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo"  >
      <img  class="rounded-circle" style="width: 200px;height: 200px;" src="kids.png">
      <h5 class="mt-3 mb-3" id="new"> KIDS <i class="bi bi-arrow-right"></i></h5>
     </div>
     <div class=" col-12 col-md-6 col-lg-3 text-center" id="logo" >
      <img class="rounded-circle" style="width: 200px;height: 200px;" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDUgpmkhlqLVlv4Fk2ASRZmOMrIjAzwUGG1QPTi9cGpcPBHVxjxR8-n2U3yfs0SpzoQxY&usqp=CAU" alt="">
       <h5 class="mt-3 mb-3" id="new"> MANGA<i class="bi bi-arrow-right"></i></h5>
      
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
