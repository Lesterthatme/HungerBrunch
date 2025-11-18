<?php
require "dbcon.php";

if (isset($_POST['register-btn'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $landmark = mysqli_real_escape_string($conn, $_POST['landmark']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);
    $confirm = mysqli_real_escape_string($conn, $_POST['confirm']);

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        session_start();
        $message = "Email already exist!";

        $_SESSION['registerMessage'] = $message;

        header("Location: ../pages/register.php");
        exit(0);
    } else {
        if ($pass != $confirm) {
            session_start();
            $message = "Password does not match!";

            $_SESSION['registerMessage'] = $message;

            header("Location: ../pages/register.php");
            exit();
        } else {

            $insert = "INSERT INTO users (name, email, address, landmark, contact, pass) VALUES ('$name', '$email', '$address', '$landmark', '$contact', '$pass')";
            $insert_query = mysqli_query($conn, $insert);

            if ($insert_query) {
                header("Location: ../pages/login.php");
                exit();
            }
        }
    }
} else {
    header("Location: ../pages/register.php");
    exit();
}
