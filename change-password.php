<?php include 'session-check.php';
$email = $row['cem'];

if(isset($_POST["b1"]))
{
    $op = $_POST['opwd'];
    $np = $_POST['npwd'];
    $cp = $_POST['cpwd'];

    $qP = "SELECT * FROM  registerdetail  WHERE cem = '$email' AND cpass = '$op'";
   $rP = mysqli_query($cn,$qP);
   $countP = mysqli_num_rows($rP);
   if($countP ==1)
   {
            if($np == $cp)
            {
                $qU = "UPDATE  registerdetail  SET cpass = '$np' WHERE cem = '$email'";
                    if(mysqli_query($cn,$qU))
                    {
                        session_destroy();
                        echo "<script>

                        alert('Password Update Successfully');
                        window.location.href='login.php';
                            </script>"; 
                        
                
                    }

                    else
                    {
                        echo "<script>

                        alert('Failed TO upadate Password');
                            </script>"; 
                
                    }
            }
                   
            
            else
            {
                echo "<script>

    alert('New And Confirm Password Must be same');
        </script>"; 

             }

    }
   
   else
   {
    echo "<script>

    alert('Old Password Does Not Match');
        </script>"; 

    }
    
}
   
   


    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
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
            <?php include 'sidebar.php';?>
        <div class=" col-sm-9 p-3 ">

<div class="bg-white shadow-lg p-3">
<h3 class="text-danger text-center my-5">
            Change Password
    </h3>

    <form action="change-password.php" method="post">   
                        <label>Old Password</label>
                            <input type="password" name="opwd" 
                            class="form-control " required>
                            <label>New Password</label>
                            <input type="password" name="npwd" 
                            class="form-control " required>
                            <label>Confirm Password</label>
                            <input type="password" name="cpwd" 
                            class="form-control " required>

                            <div class="text-center mt-3">
                                <input type="submit" value="Change Password"
                                class="btn btn-primary" name="b1">
                            </div>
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