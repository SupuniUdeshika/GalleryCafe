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
          <li><a href="#menu">MENU</a></li>
          <li><a href="#table">Book a Table</a></li>
          <li><a href="#park">PARKING</a></li>
          


            <div class="header-btn-group mx-3">
              <button class="search-btn" aria-label="Search" data-search-btn>
                <ion-icon name="search-outline"></ion-icon>
              </button>
            </div>

            <div class="header-btn-group mx-3">
                <button class="search-btn"  aria-label="Search" data-search-btn>
                  <ion-icon name="person-outline"></ion-icon>
                  <li><a href="#">Hi Customer <span><?php echo $_SESSION['user_name']  ?></span></a></li>
                </button>
            </div>
    
            <button class="btn btn-hover" onclick="location.href='#table' ">Reservation</button>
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

    <!--Menu-->
    <section class="menu section__container order__container" id="menu">
      <div class="container">

      
      <h3>MENU</h3>
        <h2 class="section__header">CHOOSE & ENJOY</h2>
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





      <ul class="fiter-list">

        <li>
          <button class="btn filter-btn" type="submit" onclick="allsh()">All </button>
        </li>


        <li>
        <button class="btn filter-btn" type="submit" onclick="sinhala()">Sri Lankan </button>
      </li>
      

      
        <li>
        <button class="btn filter-btn" type="submit" onclick="english()">English</button>
      </li>
      

      
        <li>
        <button class="btn filter-btn" type="submit" onclick="dishes()">Side Dishes</button>
        </li>
      

      
        <li>
        <button class="btn filter-btn" type="submit" onclick="beverages()">Beverages</button>
        </li>
      

    
        <li>
        <button class="btn filter-btn" type="submit" onclick="packges()">Packages</button>
      </li>

    </ul>

      <!--Sri Lankan Category-->  
      <div class="sinhalaf order__grid">
      
        <div class="order__card">
          <img src="./assets/srilankan/pittu.jpeg" alt="order" />
            <h4>Pittu</h4>
              <p>
                Experience the rich flavors of our traditional Sri Lankan pittu.
              </p>
                <h3>Rs.150.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="./assets/srilankan/Hopper.jpg" alt="order" />
            <h4>Hoppers</h4>
              <p>
                Savor the exquisite taste of traditional Sri Lankan hoppers, freshly made.
              </p>
                <h3>Rs.30.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="./assets/srilankan/string hoppers 2.jpeg" alt="order" />
            <h4>String Hoppers</h4>
              <p>
                Enjoy authentic Sri Lankan string hoppers.
              </p>
                <h3>Rs.10.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>
        
      </div>

      <!--English Category-->
      <div class="englishf order__grid">
      

      
        <div class="order__card">
          <img src="assets/english/burgerr.jpeg" alt="order" />
            <h4>Burger</h4>
              <p>
                Juicy, handcrafted burgers with quality ingredients.
              </p>
                <h3>Rs.650.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/english/OIP.jpeg" alt="order" />
            <h4>Hot Dog</h4>
              <p>
                Flavorful hot dogs with premium toppings.
              </p>
                <h3>Rs.650.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/english/sandwich.jpeg" alt="order" />
            <h4>Sandwich</h4>
              <p>
                Fresh, gourmet sandwiches with finest ingredients.
              </p>
                <h3>Rs.350.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>
        
      </div>

    <!--Side Dishes Category-->
      <div class="dishesf order__grid">
      
      
        <div class="order__card">
          <img src="assets/Side dishes/Soup.jpg" alt="order" />
            <h4>Soup</h4>
              <p>
                Comforting homemade soups with fresh ingredients.
              </p>
                <h3>Rs.550.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/Side dishes/potato chips.png" alt="order" />
            <h4>Potatoe Chips</h4>
              <p>
                Crispy, seasoned potato chips made daily.
              </p>
                <h3>Rs.500.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/Side dishes/lasangan 3.jpeg" alt="order" />
            <h4>Lasanga</h4>
              <p>
                Experience the rich, comforting flavors of our cheesy Italian lasagna.
              </p>
                <h3>Rs.450.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>
        
      </div>

    <!--Beverages Category-->
    <div class="beveragesf order__grid">
      

      
        <div class="order__card">
          <img src="assets/Beverages/avacado.jpg" alt="order" />
            <h4>Avacado</h4>
              <p>
                Creamy avocado juice, fresh and nutritious.
              </p>
                <h3>Rs.400.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/Beverages/orange.jpg" alt="order" />
            <h4>Orange</h4>
              <p>
                Enjoy our fresh, tangy orange juice, made from the finest oranges.
              </p>
                <h3>Rs.400.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/Beverages/milks.jpeg" alt="order" />
            <h4>Milkshakes</h4>
              <p>
                Rich, creamy milkshakes with premium ingredients.
              </p>
                <h3>Rs.550.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>
      </div>

      <!--Packages Category-->
      <div class="packagesf order__grid">
      

      
        <div class="order__card">
          <img src="assets/pakages/english pkj.jpeg" alt="order" />
            <h4>Modern Combo</h4>
              <p>
                Affordable package breakfast items.
              </p>
                <h3>Rs.990.00</h3>
          <button class="btn">ORDER NOW</button>
        </div>

        <div class="order__card">
          <img src="assets/pakages/juice.jpeg" alt="order" />
            <h4>Thirsty Pack</h4>
              <p>
                Get these all juice cups (small to large) under same category
              </p>
                <h3>Rs.1000.00</h3>
          <button class="btn" onclick="location.href='#orderfood' ">ORDER NOW</button>
        </div>
      </div>

      <img src="./assets/shape-5.png" width="921" height="1036" loading="lazy" alt="shape"
      class="shape shape-2 move-anim">
    <img src="./assets/shape-6.png" width="343" height="345" loading="lazy" alt="shape"
      class="shape shape-3 move-anim">

      </div>

     
      
    </section>

     <!--Oder Now-->
     <section class="orderfood" id="orderfood">


     <div class="section__container reservation__container">
          <h3>RESERVATION</h3>
          <h2 class="section__header">ORDER NOW</h2>
          <form action="order.php" method="post">
            <input type="text" name="Name" required placeholder="NAME" />
            <input type="email" name="Email" required placeholder="EMAIL" />
            <input type="date" name="Date" required placeholder="DATE" />
            <input type="time" name="Time" required placeholder="TIME" />
            <select name="Food" required class="input-field">
                <option value="Pittu">Pittu</option>
                <option value="Hoppers">Hoppers</option>
                <option value="String Hoppers">String Hoppers</option>
                <option value="Burger">Burger</option>
                <option value="Hot Dog">Hot Dog</option>
                <option value="Sandwich">Sandwich</option>
                <option value="Soup">Soup</option>
                <option value="Potatoe Chips">Potatoe Chips</option>
                <option value="Lasanga">Lasanga</option>
                <option value="Avacado">Avacado</option>
                <option value="Orange">Orange</option>
                <option value="Milkshakes">Milkshakes</option>
                <option value="Modern Combo">Modern Combo</option>
                <option value="Thirsty Pack">Thirsty Pack</option>
              </select>
            <button class="btn" name="Oder" type="submit">ORDER NOW</button>
          </form>
        </div>
        <img src="assets/reservation-bg-1.png"alt="reservation"class="reservation__bg-1"/>
        <img src="assets/reservation-bg-2.png"alt="reservation"class="reservation__bg-2"/>
  
      </section>


         <!--book a table-->
        <section class="reservation" id="table">

        <div class="section__container reservation__container">
          <h3>RESERVATION</h3>
          <h2 class="section__header">BOOK YOUR TABLE</h2>
          <form action="bookingTable.php" method="post">
            <input type="text" name="name" required placeholder="NAME" />
            <input type="email" name="email" required placeholder="EMAIL" />
            <input type="date"  name="date" required placeholder="DATE" />
            <input type="time" name="time" required placeholder="TIME" />
            <input type="number" name="person" required placeholder="PEOPLE" />
            <button class="btn" name="find" type="submit">FIND TABLE</button>
          </form>
        </div>
  
        <img src="assets/reservation-bg-1.png"alt="reservation"class="reservation__bg-1"/>
        <img src="assets/reservation-bg-2.png"alt="reservation"class="reservation__bg-2"/>
  
      </section>
      
  
      <!--Parking-->
      <section class="park" id="park">
  
        <div class="section__container reservation__container">
          <h3>Parking</h3>
          <h2 class="section__header">Park your Vehicle </h2>
  
          <form action="bookingcarpark.php" method="post">
            <input type="text" name="Name" required placeholder="NAME" />
            <input type="contactno" name="Contact" required placeholder="Contact No" />
            <input type="date" name="Date" required placeholder="DATE" />
            <input type="time" name="Time" required placeholder="TIME" />
            <input type="Vehicle Name and Number" required name="Model" placeholder="Vehicle Name and No" />
            <button class="btn" name="park" type="submit">PLACE</button>
          </form>
          
        </div>
  
        <img src="assets/reservation-bg-1.png"alt="reservation"class="reservation__bg-1"/>
        <img src="assets/reservation-bg-2.png"alt="reservation"class="reservation__bg-2"/>
  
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
                  Colombo,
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
  