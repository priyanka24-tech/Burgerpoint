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

<div class="col-sm-12 shadow-lg p-3">
    <img src="images/screenshot-1725964973656.png" width="100%">
</div>

<h1 class="text-danger text-center mt-4">
    About The Founders</h1>
    <div class="row  col-sm-10 mx-auto mt-4 ">
        <div class=" shadow bg-warning text-white col-sm-5 mt-2 mx-2 mx-auto" data-aos="flip-left"  data-aos-duration="2000">
            <div class=" mt-3 col-sm-4 mx-auto">
            <img src="images/Aditya-shinde.jpg"  class="mystyle mt-2">
            </div><br>
            <h2 class="text-center text-dark">Farman Belg</h2>
            <p class="text-center text-dark">Co-Founder</p>
            <div class=" col-sm-10 mt-4  mx-auto">
            <p>Farman Beig is professionally aand assessment of the risks pertaining to the company along with his negotiation <br>skills often gets the best results for Wat-a-Burger.<br>  Business Analyst who leads the development and implementation of the<br> overall brand strategy of Wat-A-Burger! <br>He manages Franchising, New store fitouts and online sales strategy for the brand.
                 He has a Computer Science and Engineering Degree from Amity University and Masters Degree in Business IT from Manchester Business School, UK.<br>
                  His understanding of the complex business situations <br>and assessment of the risks pertaining to the company along with his negotiation skills often gets the best results for Wat-a-Burger.<br> His vision is to make Wat-a-Burger as one of the largest Burger Chains in Asia, UK and Middle-East.</p>
            </div>
            </div>


    <div class="col-sm-5 bg-warning shadow text-white  mx-auto " data-aos="flip-right"  data-aos-duration="3000">
        <div class="mt-2 col-sm-4 mx-auto">
            <img src="images/Jai-inamdar.jpg" class="mystyle mt-2" >
        </div><br>
        <h2 class="text-center text-dark">Rajat Jaiswal</h2>
        <p class="text-center text-dark">Co-Founder</p>
        <div class=" col-sm-10 mt-4  mx-auto">
        <p>Rajat Jaiswal is the brain behind what the brand sells and how it looks.<br>
             He manages the menu, supply chain, operations, <br>finance/taxation and marketing/branding for the company. His ideology is in automating<br> processes and incorporating technology in every process possible to reduce the manpower requirement<br>
              and increase efficiency of the system.<br> His vision is to make Wat-a-Burger a true Indian burger brand. By profession,finance/taxation and marketing/branding for the company. His ideology is in automating<br> processes and incorporating technology in every process possible to reduce the manpower requirement<br> Rajat is an airline Pilot, flying as a Senior Commander with an airline.
             His travel around the globe, gives him the required exposure<br> to plan the upcoming path for the brands menu and presentation</p>
    </div>
      </div> <br> 
       <h1 class="text-center text-danger mt-5">journey Of  The Company</h1>
      <div class="col-sm-10 p-4 mt-3  mx-auto">
        <div class="col-sm-10 shadow bg-white mx-auto">
            <img src="images/journey of the company.jpg" width="100%">
        </div>
      </div>
 
    <script>
        AOS.init();
      </script>     
</body>
</html>