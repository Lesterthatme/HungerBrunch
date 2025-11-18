<?php
include '../components/dbcon.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/help.css">
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <header>
        <a href="../landing-page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
            <b>Hunger's Brunch</b></a>
        <nav class="navbar">
            <a href="../landing-page.php">home</a>
            <a href="../pages/menu.php">menu</a>
            <a href="../pages/about.php">about us</a>
            <a class="active" href="../pages/help.php">help</a>
        </nav>

        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <i class="fas fa-search" id="search-icon"></i>
            <a href="../pages/login.php" class="fas fa-shopping-cart"></a>
            <a href="../pages/login.php" class="fas fa-user-circle"></a>
        </div>

    </header>

    <form action="search.php" method="post" id="search-form">
        <input type="search" placeholder="search here" name="search-box" id="search-box" />
        <label for="search-box" class="fas fa-search"></label>
        <i class="fas fa-times" id="close"></i>
    </form>

    <section class="help" style="background-color: #fff;">
        <form action="../components/help-function.php" method="post">
            <div class="help-info">
                <h1>Help Section</h1>
                <input type="text" name="name" required placeholder="Enter your fullname" class="box" maxlength="50" />
                <input type="email" name="email" required placeholder="Enter your email" class="box" maxlength="50" />
                <br>
                <label for="contact">+63 - </label>
                <input type="number" name="number" id="contact" required placeholder="Enter your number" class="number-box" maxlength="50" />
                <br />
                <textarea name="message" id="message" required placeholder="Enter your message/comment" class="comment-area" cols="30" rows="10"></textarea>
                <input type="submit" value="submit" class="btn" name="help-btn" />
            </div>
        </form>
    </section>

    <script src="../assets/js/script.js"></script>
    <script>
        let subMenu = document.getElementById("subMenu");

        function toggleMenu() {
            subMenu.classList.toggle("open-menu");
        }
    </script>
</body>

</html>