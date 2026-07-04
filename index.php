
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

        <!-- Offer start-->
         <div class="bg-white shadow-lg container mt-3">
                <iframe src="https://www.youtube.com/embed/BwpSLK0c1d8"
                 frameborder="0" width="100%" height="300"></iframe>
         </div>
         <!-- Offer End-->
<!-- About Start -->
        <div class="container bg-light mt-5">
                <div class="row">
                    <div class=" col-sm-4 pt-4">
                        <img src="images/offer.jpg" alt="offer"
                        width="100%">
                    </div>
                    <div class="bg-light shadow-lg col-sm-8 p-3">
                        <h3 class="text-center border-bottom border-3 pb-2">
                            Welcome To <b> Burger Point</b>
                        </h3>
                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo vitae alias excepturi quibusdam, necessitatibus obcaecati quam cumque quos harum. Nulla eos quas laudantium tempore aspernatur officiis voluptatem architecto amet laboriosam!
                            Deleniti iusto explicabo ipsa id vel repudiandae, pariatur corrupti ex voluptatibus corporis repellat in unde doloribus hic aperiam laudantium velit, dignissimos molestias repellendus illum eaque! Earum itaque voluptatem ab quas.
                            Praesentium veritatis, natus aut cumque architecto nesciunt provident aspernatur! Laborum aliquid dolore delectus voluptas quod laudantium ut vitae dolorum, possimus praesentium dignissimos, mollitia ipsam excepturi dicta neque. Ad, sint numquam.
                            Quaerat sapiente, facere rerum maxime aliquid maiores ullam corrupti temporibus. Iusto iure ipsum culpa eum velit aut, a aliquam necessitatibus repudiandae blanditiis, quos cupiditate id quidem amet error? Placeat, fugit.
                        </p>
                        <a href="">Read More...</a>
                    </div>
                </div>
        </div>
<!-- About End -->

<!-- Review Start -->

            <div class="container my-5">
                <h3 class="text-start border-bottom border-3 pb-2">
                    Our <b> Client Review</b>
                </h3>
                <div class="row">
                    <div class=" col-sm-6 p-3" data-aos="flip-left"  data-aos-duration="2000">
                        <div class="row bg-white shadow p-3">
                            <div class="col-sm-3  text-center   ">
                                <img src="images/Jai-inamdar.jpg" alt=""
                                width="120" class="rounded-circle">
                            </div>
                            <div class="col-sm-9 ">
                                <h4>Jai Inamdar</h4>
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea suscipit qui omnis atque tempora veniam minima dolorum fuga laudantium tenetur error cumque, nulla, earum similique magni perspiciatis repellat, sint non!
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class=" col-sm-6 p-3" data-aos="flip-right"  data-aos-duration="3000">
                        <div class="row bg-white shadow p-3">
                            <div class="col-sm-3  text-center   ">
                                <img src="images/Aditya-shinde.jpg" alt=""
                                width="120" class="rounded-circle">
                            </div>
                            <div class="col-sm-9 ">
                                <h4>Aditya Shinde</h4>
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea suscipit qui omnis atque tempora veniam minima dolorum fuga laudantium tenetur error cumque, nulla, earum similique magni perspiciatis repellat, sint non!
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
<!-- Review End -->




<script>
    AOS.init();
  </script>
</body>
</html>