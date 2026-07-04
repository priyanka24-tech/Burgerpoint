<?php include 'session-check.php';
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <script src="js/bootstrap.bundle.js"></script>
</head>
<body>
    <div class="container p-3  mt-3">
        <div class="row">
            <!-- Sidebar Start -->
           <?php  include 'sidebar.php';?>

            <!-- Sidebar End-->

            <!-- Content section start-->
            <div class="border border-2 col-sm-9">

                <div class=" p-3">
                    <div class="row">
                        <div class="col-sm-3">
                            <img src="images/logo.jpg" alt=""
                            width="130" class="rounded-circle">
                        </div>
                        <div class="col-sm-9 mt-4">
                            <h3>Welcome to Burger Point Dashboard</h3>
                            <p class="text-center">
 "Burger Bliss: Your Satara Destination"                             </p>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-sm-4  p-1">
                                <div class="bg-white shadow-lg p-2">
                                    <h5 class="text-center text-danger">Total User</h5>

                                    <?php
$qU="SELECT * FROM  registerdetail";
$rU = mysqli_query($cn,$qU);
$countU=mysqli_num_rows($rU);
            ?>
                                    <p class="text-center"><?php echo $countU;?></p>
                                </div>
                            </div>

                            <div class="col-sm-4  p-1">
                                <div class="bg-white shadow-lg p-2">
                                    <h5 class="text-center text-danger">Booking Enquiry</h5>
                                                               <?php
$qB="SELECT * FROM  cafebookingdetail ";
$rB = mysqli_query($cn,$qB);
$countB=mysqli_num_rows($rB);
            ?>
              
                                                                     <p class="text-center"><?php echo $countB;?></p>

                                </div>
                            </div>

                            <div class="col-sm-4  p-1">
                                <div class="bg-white shadow-lg p-2">
                                    <h5 class="text-center text-danger">Contact Enquiry</h5>
                                                                                  <?php
$qC="SELECT * FROM  contactdetail  ";
$rC = mysqli_query($cn,$qC);
$countC=mysqli_num_rows($rC);
            ?>
              
              
                                                                        <p class="text-center"><?php echo $countC;?></p>

                                </div>
                            </div>
                            

                        </div>
                    
                    </div>
                </div>
            </div>
              <!-- Content section End-->
        </div>
    </div>
</body>
</html>