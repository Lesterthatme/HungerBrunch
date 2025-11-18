<?php
require "components/dbcon.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hunger's Brunch - Happiness in Every Crunch</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

  <header>
    <a href="landing-page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
      <b>Hunger's Brunch</b></a>
    <nav class="navbar">
      <a class="active" href="landing-page.php">home</a>
      <a href="pages/menu.php">menu</a>
      <a href="pages/about.php">about us</a>
      <a href="pages/help.php">help</a>
    </nav>

    <div class="icons">
      <i class="fas fa-bars" id="menu-bars"></i>
      <i class="fas fa-search" id="search-icon"></i>
      <a href="pages/login.php" class="fas fa-shopping-cart"></a>
      <a href="pages/login.php" class="fas fa-user-circle"></a>
    </div>

  </header>

  <form action="pages/search.php" method="post" id="search-form">
    <input type="search" placeholder="search here" name="search-box" id="search-box" />
    <label for="search-box" class="fas fa-search"></label>
    <i class="fas fa-times" id="close"></i>
  </form>

  <form action="" id="search-form">
    <input type="search" placeholder="search here" name="" id="search-box" />
    <label for="search-box" class="fas fa-search"></label>
    <i class="fas fa-times" id="close"></i>
  </form>


  <section class="home" id="home">
    <div class="content">
      <h3>welcome to</h3>
      <h3 style=" color: rgb(242, 204, 29);">hunger's brunch restaurant</h3>
      <p>We offer freshly made and delicious cuisines that will satisfy your hunger!</p>
      <a href="pages/menu.php" class="btn">see menu</a>
    </div>
  </section>

  <section class="about" style="background-color: #eee;">
    <div class="image">
      <img src="assets/images/pizza-logo.png" alt="" />
    </div>

    <div class="content">
      <h3 class="title"><i class="fas fa-utensils"></i>hunger's brunch restaurant</h3>
      <p>
        <b>Mission</b> <br />
        &ensp; &ensp; As we start our journey to compete with different
        pizza chains. We ensure the authenticity of our pizza by serving you
        the best pizza made by passion and hardwork. Resulting a Delicous
        and Nutritious pizza that will become a well khown PIZZA in the
        World.
      </p>
      <center>
        <a href="pages/register.php" class="logout-btn">register now</a>
      </center>
    </div>
  </section>

  <section class="products" id="menu" style="background-color: #fff;">
    <h1 class="title">Our Menu</h1>
    <div class="box-container">

      <?php
      $query = "SELECT * FROM products LIMIT 6";
      $select_products = mysqli_query($conn, $query);

      if (mysqli_num_rows($select_products) > 0) {
        while ($fetch_product = mysqli_fetch_assoc($select_products)) {
      ?>

          <form action="components/add-to-cart.php" method="post">
            <div class="box">

              <img src="dashboard/inventory/uploaded_img/<?= $fetch_product['image']; ?>" alt="">
              <a href="pages/category.php?category=<?= $fetch_product['category']; ?>" class="cat"><?= $fetch_product['category']; ?></a>

              <h3 class="name" style="margin-bottom: 2px;"><?= $fetch_product['name']; ?></h3>
              <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
              <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
              <input type="hidden" name="image" value="<?= $fetch_product['image']; ?>">
              <h2 class="desc" style="text-transform: none; font-size: 2rem; margin-bottom:5px;"><?= $fetch_product['description']; ?></h2>


              <div class="flex">
                <div class="price">₱<?= $fetch_product['price']; ?></div>
                <input type="number" name="qty" class="qty" min="1" max="99" value="1" onkeypress="if(this.value.length == 0) return flase;" />
              </div>

              <button type="submit" class="add-to-cart" name="add-to-cart" value="add to cart">add to cart</button>

            </div>

          </form>
      <?php

        }
      } else {
        echo '<p class="empty">no products added yet!</p>';
      }

      ?>

    </div>
    <center>
      <div class="more-btn">
        <a href="pages/menu.php" class="btn">view all</a>
      </div>
    </center>
  </section>

  <section class="help" style="background-color: #eee;">
    <form action="components/help-check.php" method="post">
      <div class="help-info">
        <h1>Help Section</h1>
        <input type="text" name="name" required placeholder="Enter your fullname" class="box" maxlength="50" />
        <input type="email" name="email" required placeholder="Enter your email" class="box" maxlength="50" />
        <br>
        <label for="contact">+63 - </label>
        <input type="number" name="contact" id="contact" required placeholder="Enter your number" class="number-box" maxlength="50" />
        <br />
        <textarea name="comment" id="comment" required placeholder="Enter your problem/comment" class="comment-area" cols="30" rows="10"></textarea>
        <input type="submit" value="submit" class="btn" name="help-btn" />
      </div>
    </form>
  </section>

  <!-- footer section starts  -->
  <?php include 'components/footer.php'; ?>
  <!-- footer section ends -->

  <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->

  <script src="assets/js/script.js"></script>
  <script>
    let subMenu = document.getElementById("subMenu");

    function toggleMenu() {
      subMenu.classList.toggle("open-menu");
    }
  </script>

</body>

</html>