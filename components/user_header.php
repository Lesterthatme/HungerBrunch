<?php

if (isset($message)) {
    foreach ($message as $message) {
        echo '
        <div class="message">
            <span>' . $message . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
    ';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header>
        <a href="../user/user_page.php" class="logo"><img src="../assets/images/pizza-logo.png" alt=""><b>Hunger's Brunch</b></a>
        <nav class="navbar">
            <a class="active" href="../user/user_page.php">home</a>
            <a href="../user/menu.php">menu</a>
            <a href="../user/about.php">about us</a>
            <a href="../user/help.php">help</a>
        </nav>

        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <i class="fas fa-search" id="search-icon"></i>
            <a href="../user/cart.php" class="fas fa-shopping-cart"></a>
            <a href="../user/profile.php" class="fas fa-user-circle"></a>
        </div>
    </header>

    <form action="../user/search.php" method="post" id="search-form">
        <input type="search" placeholder="search here" name="search-box" id="search-box" />
        <label for="search-box" class="fas fa-search"></label>
        <i class="fas fa-times" id="close"></i>
    </form>

</body>

</html>