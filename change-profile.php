<?php include 'session-check.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Change Profile</title>
    <link rel="stylesheet" href="css/bootstrap.css">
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
                            <h3 class="text-center">Change Profile</h3>
                            <p class="text-center">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum, rem accusantium fugit fuga ducimus deleniti! Similique ipsum eaque
                            </p>
                        </div>
                        <hr>

                        <div class="bg-white shadow mt-5 p-3 col-sm-6 mx-auto">
                           
         
                             <form>

                                <label for="">Name</label>
                                <span class="text-danger">*</span>
                                <input type="text" name="anm" 
                                class="form-control" required>
        

                                <label for="">Mobile No.</label>
                                <span class="text-danger">*</span>
                                <input type="text" name="amb" 
                                class="form-control" required>
        
                                <label for="">Address</label>
                                <span class="text-danger">*</span>
                                <input type="text" name="adr" 
                                class="form-control" required>
        
                                <label for="">Email</label>
                                <span class="text-danger">*</span>
                                <input type="text" name="anm"  value="admin@gmail.com"
                                aria-readonly=""
                                class="form-control" required>
                                 
                                 <label for="" class="mt-3">Change Profile Photo</label>
                                 <span class="text-danger">*</span>
         
                                 <input type="file" name="cp" 
                                 class="form-control" required>
         
         
                                
                               <div class="text-center  mt-3">
                                <input type="submit" value="Update"
                                class="btn btn-danger" name="b1">
                               </div>
                             </form>
                        </div>
                    </div>
                </div>
            </div>
              <!-- Content section End-->
        </div>
    </div>
</body>
</html>