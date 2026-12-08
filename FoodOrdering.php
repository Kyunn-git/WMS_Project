<?php
    session_start();
    include 'database/connect_db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Cafe's Menu</title>
    <link rel="stylesheet" href="css/FoodOrdering.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Limelight&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

</head>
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

    <div class="sidebar">
        <h2>Cafe's Menu</h2>

        <button onclick="goToMenu('appetizer')">All-day breakfast</button>
        <button onclick="goToMenu('mains')">Mains</button>
        <button onclick="goToMenu('desserts')">Desserts</button>
        <button onclick="goToMenu('drinks')">Drinks</button>
    </div>
    <main>
        <div class="FoodCatogaries" id="appetizer">
            <h2>All-day Breakfast</h2>
            <hr>
            <div class="Foods">
                <div class="FoodBox" data-priced="8">
                    <img src="imgs/bread.png" alt="nothing">
                    <p>Avocado Toast - 8$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-priced="10">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT6y0Zhcm8CfDeGncM8iyjJXo4TsExrXsvNcMEqeNk_bg&s=10" alt="nothing">
                    <p>Avocado Bagel - 10$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="14">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQX_ZxEOZCHk8NOZiCGDyXGzNQJxFZZ4AJyklfzswFrHw&s=10" alt="nothing">
                    <p>Pancakes - 14$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="12">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS50KuWUikqaO3aL_DYNxd5pQFYgsKzVbUFrYgFDZSvoA&s=10">
                    <p>Egg & Ham Croissant - 12$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="FoodCatogaries" id="mains">
            <h2>Main</h2>
            <hr>
            <div class="Foods">
                <div class="FoodBox" data-price="22">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIb4sZ_GrZqBWudYVF-KEM-CC_acoZWf-eqlwU8X7RIg&s=10" alt="nothing">
                    <p>Chicken Chop - 22$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>  
                <div class="FoodBox" data-price="30">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnuuYkc4UqK0ET8JIskKDUcVnaJEfj9_CISSJ2C0Uf8g&s=10" alt="nothing">
                    <p>Beef Steak - 30$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="26">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRYpos1dTcLytwkvsmS6V266Fe2e8fDRpD9RkI_BKYN_A&s=10" alt="nothing">
                    <p>Fish & Chips - 26$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="20">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQePjzgmde9yP2qXyAE_ylORQ9c1QvAB_S4XKX0vGesJA&s=10" alt="nothing">
                    <p>Spaghetti - 20$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
            </div>
        </div>
                <div class="FoodCatogaries" id="desserts">
            <h2>Desserts</h2>
            <hr>
            <div class="Foods">
                <div class="FoodBox" data-price="16">
                    <img src="imgs/parfait_text.png" alt="nothing">
                    <p>Fruit Parfait - 16$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="12">
                    <img src="imgs/yogurtbowl.png" alt="nothing">
                    <p>Yogurt Bowl - 12$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="18">
                    <img src="imgs/taiyaki.png" alt="nothing">
                    <p>Taiyaki Shareplate - 18$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
            </div>
        </div>
                <div class="FoodCatogaries" id="drinks">
            <h2>Drinks</h2>
            <hr>
            <div class="Foods">
                <div class="FoodBox" data-price="8">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0gQ2fPtPQB_UlueDh4oM9zqNK0Bx4dqJ4q7Bh7EPcgg&s=10" alt="nothing">
                    <p>Americano - 8$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>  
                <div class="FoodBox" data-price="10">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQOij-t9YRSi5M3H1kxfoFn2vZ6logKUSraw-h8-9f-zw&s=10" alt="nothing">
                    <p>Latte - 10$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="11">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfXgscfmAgVZdy6_OveIpriTuCUZfCEEs0CaKy5Ixl4Q&s=10" alt="nothing">
                    <p>Cappucino -11$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
                <div class="FoodBox" data-price="14">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQuX_YCxsAWXtqIc-RPyigSBe_kG-BwBUZZm54xVHQ9gw&s=10" alt="nothing">
                    <p>Hazelnut Latte - 14$</p>
                    <div class="counter">
                        <button onclick="changeQty(this, -1)">-</button>
                        <span class="quantity">0</span>
                        <button onclick="changeQty(this, 1)">+</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <div id="foodcart" onclick="openCart()">
        🛒 <span id="cartcount">0</span>
    </div>
    <div id="cart" class="popupcart" style="display: none;">
    <div class="receipt">
        <h2>☕︎ Your Coffee Roll Receipt</h2>
        <hr>
        <div id="receiptitems">
            <!-- items will appear here using js -->
        </div>
        <hr>
        <p id="subtotal">Subtotal: $0</p>
        <div class="receiptbtns">
            <button onclick="closeCart()" class="closebtn">Close</button>
            <button onclick="checkoutCart()" class="checkoutbtn">Confirm Order</button>
        </div>
    </div>
    </div>
    <script src="FoodOrdering.js"></script>
</body>
</html>
