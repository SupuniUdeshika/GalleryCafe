<?php

@include 'config.php';


session_start();

if(!isset($_SESSION['user_name'])){
  header('location:loginSignup.php');
}


?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css"rel="stylesheet"/>

    <!--Fav Icon - Used to insert an image icon for webpage-->
    <link rel="shortcut icon" href="./assets/images my/chef-hat.png" type="image/x-icon">

    <!-- Link to CSS -->
    <link rel="stylesheet" href="styles.css" />

    <title>| Gallery Cafe |</title>

  </head>

  <body>

    <!-- Navbar-->
    <header class="navbar" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="1500" posision="sticky">
      <nav  >
        <div class="nav__header" >

          <div class="nav__logo">
            <a href="#">
              <img src="assets/THEGALBL.png"alt="logo"class="nav__logo-dark"/>
              <img src="assets/THEGALLWH.png"alt="logo"class="nav__logo-white"/>
            </a>
          </div>

          <div class="nav__menu__btn" id="menu-btn">
            <i class="ri-menu-line"></i>
          </div>

        </div>

        <ul class="nav__links" id="nav-links">
          <li><a href="#home">HOME</a></li>
          <li><a href="#menu">ADMIN DASHBOARD</a></li>
            
          
            <div class="header-btn-group mx-3">
              <button class="search-btn" aria-label="Search" data-search-btn>
                <ion-icon name="search-outline"></ion-icon>
              </button>
            </div>

            <div class="header-btn-group mx-3">
                <button class="search-btn" onclick="location.href='loginSignup.php'" aria-label="Search" data-search-btn>
                  <ion-icon name="person-outline"></ion-icon>
                </button>
                <li><a href="#">Hi Admin  <span><?php echo $_SESSION['admin_name']  ?></span></a></li>
            </div>

            
    
            <button class="btn btn-hover" onclick="location.href='index.html' ">Logout</button>
            
        </ul>

      </nav>
    </header>

      <!--Home-->
      <section class="header">

       
      <div class="section__container header__container" id="home">

        <!--<div class="header__image">
          <img src="./assets/restaurant_1.jpeg" alt="header" />
        </div>-->

        <div class="header__content">
          <h2>Gallery Café offers a stylish dining experience with exceptional cuisine. 
            Enjoy a variety of gourmet dishes and refreshing beverages. </h2>
          <h1>cozy<span> elegance</span></h1> <br> <br>

          <div class="about">
            <p> Opening Time - 9.00 am </p>
            <p> Closing Time - 12.00 am </p>
            <p> Contact No - 037-2286950 </p>
            <p> Address - Kuliyapitiya Town, Kuliyapitiya </p>
          </div>

        </div>
      </div>
    </section>
    

    <!--Search box-->

    <div class="search-container" data-search-container>

      <div class="search-box">
        <input type="search" name="search" aria-label="Search here" placeholder="Type keywords here..."
          class="search-input">
  
        <button class="search-submit" aria-label="Submit search" data-search-submit-btn>
          <ion-icon name="search-outline"></ion-icon>
        </button>
      </div>
  
      <button class="search-close-btn" aria-label="Cancel search" data-search-close-btn></button>
  
    </div>


    <!--Dashbord-->
    <section class="menu section__container order__container" id="menu">
      <div class="container">

      
      <h3>ADMIN</h3>
        <h2 class="section__header">Admin Dashbord</h2>
          <p class="section__description">
            At Gallery Café, we take pride in serving only the highest quality food. 
            Our commitment to excellence begins with sourcing the freshest, locally grown 
            ingredients to create dishes that are both delicious and nutritious. Every meal 
            is prepared with meticulous attention to detail, ensuring that each bite is 
            bursting with flavor and goodness. Our talented chefs are dedicated to crafting 
            a menu that not only satisfies your palate but also supports sustainable and responsible
            food practices. Experience the difference that quality makes at Gallery Café, where every
            dish is a work of culinary art.
          </p>

      
      <!--Admin dashbord-->  
      <div class="sinhalaf order__grid">
      
        <div class="order__card">
          <img src="./assets/dinner.png" alt="order" />
            <h4>Book a Table</h4>
             
                <h3>Total:<span>20</span></h3>
          <button class="btn" onclick="location.href='bookingtableview.php'">View & Update</button>
        </div>

        <div class="order__card">
          <img src="./assets/parkingvi.png" alt="order" />
            <h4>Book a Car park</h4>
             
                <h3>Total:<span>20</span></h3>
          <button class="btn" onclick="location.href='carparkview.php'">View & Update</button>
        </div>

        <div class="order__card">
          <img src="./assets/user.png" alt="order" />
            <h4>User Account Manage</h4>
             
                <h3>Total:<span>20</span></h3>
          <button class="btn" onclick="location.href='userview.php'">View & Update</button>
        </div>

        <div class="order__card">
          <img src="./assets/delivery-man.png" alt="order" />
            <h4>View Order</h4>
             
                <h3>Total:<span>20</span></h3>
          <button class="btn"onclick="location.href='orderview.php'">View & Update</button>
        </div>

        
        
      </div>

  

      <img src="./assets/shape-5.png" width="921" height="1036" loading="lazy" alt="shape"
      class="shape shape-2 move-anim">
    <img src="./assets/shape-6.png" width="343" height="345" loading="lazy" alt="shape"
      class="shape shape-3 move-anim">

      </div>
      
    </section>

    <!--Footer-->
    <footer class="footer">
        <div class="section__container footer__container">
          <div class="footer__logo">
            <img src="assets/THEGALLWH.png" alt="logo" />
          </div>
          <div class="footer__content">
              <p>
                  Welcome to Gallery Café, where art and cuisine come together 
                  in perfect harmony. Nestled in the heart of Kuliyapitiya, 
                  our café offers a unique dining experience surrounded by 
                  beautiful artwork. Enjoy our thoughtfully curated menu featuring 
                  fresh,locally sourced ingredients and delectable dishes 
                  crafted with care. Whether you're here for a leisurely 
                  brunch, a cozy lunch, or an evening bite, our inviting 
                  atmosphere and friendly staff are here to ensure your visit 
                  is truly memorable. Come for the food, stay for the art, 
                  and leave inspired. 
              </p>
            <div>
              <ul class="footer__links">
                <li>
                  <span><i class="ri-map-pin-2-fill"></i></span>
                  Kuliyapitiya Town,
                  Kuliyapitiya. 
                  Sri Lanka 
                </li>
                <li>
                  <span><i class="ri-mail-fill"></i></span>
                  info@gallerycafe.com <br> <br>
                  037-2286950
                </li>
              </ul>
              <div class="footer__socials">
                <a href="#"><i class="ri-facebook-circle-fill"></i></a>
                <a href="#"><i class="ri-instagram-fill"></i></a>
                <a href="#"><i class="ri-twitter-fill"></i></a>
                <a href="#"><i class="ri-whatsapp-fill"></i></a>
              </div>
            </div>
          </div>
        </div>
        <div class="footer__bar">
          Copyright © 2024 Gallery Cafe. All rights reserved.
        </div>
      </footer>
  
      <!--scroll-->
      <script src="https://unpkg.com/scrollreveal"></script>
      <!--js link-->
      <script src="main.js"></script>
  
       <!--icon link-->
       <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
       <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    </body>
  </html>
  