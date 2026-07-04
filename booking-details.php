<?php include 'session-check.php';
$email = $row['cem'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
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
       Booking Information...
    </h3>

    <div class="col-sm-12">
    <div class="col-md-12 mx-auto ">
                       
                       
                       <table class="table table-bordered">
                           <thead>
                               <tr>
                                   <th>#</th>
                                   <th>Booking Date</th>
                                   <th>No. Of Person</th>
                                   <th>Reason</th>
                                  
                                   
                               </tr>
                           </thead>
                           <tbody>

                           <?php 
                       $qB="SELECT * FROM  cafebookingdetail WHERE cem = '$email'";

                        $rsB = mysqli_query($cn,$qB);
                        $i =1;
                           while($rowB = mysqli_fetch_array($rsB))
                           {
                              

                       ?>
                         <tr>
                                   <td><?php echo $i;?></td>
                                   <td><?php echo $rowB['cdate']?></td>
                                   <td><?php echo $rowB['cperson']?></td>
                                   <td><?php echo $rowB['cmsg']?></td>
                                  
                                   
                               </tr>

                       <?php
                       $i++;
                           }
                           ?>
                             
                           </tbody>
                       </table>
                   </div>
    </div>
   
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