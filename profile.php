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

    //delete booking
    if(isset($_GET["cancel"])){
    $id = $_GET["cancel"];
    $delsql = "DELETE FROM booking WHERE bookingID = $id";
    $conn->query($delsql);
    header("Location: profile.php");
    exit();
    }
    
    //edit image

    $message = "";
    $pfp = "uploads/default.jpg";

    //check for image
    if(file_exists('uploads/'."User".$id."."."jpg") || file_exists('uploads/'."User".$id."."."jpeg") || file_exists('uploads/'."User".$id."."."png") || file_exists('uploads/'."User".$id."."."pdf")){
        if(file_exists('uploads/'."User".$id."."."jpg")){
            $pfp = 'uploads/'."User".$id."."."jpg";
        }
        else if(file_exists('uploads/'."User".$id."."."jpeg")){
            $pfp = 'uploads/'."User".$id."."."jpeg";
        }
        else if(file_exists('uploads/'."User".$id."."."png")){
            $pfp ='uploads/'."User".$id."."."png";
        }
        else{
            $pfp = 'uploads/'."User".$id."."."pdf";
        }
    }
        
    // upload image
    if(isset($_POST['submit'])){
        $file = $_FILES['file'];
        $fileName = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileError = $file['error'];
        $fileType = $file['type'];
        
        $fileExt = explode('.',$fileName);
        $fileActualExt = strtolower(end($fileExt));

        $allowed = array('jpg','jpeg','png','pdf');

        if(in_array($fileActualExt,$allowed)){
            if($fileError === 0){

                if($fileSize < 500000){
                    $fileNameNew = "User".$id.".".$fileActualExt;
                    $fileDestination = 'uploads/'.$fileNameNew;
                    move_uploaded_file($fileTmpName,$fileDestination);
                    $message = "File uploaded!";
                    $pfp = $fileDestination;
                }else{
                    $message = "File is too large!";
                }

            }else{
                $message ="Error uploading file";
            }

        }else{
            $message = "Cannot upload files of this type";

        }
        }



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
        <div class="pfp">
        <img src= <?php echo($pfp)?>></br>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type='file' name='file'>
            <button type="submit" name="submit">UPLOAD</button>
            <?php echo($message) ?>
        </form> 
        <p>Username: <?php echo ($username)?></p>
        <p>Email: <?php echo ($email)?></p>
        <p>DOB: <?php echo ($birthday)?></p>

            <a class="logout" href="logout.php">Log Out</a>
    </div>

        <div class="profileRight">
            <h2>Bookings</h2>
            
            <div class="bookingsWrapper">
                    <?php
                    $booksql = "SELECT BookingID, UserID, movieDate, movieName, bookingType, seatNo FROM booking WHERE UserID = $id";
                    $bookrs = $conn->query($booksql);
                    if($bookrs->num_rows > 0){
                        while($row = $bookrs->fetch_assoc()){
                            $bookingID = $row['BookingID'];
                            $movieDate =$row['movieDate'];
                            $movieName =$row['movieName'];
                            $bookingType = $row['bookingType'];
                            $seatNo = $row['seatNo'];
                        echo '<div class="bookingItem"> 
                        <div class="bookingDetails">
                        <h3 style="font-weight:light;">'. $movieDate .'</h3> 
                        <p style=" font-size:larger; transform: translateY(-2.5vh);">
                        Showing:'. $movieName . ' </br>
                        Booking ID: BKN-'.$bookingID.'</p>
                        </div>
                        <div class="Del">
                                <a class="cancelButton" href="deleteBooking.php?id='.$bookingID.'">Cancel Booking</a>
                        </div>
                    </div>';
                    }
                    }else{
                        echo "No bookings";
                    }
                    

                    
                    ?>

            </div>
            
        </div> 
    </div>

</body>
</html>