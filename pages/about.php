<?php

include '../components/dbcon.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About US</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <link rel="stylesheet" href="../assets/css/about.css" />
  <link rel="stylesheet" href="../assets/css/header.css">

</head>

<body>

  <header>
    <a href="../landing-page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
      <b>Hunger's Brunch</b></a>
    <nav class="navbar">
      <a href="../landing-page.php">home</a>
      <a href="../pages/menu.php">menu</a>
      <a class="active" href="../pages/about.php">about us</a>
      <a href="../pages/help.php">help</a>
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

  <h1 class="heading">about us</h1>
  <h3 class="title">welcome to our restaurant</h3>

  <section class="about-page" style="background-color: #fff;">

    <div class="image">
      <img src="../assets/images/pizza-logo.png" alt="" />
    </div>

    <div class="content">
      <p>
        <b>Mission</b> <br />
        &ensp; &ensp; As we start our journey to compete with different
        pizza chains. We ensure the authenticity of our pizza by serving you
        the best pizza made by passion and hardwork. Resulting a Delicous
        and Nutritious pizza that will become a well khown PIZZA in the
        World.
        <br> <br>
        <b>Vission</b> <br />
        &ensp;&ensp;To become the world's most delicous andt Nutritious
        Pizza, made espacially for customers.
        <br />
        &ensp;&ensp;To improve our service and to satisfy every customers in
        every bites of our pizza.

      </p>

      <center>
        <a href="register.php" class="btn">register now</a>
      </center>

    </div>
  </section>

  <?php include "../components/footer.php"; ?>

  <script src="../assets/js/script.js"></script>
  <script>
    let subMenu = document.getElementById("subMenu");

    function toggleMenu() {
      subMenu.classList.toggle("open-menu");
    }
  </script>
</body>

</html>