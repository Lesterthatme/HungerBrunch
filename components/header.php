<?php
include 'dbcon.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hunger's Brunch - Happiness in Every Crunch</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- <link rel="stylesheet" href="../assets/css/style.css" /> -->
</head>

<body>
    <header>
        <section class="flex">
            <a href="../landing-page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
                <b>Hunger's Brunch</b></a>
            <nav class="navbar">
                <a class="active" href="../landing-page.php">home</a>
                <a href="../pages/menu.php">menu</a>
                <a href="../pages/about.php">about us</a>
                <a href="../pages/help.php">help</a>
            </nav>

            <div class="icons">
                <i class="fas fa-bars" id="menu-bars"></i>
                <i class="fas fa-search" id="search-icon"></i>
                <a href="../pages/login.php" class="fas fa-shopping-cart"></a>
                <a href="../pages/login.php" class="fas fa-user-circle"></a>
            </div>
        </section>
    </header>

    <form action="../pages/search.php" method="post" id="search-form">
        <input type="search" placeholder="search here" name="search-box" id="search-box" />
        <label for="search-box" class="fas fa-search"></label>
        <i class="fas fa-times" id="close"></i>
    </form>

    <script src="../assets/js/script.js"></script>
    <script>
        let subMenu = document.getElementById("subMenu");

        function toggleMenu() {
            subMenu.classList.toggle("open-menu");
        }
    </script>
</body>

</html>