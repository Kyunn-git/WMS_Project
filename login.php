<?php
session_start();
include 'database/connect_db.php';

if(isset($_SESSION['email'])){
    header("Location: profile.php");
    exit();
}

$message="";
if(isset($_POST['submit'])){
    $email = $_POST["email"];
    $password = $_POST["password"];

    // get password from database

    $stmt = $conn->prepare("SELECT user_password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0){
        $stmt->bind_result($hash_pass);
        $stmt->fetch();

        if(password_verify($password, $hash_pass)){
            //login successful! store variables
            $message = "Login Successful";
            session_start();
            $_SESSION['email'] = $email;
            header("Location: profile.php");
            exit();
        } else{
            $message = "<br> Incorrect Password";
        }
        } else{
            $message = "<br> Email not found. Register first!";
        }
        $stmt->close();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Contact Us</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/logins.css">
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
        <!-- COPY-PASTE PORTION ENDS HERE -->
    <div class="wrapper">
        <section class="card">
        <h1>Login</h1>
        <form id="loginForm" method="POST">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" autocomplete="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>

             <button class="submit_button" type="submit" name="submit">login</button> 

            <?php if($message) ?>
            <?php echo $message ?>
            <p class="switch">Don’t have an account? <a href="signup.php">Sign up here!</a></p>
        </form>
        </section>
    </div>
</body>
</html>
