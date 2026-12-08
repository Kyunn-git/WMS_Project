<?php
    session_start();
    include 'database/connect_db.php';

    if(!isset($_SESSION['email'])){
        header("Location: login.php");
        exit();
    }
    $email = $_SESSION['email'];

    //get data of user from database

    $stmt = $conn->prepare("SELECT id, username, email, birthday FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id, $username, $email_db, $birthday);
    $stmt->fetch();
    $stmt->close();


    //edit image

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Profile</title>
<link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/profile.css">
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

    <div class="mainwrapper">
        <div class="profileLeft">
        <img src="bread.png"></br>
        <button>Edit Image</button>
        <p>Username: <?php echo ($username)?></p>
        <p>Email: <?php echo ($email)?></p>
        <p>DOB: <?php echo ($birthday)?></p>
        </div>

        <div class="profileRight">
            <h2>Bookings</h2>
            <div class="bookingsWrapper">

            </div>
        </div> 
    </div>
    <a href="logout.php">Log Out</a>
        
</body>
</html>