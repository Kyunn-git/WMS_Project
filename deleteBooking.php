<?php
session_start();
include 'database/connect_db.php';

    $id = $_GET["id"];
    $sql = "DELETE FROM booking WHERE bookingID = $id";
    $conn->query($sql);

header("Location: profile.php");

?>