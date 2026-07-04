<?php include 'session-check.php';
$id = $row['cid'];

if(isset($_POST["b1"]))
{
    $feedback = $_POST['feedback'];
    $qI = "INSERT INTO feedback_details(cid,ftext) 
    VALUES($id,'$feedback')";
                    if(mysqli_query($cn,$qI))
                    {
                      
                        echo "<script>

                        alert('Feedback Submit Successfully');
                      
                            </script>"; 
                        
                
                    }

                    else
                    {
                        echo "<script>

                        alert('Failed To Submit Feedback');
                            </script>"; 
                
                    }
 }
                   
            


    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Cafe</title>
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
Submit Your Feedback Here...
    </h3>

    <form action="give-feedback.php" method="post">   
                        <label>Your Feedback</label>
                           
                                <textarea name="feedback" class="form-control"
                                required rows="7"></textarea>

                            <div class="text-center mt-3">
                                <input type="submit" value="Give Feedback"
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