<?php
include 'connection.php';
    if(isset($_POST['b1']))
    {
        $em = $_POST['em'];
        $pwd = $_POST['pwd'];
    $qS ="SELECT * FROM registerdetail WHERE cem ='$em' AND cpass ='$pwd'";
    $rs = mysqli_query($cn,$qS);
    $count = mysqli_num_rows($rs);
           // echo $count;
           if($count==1)
           {
                session_start();
                $row = mysqli_fetch_array($rs);
                $_SESSION['id']  =$row['cid'];
                echo "<script>
                alert('Login Successfully');
                window.location.href='profile.php';
                </script>";
           }
           else
           {
            echo "<script>alert('Invalid Credentials')</script>";

           }
    }
?>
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
                      Login Here...
                    </h3>

                    <form action="login.php" method="post">
                      
                        <label for="">Email</label>
                        <input type="email" name="em" 
                        class="form-control" required>

                        <label for="">Password</label>
                        <input type="password" name="pwd" 
                        class="form-control" required>

                        <input type="submit" value="Register"
                        class="btn btn-danger mt-3" name="b1">

                        <a href="forgot-password.php" class="mt-3 btn btn-success">
                            Forgot Password ?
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