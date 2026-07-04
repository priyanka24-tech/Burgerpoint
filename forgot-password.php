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
 <?php   
include 'menu.php';
?>
<!-- Menu Bar End--> 

<!-- Booking Form start-->

    <div class="container  mt-3">
        <div class="row">
            <div class=" col-sm-6 p-3 mx-auto">

                <div class="bg-white shadow-lg p-3">
                    <h3 class="text-danger">
                       Register With Us..
                    </h3>

                    <form action="forgot-password.php" method="post">
                     
                        <label for="">Email</label>
                        <input type="email" name="em" 
                        class="form-control" required>

                      
                        <label for="">Security Quetion</label>
                        <select class="form-control">
                            <option value="What is your hobby">What is your hobby ?</option>
                            <option value="What is your College Name">What is your College Name ?</option>
                            <option value="What is your Favourite color">What is your Favourite color ?</option>
                        </select>

                        <label for="">Your Answer</label>
                        <input type="text" name="ans" 
                        class="form-control" required>


                        <input type="submit" value="Forgot Password"
                        class="btn btn-danger mt-3" name="b1">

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
</html>5