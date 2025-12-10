<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cineplex</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

  <!-- Google Fonts Link For Icons -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0" />
  <!--booking-->
  <!-- <link rel="stylesheet" href="style/bookingStyle.css"> -->

  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
  <!--bootstrap link-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
</head>

<?php
$link = mysqli_connect("localhost", "root", "", "cineplex");

$movieQuery = "SELECT * FROM movie";
$movies = mysqli_query($link, $movieQuery);

if (!$movies) {
  die("Query failed: " . mysqli_error($link));
}

?>


<style>   

    /* Trailers Section */

    .trailers-section>h1,
    .trailers-section>h3 {
        padding: 0 10%;
    }

    .trailers-section>h1 {
        text-align: left;
        color: #6e5a11;
    }

    .trailers-section>h3 {
        text-align: left;
        color: #969696;
    }

    .trailers-section>h3:after {
        content: '';
        display: block;
        height: 3px;
        width: 7%;
        background: #6e5a11;
        position: relative;
        bottom: -10px;
    }

    .trailers-grid {
        margin: 60px 0;
        display: grid;
        grid-template-columns: auto auto auto;
        height: 80vh;
    }

    .trailers-grid-item {
        font-size: 30px;
        text-align: center;
        overflow: hidden;
        width: 100%;
        height: 100%;
        position: relative;
        vertical-align: middle;
    }

    .trailer-item-video {
        width: 100%;
        height: 100%;
    }

    .trailers-grid-item img {
        width: 100%;
        height: 100%;
        display: block;
    }

    .trailer-item-info {
        position: absolute;
        top: 50%;
        transform: translate(0, -50%);
        width: 100%;
        height: 100%;
        margin: auto;
        z-index: 10;
        vertical-align: middle;
        opacity: 0;
        transition: .7s ease;
        background-color: rgb(0, 0, 0);
        padding: 85px 0;
    }

    .trailer-item-info:hover {
        opacity: 0.8;
    }

    .trailer-item-info h3 {
        vertical-align: middle;
        color: rgb(255, 255, 255);
    }

    .trailer-item-info i {
        margin: 10px;
        color: rgb(255, 255, 255);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .trailer-item-info i:hover {}
  
 
    /* Responsive Properties */

    @media all and (max-width:30em) {
        a.movie-book-btn {
            display: block;
            margin: 0.4em auto;
        }
    }

    /* Classes for JS */

    .hidden-div {
        display: none;
        transition: all 0.7s ease;
    }

    .show {
        display: block;
        transition: all 0.7s ease;
    }

</style>










<body> 


  <nav class="navbar">
    <span class="hamburger-btn material-symbols-rounded">menu</span>
    <a href="#" class="logo">
      <img src="images/logo.jpg" alt="logo" />
      <h2>CINEPLEX</h2>
    </a>
    <ul class="links">
      <span class="close-btn material-symbols-rounded">close</span>
      <li><a href="index.php">HOME</a></li>
      <li><a href="movies.php">MOVIES</a></li>
      <li><a href="ticket.php">BUY TICKETS</a></li>
      <li><a href="offers.php">OFFERS</a></li>
      <li><a href="aboutUs.php">ABOUT US</a></li>
      <li><a href="contactUs.php">CONTACT US</a></li>
    </ul>
    <button class="login-btn">LOG IN</button>

    <a href="adminLogin.php"><img src="images/admin.PNG" /></a>
    <!--
      <button type="login" src="adminLogin.php" >
        <img src="images/admin.PNG" alt="loginpng" border="0" />
      </button>-->
  </nav>



  <!--login-->
  <div class="blur-bg-overlay"></div>
  <div class="form-popup">
    <span class="close-btn material-symbols-rounded">close</span>
    <div class="form-box login">
      <div class="form-details">
        <h2>Welcome</h2>
        <p>
          Please log in using your personal information to stay connected with
          us.
        </p>
      </div>
      <div class="form-content">
        <h2>LOGIN</h2>
        <form action="#">
          <div class="input-field">
            <input type="text" required />
            <label>Email</label>
          </div>
          <div class="input-field">
            <input type="password" required />
            <label>Password</label>
          </div>
          <a href="#" class="forgot-pass-link">Forgot password?</a>
          <button type="submit">Log In</button>
        </form>
        <div class="bottom-link">
          Don't have an account?
          <a href="#" id="signup-link">Signup</a>
        </div>
      </div>
    </div>
    <div class="form-box signup">
      <div class="form-details">
        <h2>Create Account</h2>
        <p>
          To become a part of our community, please sign up using your
          personal information.
        </p>
      </div>
      <div class="form-content">
        <h2>SIGNUP</h2>
        <form action="#">
          <div class="input-field">
            <input type="text" required name="email" />
            <label>Enter Your Email</label>
          </div>
          <div class="input-field">
            <input type="password" required name="password" />
            <label>Create password</label>
          </div>
          <div class="policy-text">
            <input type="checkbox" id="policy" />
            <label for="policy">
              I agree the
              <a href="#" class="option">Terms & Conditions</a>
            </label>
          </div>
          <button type="submit">Sign Up</button>
        </form>
        <div class="bottom-link">
          Already have an account?
          <a href="#" id="login-link">Login</a>
        </div>
      </div>
    </div>
  </div>






  <!--carousel-->


  <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
        aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
        aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
        aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3"
        aria-label="Slide 4"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="images/dune .jpg" class="d-block w-100" alt="..." />
        <div class="carousel-caption d-none d-md-block">
          <h5>NOW SHOWING AT CINEPLEX</h5>
          <h1 style="color: white">DUNE:PART TWO</h1>

          <p>Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed
            his family.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/fighter.jpg" class="d-block w-100" alt="..." />
        <div class="carousel-caption d-none d-md-block">
          <h5>NOW SHOWING AT CINEPLEX</h5>
          <h1 style="color: white">FIGHTER(HINDI)</h1>
          <p>Some representative placeholder content for the second slide.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/kung-fu-panda.jpg" class="d-block w-100" alt="..." />
        <div class="carousel-caption d-none d-md-block">
          <h5>NOW SHOWING AT CINEPLEX</h5>
          <h1 style="color: white">KUNG FU PANDA 4</h1>
          <p>Some representative placeholder content for the third slide.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/aquaman.jpg" class="d-block w-100" alt="..." />
        <div class="carousel-caption d-none d-md-block">
          <h5>NOW SHOWING AT CINEPLEX</h5>
          <h1 style="color: white">AQUAMAN</h1>
          <p>Some representative placeholder content for the third slide.</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <!--now showing list-->


  <h1 style="text-align: left; padding: 20px 150px">Now Showing</h1>

  <div class="main row" style="padding-left: 150px;">

    <!--cards -->
    <?php
    // Fetch each row from the result set
    while ($row = mysqli_fetch_assoc($movies)) {
      // Output the row data
      ?>
      <div class="card col-md-2">
        <div class="image">
          <img src="images/<?php echo $row['image_url']; ?>" />
        </div>
        <div class="title">
          <h1>
            <?php echo $row['name']; ?>
          </h1>
        </div>
        <a type="button" class="buy-ticket" href="booking.php?id=<?php echo $row['id'] ?>">BUY TICKET</a>
      </div>
      <?php
    }
    ?>
  </div>


  <div id="home-section-3" class="trailers-section">
    <h1 class="section-title">COMING SOON</h1>
    <h3>Watch Trailers</h3>
    <div class="trailers-grid">
      <div class="trailers-grid-item">
        <img src=" images/movie-thumb-1.jpg" alt="">
        <div class="trailer-item-info" data-video="Z1BCujX3pw8">
          <h3>Captain Marvel</h3>
          <i class="far fa-3x fa-play-circle"></i>
        </div>
      </div>
      <div class="trailers-grid-item">
        <img src=" images/movie-thumb-2.jpg" alt="">
        <div class="trailer-item-info" data-video="OPEfsEaFv_c">
          <h3>Karmat Bytmrmt</h3>
          <i class="far fa-3x fa-play-circle"></i>
        </div>
      </div>
      <div class="trailers-grid-item">
        <img src="images/movie-thumb-3.jpg" alt="">
        <div class="trailer-item-info" data-video="cksYkEzUa7k">
          <h3>The Lego Movie</h3>
          <i class="far fa-3x fa-play-circle"></i>
        </div>
      </div>
      <div class="trailers-grid-item">
        <img src="images/movie-thumb-4.jpg" alt="">
        <div class="trailer-item-info" data-video="Ze5YA4mkzhI">
          <h3>Secret Men Club</h3>
          <i class="far fa-3x fa-play-circle"></i>
        </div>
      </div>
      <div class="trailers-grid-item">
        <img src="images/movie-thumb-5.jpg" alt="">
        <div class="trailer-item-info" data-video="lbUAVTc7NTo">
          <h3>VICE</h3>
          <i class="far fa-3x fa-play-circle"></i>
        </div>
      </div>
      <div class="trailers-grid-item">
        <img src="images/movie-thumb-6.jpg" alt="">
        <div class="trailer-item-info" data-video="RyFlfN4dD14">
          <h3>The Vanishing</h3>
          <i class="far fa-3x fa-play-circle"></i>
        </div>
      </div>
    </div>
  </div>


  <footer></footer>

  <script src="scripts/jquery-3.3.1.min.js "></script>
  <script src="scripts/script.js "></script>



  <!--footer-->



  <section class="footer">
    <div class="footer-row">
      <div class="footer-col">
        <h4>Info</h4>
        <ul class="links">
          <li><a href="# ">HOME</a></li>
          <li><a href="#">MOVIES</a></li>
          <li><a href="#">BUY TICKETS</a></li>
          <li><a href="#">OFFERS</a></li>
          <li><a href="#">ABOUT US</a></li>
          <li><a href="#">CONTACT US</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Explore</h4>
        <ul class="links">
          <li><a href="#">CAREERS</a></li>
          <li><a href="#">EVENTS</a></li>
          <li><a href="#">DISCLAIMER</a></li>
          <li><a href="#">TERMS AND CONDITIONS</a></li>
          <li><a href="#">New Uploads</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Newsletter</h4>
        <p>
          Subscribe to our newsletter for a weekly dose
          of news, updates, helpful tips, and
          exclusive offers.
        </p>
        <form action="#">
          <input type="text" placeholder="Your email" required>
          <button type="submit">SUBSCRIBE</button>
        </form>
        <div class="icons">
          <i class="fa-brands fa-facebook-f"></i>
          <i class="fa-brands fa-twitter"></i>
          <i class="fa-brands fa-linkedin"></i>
          <i class="fa-brands fa-github"></i>
          <p class="mt-3"><i class="fa fa-phone mt-3"></i>&nbsp; 0711200220 </p>

        </div>
      </div>
    </div>


  </section>









  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>