<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cineplex</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <!-- Google Fonts Link For Icons -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0"
    />
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
    <!--bootstrap link-->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"rel="stylesheet"integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"crossorigin="anonymous"
      />



    <style>
        input[type=text], select, textarea {
          width: 100%;
          padding: 12px;
          border: 1px solid #ccc;
          border-radius: 8px; 
          box-sizing: border-box;
          margin-top: 6px;
          margin-bottom: 16px;
          resize: vertical;
          
        }
        
        input[type=submit] {
          background-color: #4CAF50;
          color: white;
          padding: 12px 20px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
        }
        
        input[type=submit]:hover {
          background-color: #45a049;
          
        }
        
        .container {
          border-radius: 20px;
          background-color: #c5d2d7;
          padding: 10px;
          width:40%;
          position: absolute;
          left: 500px;
        }

  /* Contact Us Styling */

  #gmap_canvas {
        width: 100%;
        height: 400px;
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
        <li><a href="ticket.html">BUY TICKETS</a></li>
        <li><a href="offers.php">OFFERS</a></li>
        <li><a href="aboutUs.html">ABOUT US</a></li>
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
 
     
    


    <!--contact-->
    <br><br><br>
    <div class="container">
        <form action="contactUs.php" method="POST">
      
          <label for="fname">First Name</label><br>
          <input type="text" id="fname" name="firstname" placeholder="Your name.." required><br>
          <label for="lname">Last Name</label><br>
          <input type="text" id="lname" name="lastname" placeholder="Your last name.." required><br>
          <label for="lname">Email</label><br>
          <input type="text" id="email" name="email" placeholder="Your Email.." required>
          <br><label for="subject">Reason for Contact</label><br>
          <textarea id="subject" name="subject" placeholder="Write something.." style="height:200px"></textarea><br>
          <input type="submit" value="Submit" name="submit">

          <p class="mt-3"><i class="fa fa-phone mt-5"></i>&nbsp +094 724538976</p>
          <p class="mt-3"><i class="fa fa-envelope mt-3"></i>&nbsp helpdesk@cineplex.com</p>
          <p class="mt-3"><i class="fa fa-map-marker mt-3"></i>&nbsp helpdesk@cineplex.com</p>

          
           

        </form>
      </div>

      <br><br><br>
      <br><br><br>
      <br><br><br>
      <br><br><br>
      <br><br><br>
      
      <div class="gmap_canvas"><iframe id="gmap_canvas" src="https://maps.google.com/maps?q=BUE&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>


<?php
 
if(isset($_POST['submit']))
{
$a=$_POST["firstname"];
$b=$_POST["lastname"];
$c=$_POST["email"];
$d=$_POST["subject"];

$con=new mysqli("localhost","root","","cineplex");

if ($con->connect_error) {
  die("Connection failed: " . $con->connect_error);
}
$sql = "INSERT INTO tblcontactus (firstname,lastname,email,reason)
VALUES ('$a', '$b', '$c','$d')";

if ($con->query($sql) === TRUE) {
  echo '<script>alert("Successfull")</script>';
} else {
  echo "Error: " . $sql . "<br>" . $con->error;
}
$con->close();
} 
//header('Refresh: 3; URL=contactUs.html');

 
 


/*
include 'dbconnect.php';

if(isset($_POST['submit']))
{
$firstname=$_POST["firstname"];
$lastname=$_POST["lastname"];
$email=$_POST["email"];
$subject=$_POST["reason"];

$add_product_query=mysqli_query($con,"Insert into 'tablecontactus'(firstname,lastname,email,reason) values('$firstname','$lastname','$email','$subject')");
}
*/
?>


<script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

       






 




 
