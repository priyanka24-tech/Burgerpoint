<?php include 'session-check.php';
$folder ="images/";
$id = $_GET['mid'];

$qM="SELECT * FROM menudetails WHERE mid = $id";
$rsM=mysqli_query($cn,$qM);
$rowM = mysqli_fetch_array($rsM);
//var_dump($rowM);

if(isset($_POST['b1']))
{
   $name = $_POST['mn'];
   $price = $_POST['mp'];
   $desc= $_POST['md'];
   $status= $_POST['status'];
    $x =basename($_FILES['profile']["name"]);
    

   if($x =="")
   {
      $qU="UPDATE menudetails SET mnm='$name',mpr=$price,mdesc='$desc',mstatus='$status' 
      WHERE mid = $id"; 
   }
   else
   {
    $path = "images".$x;
    if(move_uploaded_file($_FILES["profile"]["tmp_name"],$path))
    {
    $qU="UPDATE menudetails SET mnm='$name',mpr=$price,mdesc='$desc',mphoto='$path',mstatus='$status' 
      WHERE mid = $id"; 
    }
    else
    {
        echo "<script>alert('Failed to Upload Image ')</script>";
    }
   }

   
    if(mysqli_query($cn,$qU))
    {
        echo "<script>alert('Menu Update successfully ')
        window.location.href='menu.php';
        </script>";


    }

    else
    {
        echo "<script>alert('Menu Updation Failed ')
        window.location.href='menu.php';
        </script>";
    }


   }
   

    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Details</title>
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
                            <h3 class="text-center">Menu Information</h3>
                            <p class="text-center">

                            "Burger Bliss: Your Satara Destination"
                        </p>

                       
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-md-6 mx-auto">
                            <form action="edit-menu.php?mid=<?php echo $id;?>" method="post"
                             enctype="multipart/form-data">

<label for="">Menu Name</label>
<span class="text-danger">*</span>
<input type="text" name="mn" 
class="form-control" required value="<?php echo $rowM['mnm']?>">


 <label for="">Menu Price</label>
 <span class="text-danger">*</span>
 <input type="number" name="mp" 
 class="form-control" required value="<?php echo $rowM['mpr']?>">


 
 <label for="">Menu Description</label>
 <span class="text-danger">*</span>

 <textarea name="md" class="form-control"
  required rows="5"><?php echo $rowM['mdesc']?></textarea>

  <div class="row">
    <div class="col-md-9">
    <label>Select Photo </label>
  <span class="text-danger">*</span>
 <input type="file" name="profile"  class="form-control">
    </div>
    <div class="col-md-3">
        <img src="<?php echo $rowM['mphoto']?>" alt="" width="80%">
    </div>
  </div>
  <label for="">Status</label>
<select name="status" class="form-control">
    <option <?php if($rowM['mstatus'] == "Published") {echo "selected";}?> value="Published">Published</option>
    <option <?php if($rowM['mstatus'] == "Not Published") {echo "selected";}?> value="Not Published">Not Published</option>
</select>


  
 <div class="text-center  mt-3">
    <input type="submit" value="Edit Menu"
    class="btn btn-danger" name="b1" >
   </div>
</form>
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
                new DataTable('#menu');
            </script>
</body>
</html>
