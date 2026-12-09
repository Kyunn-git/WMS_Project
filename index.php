<?php
    session_start();
    include 'database/connect_db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Coffee Roll</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <!-- Fonts (COPY FOR ALL PAGES)-->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Limelight&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
<body>
     <div id="navbar" style="z-index: 2;">
        <h1><a href="index.php">Coffee Roll</a></h1>
        <div class="navbuttons">
            <a href="Movies.php">Book</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact Us</a>
            <a href="profile.php">Profile</a>

    </div>
    </div>
    <div id="navVertical" style="z-index: 2;">
        <span id="pullNav" onclick="toggleSidebar()">></span>
        <h1><a href="index.php">Coffee Roll</a></h1>
        <div class="navbuttonsV">
            <a href="Movies.php">Book</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact Us</a>
            <a href="profile.php">Profile</a>

        </div>
    </div>
        <script src="navbar.js"></script>
        <!-- COPY-PASTE PORTION ENDS HERE -->
    <div class="mainwrap">
        
        <section id="intro">
            <div class="videocont">
             <video autoplay muted loop id="indexvideo"><source src="audiovideo/index.mp4"></video>  
            </div>
            <div class="introcont"> 
            <h1 style="font-family: Limelight;">Coffee <br>Roll</h1>
            <p>
                Welcome to Coffee Roll! We are film collective that offers daily
                movie showings in a cozy upstairs cafe. Enjoy old cinema with good company, warm atmosphere,
                and a curated selection of food and drinks.
                Whether you're a film fanatic or a watch-party foodie, give us the honor of being the hot chocolate to your movie night!</p>
            </div>
        </section>
        <section id="booking">
            <h2>Sit With Us</h2>
            <p>Our film club honors a variety of prefenreces. Films are voted to show for the week by the lovely community of filmheads
            that visit us. Want to see something special? Watch with us and contribute to the next week's film choice!
            </p>
            <div id="pastshowcase">
                <h3>Top Shows This Month</h3>
                <div id="moviecarousel">
                    <div id="caroitem">
                        <img id="card" src="imgs/kronos.jpg">
                        <p>Kronos</p>
                    </div>
                    <div id="caroitem">
                        <img id="card" src="imgs/CrystalSeer.jpg">
                        <p>Crystal Seer</p>
                    </div>
                    <div id="caroitem">
                        <img id="card" src="imgs/Traviata.jpg">
                        <p>La Traviata</p>
                    </div>
                    <div id="caroitem">
                        <img id="card" src="imgs/Hong_Kong_97.jpg">
                        <p>Hong Kong 97</p>
                    </div>
                    <div id="caroitem">
                        <img id="card" src="imgs/spirited-away.jpg">
                        <p>Spirited Away</p>
                    </div>
                </div>
                <a href="Movies.php">Book now!</a>
            </div>
        </section>
        <section id="menu">
            <div>
            <h2>Sips and Eats</h2>
            <p>
                We have a curated selection of finger foods and desserts to pair with each viewing.
                Dietary options of certain food items can be requested in house or online contacts.
                Take a look at our full menu of available tidbits from the navbar or the button below.
            </p>
            <a href="menu.php">Menu</a>
            </div>
            <div id="foodcaro">
                
                <div class="fooditem fade">
                    <p>Avocado Toast</p>
                    <img src="imgs/bread.png">
                </div>
                 <div class="fooditem fade">
                    <p>Taiyaki Sharing Plate</p>
                    <img src="imgs/taiyaki.png">
                 </div>
                 <div class="fooditem fade">
                    <p>Bunny Yogurt Bowl</p>
                    <img src="imgs/yogurtbowl.png">
                 </div>
                 <div id="prev" onclick="plusSlides(-1)"></div>
                 <div id="next" onclick="plusSlides(1)"></div>
            </div>
        </section>
        <section id="contact">
            <h2>Burning Questions?</h2>
            <p>
                The folks at Coffee Roll are here to listen to any suggestions, complaints, or rambles you have.
                Yes, even the ones about your favourite movie. Shoot us a message with our website's contact form!
            </p>
            <a href="contact.php">Inquire</a>
        </section>
    </div>
    <script src="index.js"></script>
</body>
</html>
