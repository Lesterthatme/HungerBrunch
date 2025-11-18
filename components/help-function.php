<?php

require "dbcon.php";

if (isset($_POST['help-btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $date = date('Y/m/d H:i:s');

    $query = "INSERT INTO messages VALUES ('','$name', '$email', '$number', '$message', '$date', 'Unread')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("location: ../pages/help.php");
        exit(0);
    }
}
