<?php include 'session-check.php';
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Enquiry</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css">
    <script src="js/bootstrap.bundle.js"></script>
</head>
<body>
    <div class="container p-3  mt-3">
        <div class="row">
            <!-- Sidebar Start -->
            <?php include 'sidebar.php'; ?>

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
                            <h3 class="text-center">Cafe Booking Enquiry</h3>
                            <p class="text-center">
                            "Burger Bliss: Your Satara Destination"
                        </p>
                        </div>
                        <hr>

                        <div class="bg-white shadow mt-5 p-3 col-sm-12 mx-auto">
                        <table class="table table-bordered display" id="booking-enquiry">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Person</th>
                                    <th>Message</th>
                                
                                </tr>
                            </thead>

                            <tbody>
                <?php
            $q = "SELECT * FROM cafebookingdetail";
            $rs = mysqli_query($cn,$q);
            $i=1;
                while($row = mysqli_fetch_array($rs))
                {
                    //var_dump($row);

                ?>
                    <tr>
                    <td><?php  echo $i;?></td>
                    <td><?php  echo $row['cnm'];?></td>
                    <td><?php  echo $row['cmob'];?></td>
                    <td><?php echo $row['cem'];?></td>
                    <td><?php echo $row['cdate'];?></td>
                    <td><?php echo $row['cperson'];?></td>
                    <td><?php echo $row['cmsg'];?></td>
                    
                    
            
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
              <!-- Content section End-->
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
            <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
            <script>
                new DataTable('#booking-enquiry');
            </script>
</body>
</html>
