   
<div class="bg-white shadow  mt-3  text-center">
           <a class="menu btn mx-3" href="index.php">Home</a>
           <a class="menu btn mx-3" href="about.php">About</a>
           <a class="menu btn mx-3" href="menu.php">Our Menu</a>

           <img src="images/logo.jpg" alt="" width="100">

           <a class="menu btn mx-3" href="contact.php">Contact Us</a>
           <?php 
           if(!isset($_SESSION['id']))
           {
                  
                  ?>  
     <a class="menu btn mx-3" href="register.php">Register</a>
     <a class="menu btn mx-3" href="login.php">Login</a>
     <?php
}
else
{
       ?>

              <a class="menu btn mx-3" href="book-cafe.php">Book Cafe</a>
           <a class="menu btn mx-3" href="profile.php">Profile</a>
           <a class="menu btn mx-3" href="logout.php">logout</a>

<?php

}

?>
    </div>