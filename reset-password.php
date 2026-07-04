<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger Point - Rajdhani Satara | Registration Form</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mystyle.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body >
    <!-- Social icon Start -->

    <div class="bg-light shadow p-1 social text-center">
        <a href="#">
            <img src="images/facebook.png" alt="fb"
            width="40">
        </a>
        <a href="#">
            <img src="images/instagram.png" alt="fb"
            width="40">
        </a>
        <a href="#">
            <img src="images/youtube.png" alt="fb"
            width="40">
        </a>
    </div>
<!-- Social icon End -->
<!-- Menu Bar Start-->   
    
<div class="bg-white shadow  mt-3  text-center">
    <a class="menu btn mx-3" href="index.html">Home</a>
    <a class="menu btn mx-3" href="about.html">About</a>
    <a class="menu btn mx-3" href="menu.html">Our Menu</a>
    <a class="menu btn mx-3" href="gallery.html">Gallery</a>

    <img src="images/logo.jpg" alt="" width="100">

    <a class="menu btn mx-3" href="book-cafe.html">Book Cafe</a>
    <a class="menu btn mx-3" href="contact.html">Contact Us</a>
    <a class="menu btn mx-3" href="register.html">Register</a>
    <a class="menu btn mx-3" href="login.html">Login</a>
    </div>
<!-- Menu Bar End--> 

<!-- Booking Form start-->

    <div class="container  mt-3">
        <div class="row">
            <div class=" col-sm-6 p-3 mx-auto">

                <div class="bg-white shadow-lg p-3">
                    <h3 class="text-danger">
                       Reset Password...
                    </h3>

                    <form>
                     
                        <label for="">New Password</label>
                        <span class="text-danger">*</span>
                        <input type="password" name="np" 
                        class="form-control" required>

                      
                        
                        <label for="">Confirm Password</label>
                        <span class="text-danger">*</span>

                        <input type="password" name="cp" 
                        class="form-control" required>


                       
                        <a href="login.php" class="mt-3 btn btn-success">
                            Back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- booking Form End-->

      
<script>
    AOS.init();
  </script>
</body>
</html>