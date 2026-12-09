<?php
session_start();
include 'database/connect_db.php';

    $message="";
    if(isset($_POST['submit'])){
        $username = $_POST["username"];
        $password = $_POST["password"];
        $email = $_POST["email"];
        $birthday = $_POST["birthday"];

        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        //check email
        $checkEmailStmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $checkEmailStmt->bind_param("s", $email);
        $checkEmailStmt->execute();
        $checkEmailStmt->store_result();

        if($checkEmailStmt->num_rows > 0){
            $message ="Email already registered.";
        }
        //creates the account (CRUD Create)
        else{
            $query = "INSERT INTO users(id, username, email, user_password, birthday) VALUES('', '$username', '$email', '$hashed_pass','$birthday')";
        if(!mysqli_query($conn, $query)){
            echo "ERROR";
            
        }
        else{
            $message="account registered!";
        }
        
     }
        
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Coffee Roll</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/signup.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<div class="wrapper">
    <section class="card">
        <h2>Create an Account</h2>

        <form method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required><br>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required><br>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" required><br>
            <label for="birthday">Birthday</label>
            <input type="date" id="birthday" name="birthday" required><br>
            <button class="submit_button" type="submit" name="submit">Register</button> 
        </form>
        <?php if ($message): ?>
        <?php echo $message; ?>
        <?php endif; ?>
        <p class="switch">Already have an account? <a href="login.php">Log in here</a></p>
    </section>
</div>
</body>
</html>