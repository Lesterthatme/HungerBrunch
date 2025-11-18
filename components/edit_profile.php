<?php

require "dbcon.php";

if (isset($_POST['edit-profile'])) {
    $user_ID = mysqli_real_escape_string($conn, $_POST['user_ID']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $landmark = mysqli_real_escape_string($conn, $_POST['landmark']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $query = "UPDATE users SET name = '$name', email = '$email', address='$address', landmark='$landmark', contact='$contact', pass='$pass' WHERE user_ID = '$user_ID'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: ../user/profile.php");
        exit();
    }
} else {
    header("Location: ../user/update_profile.php");
    exit();
}
