<?php
    session_start();
    include 'database/connect_db.php';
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
      <p>Thank you for your payment. Your booking is confirmed.</p>
      <p>Your booking details and QR code have been sent to your email. Please show the QR code at the entrance.</p>
    </div>
    <div class="ticketWrapper">
      <div class="e-ticket">
        <h2 style="font-family: Limelight, serif;">Coffee Roll</h2>
        <p style="font-size: larger;">e-ticket</p>
        <img src="imgs/QRTicket.png">
        <p style="text-align: justify; padding: 1em;">An email has been sent to you with this e-ticket and additional information about your booking.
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