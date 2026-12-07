<?php
session_start();
include 'database/connect_db.php'; 

    if(isset($_POST['submit'])){
        $username = $_POST['user'];
        $password = $_POST['pass'];

        $sql = "select * from login where username = '$username' and password = '$password'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if($count==1){
            header("Location:welcome.php");
        }
        else{
            echo `<script>
                window.location.href = "index.php";
                alert("Login failed. Invalid username or password!!!")
            </script>` ;
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Login</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css">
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
            <a href="login.php">Login</a>
        </div>
    </div>
    <div id="navVertical" style="z-index: 2;">
        <span id="pullNav" onclick="toggleSidebar()">&gt;</span>
        <h1><a href="index.php">Coffee Roll</a></h1>
        <div class="navbuttonsV">
            <a href="Movies.php">Book</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact Us</a>
            <a href="login.php">Login</a>
        </div>
    </div>
    <script src="navbar.js"></script>

    <main class="login-page">
        <section class="login-card" aria-labelledby="loginTitle">
            <h2 id="loginTitle">Welcome back</h2>
            <p class="login-sub">Log in to book your next watch party.</p>

            <?php if ($error !== ''): ?>
                <p class="login-error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="login.php" novalidate>
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           value="<?= htmlspecialchars($username) ?>"
                           autocomplete="username" placeholder="Enter your username" required>
                    <span class="error-msg" id="usernameError"></span>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           autocomplete="current-password" placeholder="Enter your password" required>
                    <span class="error-msg" id="passwordError"></span>
                </div>

                <button class="btn" type="submit">Log in</button>
            </form>

            <p class="login-alt">New here? <a href="register.php">Create an account</a></p>
        </section>
    </main>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function (e) {
        var u = document.getElementById('username');
        var p = document.getElementById('password');
        var ok = true;
        document.getElementById('usernameError').textContent = '';
        document.getElementById('passwordError').textContent = '';
        if (u.value.trim() === '') {
            document.getElementById('usernameError').textContent = 'Please enter your username.';
            ok = false;
        }
        if (p.value === '') {
            document.getElementById('passwordError').textContent = 'Please enter your password.';
            ok = false;
        }
        if (!ok) e.preventDefault();
    });
    </script>
</body>
</html>
