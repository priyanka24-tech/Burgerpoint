<?php include 'session-check.php';

if(isset($_GET['b1']))
{
    $name=$_GET['nm'];
    $mobile=$_GET['mb'];
    $email=$_GET['em'];
    $date=$_GET['bdate'];
    $person=$_GET['np'];
    $message=$_GET['msg'];

    $qI="INSERT INTO cafebookingdetail(cnm,cmob,cem,cdate,cperson,cmsg)
    VALUES('$name',$mobile,'$email','$date',$person,'$message')";

    if(mysqli_query($cn,$qI))
    {
    echo "<script>
    alert('booking succesfully');
    </script>";
    }
   else
    {
    echo "<script>
    alert('Failed To book cafe');
    </script>";
    }
    }

    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger Point - Rajdhani Satara | Book Cafe</title>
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
                        Book Cafe For Your Special Event....
                    </h3>

                    <form>
                        <label for="">Name</label>
                        <input type="text" name="nm" 
                        class="form-control" required value="<?php echo $row['cnm']?>"
                        readonly>

                        <label for="">Mobile No.</label>
                        <input type="text" name="mb" 
                        class="form-control" required value="<?php echo $row['cmob']?>"
                        readonly>

                        <label for="">Email</label>
                        <input type="email" name="em" 
                        class="form-control" required
                        value="<?php echo $row['cem']?>"
                        readonly>

                        <label for="">Booking Date</label>
                        <input type="date" name="bdate" 
                        class="form-control" required>

                        <select name="np" class="form-control mt-3">
                            <option disabled selected>-- Select No of persons --</option>
                            <option value="10">10</option>
                            <option value="10">25</option>
                            <option value="10">50</option>
                        </select>
                        
                        <label for="">Your Message</label>
                        <textarea name="msg" class="form-control mt-3" rows="5" required></textarea>

                        <input type="submit" value="Send Enquiry"
                        class="btn btn-danger mt-3" name="b1">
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