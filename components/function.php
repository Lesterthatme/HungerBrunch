<?php

require 'dbcon.php';

if (isset($_POST['register-btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $contact = filter_var($contact, FILTER_SANITIZE_NUMBER_INT);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);
    $confirm = mysqli_real_escape_string($conn, $_POST['confirm']);

    // $image = $_FILES['image']['name'];
    // $image_tmp_name = $_FILES['image']['tmp_name'];
    // $image_size = $_FILES['image']['size'];
    // $image_folder = 'uploaded_img/' . $image;

    // $select = $conn->prepare("SELECT * FROM users WHERE email = '$email'");
    // $select->execute([$email]);

    $select = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $select);

    if (mysqli_num_rows($result) > 0) {

        $error[] = 'user already exist!';
    } else {

        if ($pass != $confirm) {
            $error[] = 'confirm password not matched!';
        } else {
            $insert = "INSERT INTO users (name, email, address, contact, pass) VALUES ('$name', '$email', '$address', '$contact', '$pass')";
            $final = mysqli_query($conn, $insert);
            if ($final) {
                header("Location:../login.php");
                exit(0);
            }
        }
    }


    // if ($fullname != '' || $email != '' || $address != '' || $contact != '' || $pass != '' || $confirm != '') {
    //     $query = "INSERT INTO users (fullname, email, address, contact, pass, confirm) VALUES ('$fullname', '$email', '$address', '$contact', '$pass', '$confirm')";

    //     $results = mysqli_query($conn, $query);

    //     if ($results) {
    //         header("Location:../landing-page.php");
    //         exit(0);
    //     }
    // }
}
