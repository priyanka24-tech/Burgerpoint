<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger Point - Rajdhani Satara | Homepage</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mystyle.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<style>
    .mystyle
    {
        height: 100%;
        width: 100%;
        border-radius: 50%;
    }
  h1
  {
    font-family:Elephant;
  }
    </style>
<body>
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
<div class="text-primary text-center mt-2"><h1><b>OUR MENU</b></h1></div>
    <div class="row col-md-12 mx-auto  container mt-3">

    <?php
include 'connection.php';
  $qM="SELECT * FROM  menudetails WHERE mstatus='Published'";
  $rsM =mysqli_query($cn,$qM);
  while($rowM = mysqli_fetch_array($rsM))
  {

    ?>
<div class="col-md-4 p-2 ">
           
<div class="bg-white shadow-lg p-2">
<img src="admin/<?php echo $rowM['mphoto']?>" alt="burger" width="100%" >
            <h3 class="text-center p-2 ">
                <?php echo $rowM['mnm']?>
            </h3>
            <h4 class="text-center text-danger">Price -   <?php echo $rowM['mpr']?></h4>
           
</div>
            
        </div>


    <?php
  }

    ?>

        


        
        </div>

    <script>
        AOS.init();
      </script>     
</body>
</html>