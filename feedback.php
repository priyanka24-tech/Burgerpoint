<?php include 'session-check.php';
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Customers</title>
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
                            <h3 class="text-center">Customer Feedback</h3>
                            <p class="text-center">
                            "Burger Bliss: Your Satara Destination"
                        </p>
                        </div>
                        <hr>

                        <div class="bg-white shadow mt-5 p-3 col-sm-12 mx-auto">
                        <table class="table table-bordered display" id="booking-enquiry">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Mobile No</th>
                            <th>Feedback</th>
                           
                        </tr>
                    </thead>

                            <tbody>
                <?php
            
            $q = "SELECT c.cid, c.cnm, c.cmob, f.ftext  FROM  registerdetail  c INNER JOIN feedback_details f 
            ON c.cid = f.cid";
            $rs = mysqli_query($cn,$q);
            $i =1;
                while($row = mysqli_fetch_array($rs))
                {

                ?>
                <tr>
                    <td><?php  echo $i?></td>
                    <td><?php  echo $row['cnm'];?></td>
                   <td><?php  echo $row['cmob'];?></td>
                   <td><?php  echo $row['ftext'];?></td>
                  

                  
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
