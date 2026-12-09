<?php
    session_start();
    include 'database/connect_db.php';

    if(!isset($_SESSION['email'])){
        header("Location: login.php");
    }

    $message= "";
    if(isset($_POST['bookMovie'])){
        session_start();
        $_SESSION['movie'] = $_POST["bookMovie"];
        $message = $_SESSION['movie'];

        // store dates
        if($_SESSION['movie'] === "The Crystal Seer"){
            $_SESSION['date'] = "2026-11-15";
        }
        else if($_SESSION['movie'] === "Kronos"){
            $_SESSION['date'] = "2026-11-19";
        }
        else if($_SESSION['movie'] === "La Traviata"){
            $_SESSION['date'] = "2026-11-21";
        }
        else if($_SESSION['movie'] === "Spirited Away"){
            $_SESSION['date'] = "2026-12-1";
        }
        else if($_SESSION['movie'] === "Hong Kong 1997"){
            $_SESSION['date'] = "2026-12-6";
        }


        header("Location: seatbooking.php");
        exit();

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/MovieStyle.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="movies.js"></script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Limelight&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <title>☕︎ Movies</title>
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
    <div class="header">
        <p id="welcome" style="font-family: Limelight;">☕︎ Movies</p>
        <p id="welcdesc">Siri, play Coffee & TV by Blur. Here is Coffee Roll's catalogue of films! 
            Our little team makes sure to update our catalogue <br> often so that no one goes hungry (or thirsty!) for a
            quick watch. We're not just any old cinema, though; we keep      <br>  limited slots for each film,
        leaving ample room for everyone to meet fellow film enthusiasts over a few snacks.</p>
        <div class="audiodiv"> Whirr - Coffee & TV: <audio controls><source src="audiovideo\CoffeenTV.mp3">Your browser does not support audio files!</audio></div>
    </div>
    <div class="filterbtns">
        <button class="filter" data-target="all">Show All</button>
        <button class="filter" data-target="november">November Shows</button>
        <button class="filter" data-target="december">December Shows</button>
        <button class="filter" data-target="upcoming">Dates TBD</button>
    </div>
    <div class="upcoming">
        <div class="movie movie1" data-category="november">
            <div class="showinfo">
                <h3>The Crystal Seer</h3>
                <p>Release: 2026</p>
                <p>A mysterious journey into the unknown...</p>
                <p>15/11/2026 | 3:00PM-5:00PM</p>
                <form method="POST">
                Book now: <input type="submit" name="bookMovie" value="The Crystal Seer" >
                </form>
            </div>
        </div>
        <div class="movie movie2" data-category="november">
            <div class="showinfo">
                <h3>Kronos</h3>
                <p>Release: 1957</p>
                <p>A thrilling adventure through time...</p>
                <p>19/11/2026 | 11:00AM-1:00PM</p>
                <form method="POST">
                Book now: <input type="submit" name="bookMovie" value="Kronos" >
                </form>    
            </div>
        </div>
        <div class="movie movie3" data-category="november">
            <div class="showinfo">
                <h3>La Traviata</h3>
                <p>Release: 1982</p>
                <p>A timeless tale of love and sacrifice...</p>
                <p>21/11/2026 | 7:00PM-9:00PM</p>
                <form method="POST">
                Book now: <input type="submit" name="bookMovie" value="La Traviata" >
                </form>    
            </div>
        </div>
        <div class="movie movie4" data-category="december">
            <div class="showinfo">
                <h3>Spirited Away</h3>
                <p>Release: 2001</p>
                <p>The supernatural adventure of a little heroine...</p>
                <p>01/12/2026 | 11:00AM-1:00PM</p>
                <form method="POST">
                Book now: <input type="submit" name="bookMovie" value="Spirited Away">
                </form>
            </div>
        </div>
        <div class="movie movie5" data-category="december">
            <div class="showinfo">
                <h3>Hong Kong 1997</h3>
                <p>Release: 1994</p>
                <p>A look back on Hong Kong's history...</p>
                <p>06/12/2026 | 5:00PM-7:00PM</p>
                <form method="POST">
                Book now: <input type="submit" name="bookMovie" value="Hong Kong 1997">
                </form>
            </div>
        </div>
        <div class="movie movie6">
            <div class="tbd">
                <h3>TBD</h3>
                <p>Coming soon...</p>
            </div>
        </div>
        <div class="movie movie7">
            <div class="tbd">
                <h3>TBD</h3>
                <p>Coming soon...</p>
            </div>
        </div>
        <div class="movie movie8">
            <div class="tbd">
                <h3>TBD</h3>
                <p>Coming soon...</p>
            </div>
        </div>
        <div id="noMoviesMsg" class="hidden" style= "position: absolute; top: 25%; left: 78%; transform: translate(-50%, -50%); width: 100%; margin-top: 1vw; font-family: 'PT Serif', serif; font-size: 1.5em; color: #FFE2D1;">
        No movies scheduled for this category yet. Stay tuned! ☕︎
        </div>
    </div>
    <h2>Showtimes</h2>
    <p class="tbls">For ease of viewing: all our showtimes, consistently updated.</p>
    <table id="dates">
        <tr>
            <th>Movie</th>
            <th>Show Date</th>
            <th>Show Time</th>

        </tr>
        <tr>
            <td>The Crystal Seer</td>
            <td>15/11/2026</td>
            <td>3:00PM-5:00PM</td>
</td>
        </tr>
        <tr>
            <td>Kronos</td>
            <td>19/11/2026</td>
            <td>11:00AM-1:00PM</td>
        </tr>
        <tr>
            <td>La Traviata</td>
            <td>21/11/2026</td>
            <td>7:00PM-9:00PM</td>
        </tr>
        <tr>
            <td>Spirited Away</td>
            <td>01/12/2026</td>
            <td>11:00AM-1:00PM</td>
        </tr>
        <tr>
            <td>Hong Kong 1997</td>
            <td>06/12/2026</td>
            <td>5:00PM-7:00PM</td>
        </tr>
    </table>
    <?php if($message) ?>
    <?php echo $message ?>

</body>
</html>