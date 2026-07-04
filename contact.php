<?php 
include ('connection.php');
if(isset($_GET['b1']))
{
    $name =$_GET['nm'];
    $mobile =$_GET['mb'];
    $email =$_GET['em'];
    $message =$_GET['msg'];
    
      $qI="INSERT INTO contactdetail(cnm,cmob,cem,cmsg)
        VALUES('$name',$mobile,'$email','$message')";

        if(mysqli_query($cn,$qI))
        {
            echo "<script>alert('Enquiry Submitted')</script>";
        }
        else
        {
            echo "<script>alert('Failed To added')</script>";
        }
    }
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger Point - Rajdhani Satara | Contact Information</title>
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

<!-- Contact Form start-->

    <div class="container  mt-3">
        <div class="row">
            <div class=" col-sm-6 p-3">
                <div class="bg-white shadow-lg p-3">
                    <h3 class="text-danger">
                        Address:
                    </h3>
                    <p>
                        <b>Burger Point , Satara</b>
                        <br>Kamathipura, Guruwar peth , <br>
                        Satara , Maharashtra , 415001.
                    </p>
                </div>

                <div class="bg-white shadow-lg p-3 mt-3">
                        <h3 class="text-danger">
                            Location Map
                        </h3>

                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3801.2506377279556!2d74.00625577414844!3d17.68561619414728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2398d38665101%3A0xf7d5a7a5111897b6!2sBurger%20point!5e0!3m2!1sen!2sin!4v1725002425064!5m2!1sen!2sin" 
                        width="100%" height="180" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class=" col-sm-5 p-3">

                <div class="bg-white shadow-lg p-3">
                    <h3 class="text-danger">
                        Feel Free To Enquiry....
                    </h3>

                    <form>
                        <label for="">Name</label>
                        <input type="text" name="nm" 
                        class="form-control" required>

                        <label for="">Mobile No.</label>
                        <input type="text" name="mb" 
                        class="form-control" required>

                        <label for="">Email</label>
                        <input type="email" name="em" 
                        class="form-control" required>
                        
                        <label for="">Your Message</label>
                        <textarea name="msg" class="form-control mt-3" required></textarea>

                        <input type="submit" value="Send Enquiry"
                        class="btn btn-danger mt-3"  name="b1">
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- Contact Form End-->

      
<script>
    AOS.init();
  </script>
  
</body>
</html>