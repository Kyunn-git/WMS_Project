<?php
    session_start();
    include 'database/connect_db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Menu</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/index.css">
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
        <script src="navbar.js"></script>
    <main>
        <div class="header">
            <h2 style="font-family: Limelight;">☕︎ Menu</h2>
            <p id="menudesc">What's a movie without a snack? Here at Coffee Roll, we offer a variety <br>
                of snacks and drinks to accompany your film experience. From sweet treats<br>
                 to savory bites, our menu is designed to satisfy every craving.</p>  
        </div>
        <div class="food">
            <div class="word">
                <h2>Avocado Toast</h2>
                <p>Freshly-baked sourdough topped with slices of avocado, cream cheese and a sunny side up egg that will for sure satisfy your cravings for the savoury and the sweet.</p>
            </div>
            <img src="imgs/bread.png">
        </div>
        <div class="food">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT6y0Zhcm8CfDeGncM8iyjJXo4TsExrXsvNcMEqeNk_bg&s=10">
            <div class="word">
                <h2>Bagel</h2>
                <p>A freshly-baked bagel with avocado, onions, cheese and a sunny side up egg.</p>
            </div>
        </div>
        <div class="food">
            <div class="word">
                <h2>Pancakes</h2>
                <p>Freshly-made pancakes topped with fruits, butter and maple syrup. For the ones who love a classic sweet breakfast.</p>
            </div>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQX_ZxEOZCHk8NOZiCGDyXGzNQJxFZZ4AJyklfzswFrHw&s=10">
        </div>
        <div class="food">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS50KuWUikqaO3aL_DYNxd5pQFYgsKzVbUFrYgFDZSvoA&s=10">
            <div class="word">
                <h2>Egg & Ham Croissant</h2>
                <p>A beautifully baked croissant with a scrambled egg and ham inside. A first bite you'll never forget.</p>
            </div>
        </div>
        <div class="food">
            <div class="word">
                <h2>Special Fruit Parfait</h2>
                <p>A delightful layering of fresh fruits, creamy yogurt, and granola in a glass. Perfect for those who love a healthy yet indulgent treat.</p>
            </div>
            <img src="imgs/parfait_text.png">
        </div>
        <div class="food">
            <img src="imgs/taiyaki.png">
            <div class="word">
                <h2>Taiyaki Share Plate</h2>
                <p>Ten pieces of taiyaki, all filled with different fillings of your choice. We offer red bean paste, custard, kaya and chocolate; one for every taste.</p>
            </div>
        </div>
        <div class="food">
            <div class="word">
                <h2>Bunny Yogurt Bowl</h2>
                <p>A freshly made yogurt topped with raspberries, strawberry sauces, bananas and an adorable bunny-shaped chocolate. Don't forget to take a picture!</p>
            </div>
            <img src="imgs/yogurtbowl.png">
        </div>
        <div class="food">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIb4sZ_GrZqBWudYVF-KEM-CC_acoZWf-eqlwU8X7RIg&s=10">
            <div class="word">
                <h2>Chicken Chop</h2>
                <p>Deep fried chicken thigh with a side of fries. A classic for the meat lovers.</p>
            </div>
        </div>
    </main>
</body>
</html>