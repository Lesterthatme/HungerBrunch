<?php

error_reporting(0);
session_start();

require "dbcon.php";


if (isset($_POST['login-btn'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    $query2 = "SELECT * FROM admins WHERE email='$email'";
    $result2 = mysqli_query($conn, $query2);

    if (mysqli_num_rows($result) == 1 || mysqli_num_rows($result2) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($row['email'] === $email && $row['pass'] === $pass) {
            $_SESSION['email'] = $row['email'];
            $_SESSION['pass'] = $row['pass'];
            $_SESSION['user_ID'] = $row['user_ID'];
            header("Location:../user/profile.php");
            exit(0);
        } else if (mysqli_num_rows($result2) == 1) {
            $row = mysqli_fetch_assoc($result2);
            if ($row['email'] === $email && $row['pass'] === $pass) {
                $_SESSION['email'] = $row['email'];
                $_SESSION['pass'] = $row['pass'];
                $_SESSION['admin_ID'] = $row['admin_ID-ID'];
                header("Location: ../dashboard/other pages/dashboard.php");
                exit();
            }
        } else {
            // session_start();
            $message = "Email or password do not match";

            $_SESSION['loginMessage'] = $message;

            header("Location: ../pages/login.php");
            exit();
        }
    } else {
        // session_start();
        $message = "Unregistered account!";
        $_SESSION['loginMessage'] = $message;
        header("Location: ../pages/login.php");
        exit();
    }
}
// } else {
//     session_start();
//     $message = "Email or password do not match";
//     $_SESSION['loginMessage'] = $message;
//     header("Location: ../pages/login.php");
//     exit();
// }
