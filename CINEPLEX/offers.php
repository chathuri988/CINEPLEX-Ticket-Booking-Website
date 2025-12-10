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
 <style>

    
/*aboutus*/
 
   
 
.offers{
    height: 100vh;
    width: 100%;
    padding: 90px 0;
    background: #ddd  ;  
    
   
  }
  .pic{
    height: auto;
    width:  500px;
   }
  .offer{
    width: 1130px;
    max-width: 85%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
  }
  .text{
    width: 540px;
  }
  .text h2{
    font-size: 90px;
    font-weight: 600;
    margin-bottom: 10px;
  }
  .text h5{
    font-size: 22px;
    font-weight: 500;
    margin-bottom: 20px;
  }
  span{
    color: #4070f4;
  }
  .text p{
    font-size: 18px;
    line-height: 25px;
    letter-spacing: 1px;
  }
  .data{
    margin-top: 30px;
  }
  .hire{
    font-size: 18px;
    background: #4070f4;
    color: #fff;
    text-decoration: none;
    border: none;
    padding: 8px 25px;
    border-radius: 6px;
    transition: 0.5s;
  }
  .hire:hover{
    background: #000;
    border: 1px solid #4070f4;
  }
 </style>
  </head>
 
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
            <button type="submit" >Sign Up</button>          
          </form>
          <div class="bottom-link">
            Already have an account?
            <a href="#" id="login-link">Login</a>
          </div>
        </div>
      </div>
    </div>


   <!--offers-->

   <section class="offers">
        <div class="offer">
          
          <div class="text">
            <h2>Offers & Promotions</h2>
            <h5> <span> CINEPLEX THEATER </span></h5>
              <p> From time to time CINEPLEX Theater offers its patrons various offers with third party tie ups. These offers are sometimes linked to a particular movie and or a Theater.

Listed below are some of the current promotions and offers that are being offered to CINEPLEX Theaters patrons.</p>
              <img src="images/dune .jpg " class="pic">
              <div class="data">
              
            <a href=" booking.php?id=1" class="hire">Buy Ticket Now</a>
            </div>
          </div>
        </div>
      </section>

     
   






    
      <!--FOOTER-->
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
            </div>
          </div>
        </div>

        
      </section>




      <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </body>
</html>