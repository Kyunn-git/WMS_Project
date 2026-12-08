<?php
    session_start();
    include 'database/connect_db.php';
   
    if(!isset($_SESSION['movie'])){
        header("Location: Movies.php");
        exit();
    }
    // get info
      $movie = $_SESSION['movie'];
      $date = $_SESSION['date'];
      $bookingType = $_SESSION['bookingType'];
      $seat = $_SESSION['seat'];

      $membership = "";

      try{
     if(isset($_SESSION['movie'],$_SESSION['date'],$_SESSION['bookingType'],$_SESSION['seat'])){
        
      
      //check if logged in
        if(isset($_SESSION['email'])){
          $email = $_SESSION['email'];
          $useridstmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
          $useridstmt->bind_param("s", $email);
          $useridstmt->execute();
          $useridstmt->bind_result($id);
          $useridstmt->fetch();
          $useridstmt->close();
          
          $query = "INSERT INTO booking(BookingID, UserID, movieDate, movieName, bookingType, seatNo)
          VALUES('','$id','$date','$movie','$bookingType','$seat')";
          if(!mysqli_query($conn, $query)){
            echo "DATA INSERT FAILED";
          }
          $membership = "<p>You have a membership perk!<br> (Collect a drink of your choice upon entry)</p>";
          }
     }
      else{
        $query = "INSERT INTO booking(BookingID, UserID, movieDate, movieName, bookingType, seatNo)
            VALUES('',NULL,'$date','$movie','$bookingType','$seat')";
            if(mysqli_query($conn, $query)){
              echo "DATA INSERTED";
            }
            }

     }
      catch (Exception $e){
        echo 'Caught exception: ', $e->getMessage(), "\n";
     }
     unset($_SESSION['movie']);
     unset($_SESSION['date']);
     unset($_SESSION['bookingType']);
     unset($_SESSION['seat']);
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Confirmation</title>
    <link rel="stylesheet" href="css/confirmation.css">
    <link rel="stylesheet" href="css/main.css">
 <link rel="preconnect" href="https://fonts.googleapis.com">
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
  <main>
    <div class="page-head">
      <h1>You're booked!</h1>
      <p>Your booking is confirmed.</p>
      <p> Please save this ticket somewhere safe, and show the QR code at the entrance.</p>
    </div>
    <div class="ticketWrapper">
      <div class="e-ticket">
        <h2 style="font-family: Limelight, serif;">Coffee Roll</h2>
        <p style="font-size: larger;">e-ticket</p>
        <p>Movie: <?php echo($movie)?></p>
        <p>Date: <?php echo($date)?></p>
        <p> <?php echo($bookingType)?> booking (Seat: <?php echo($seat)?>)<p>
        <img src="imgs/QRTicket.png">
        <?php echo($membership)?>
        <p style="text-align: justify; padding: 1em;">
          Please make sure at least one person arrives 5 minutes before your booking, to prevent the slot from being let go.
        </p>
      </div>
      <div class="actions">
      <a class="btn btn--olive" href="index.php">Back to home</a>
    </div>
    </div>
  </main>
</body>
</html>