<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cineplex</title>

 
    <!-- Google Fonts Link For Icons -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0"
    />
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
    <!--bootstrap link-->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
  </head>

  <?php
$link = mysqli_connect("localhost", "root", "", "cineplex");

$movieQuery = "SELECT * FROM movie";
$movies = mysqli_query($link, $movieQuery);

if (!$movies) {
  die("Query failed: " . mysqli_error($link));
}

?>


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


<h1 style="text-align: left; padding: 20px 150px">Coming Soon</h1>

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
    <!--coming soon-->

    <!--<h1 style="text-align: left; padding: 20px 250px">COMING SOON</h1>-->

    
    <div class="main row" style="padding-left: 250px;">
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/dune1.jpg" />
          </div>
          <div class="title">
            <h1>DUNE PART TWO</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/fighter1.jpg" />
          </div>
          <div class="title">
            <h1>FIGHTER</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
  
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/aquaman1.jpg" />
          </div>
          <div class="title">
            <h1>AQUAMAN</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/lovestory2.jpg" />
          </div>
          <div class="title">
            <h1>LOVE STORY</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/kung-fu-panda-4.jpg" />
          </div>
          <div class="title">
            <h1>KUNG FU PANDA 4</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/siren2.jpg" />
          </div>
          <div class="title">
            <h1>SIREN(TAMIL)</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/wonkaimg.jpg" />
          </div>
          <div class="title">
            <h1>WONKA</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/migration2.jpg" />
          </div>
          <div class="title">
            <h1>MIGRATION</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>BUY TICKET</button>
          </div>
        </div>
        <!--cards -->
  
        <div class="card col-md-2">
          <div class="image">
            <img src="images/meangirls2.jpg" />
          </div>
          <div class="title">
            <h1>MEAN GIRLS</h1>
          </div>
          <div class="des">
            <p>You can Add Desccription Here...</p>
            <button>WATCH TRAILER</button>
            
          </div>
        </div>
      </div>
     






















    
    
 








    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
