<?php

require '../components/dbcon.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Log-in</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="../assets/css/login.css" />
  <link rel="stylesheet" href="../assets/css/header.css">
</head>

<body>

  <!-- header section starts  -->
  <header>
    <a href="../landing-page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
      <b>Hunger's Brunch</b></a>
    <nav class="navbar">
      <a href="../landing-page.php">home</a>
      <a href="menu.php">menu</a>
      <a href="about.php">about us</a>
      <a href="help.php">help</a>
    </nav>

    <div class="icons">
      <i class="fas fa-bars" id="menu-bars"></i>
      <i class="fas fa-search" id="search-icon"></i>
      <a href="login.php" class="fas fa-shopping-cart"></a>
      <a href="login.php" class="fas fa-user-circle"></a>
    </div>

  </header>
  <!-- header section ends -->

  <form action="search.php" method="post" id="search-form">
    <input type="search" placeholder="search here" name="search-box" id="search-box" />
    <label for="search-box" class="fas fa-search"></label>
    <i class="fas fa-times" id="close"></i>
  </form>

  <section class="form-container" style="background-color: #fff;">
    <form action="../components/login-check.php" method="post">
      <h3>login now
        <?php
        error_reporting(0);
        session_start();
        session_destroy();?>
        <h2 style="background-color: rgba(220,20,60,0.8); color:white; text-transform:none; font-size:20px">
          <?php echo $_SESSION['loginMessage']; ?></h2>
        <?php ?>
      </h3>
      <input type="email" name="email" required placeholder="Enter your email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')" />
      <input type="password" name="pass" required placeholder="Enter your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')" />
      <br />
      <input type="submit" name="login-btn" value="login now" class="btn" />
      <p>
        don't have an account yet? <a href="register.php"><br>register now</a>
      </p>
    </form>
  </section>

  <!-- footer section starts  -->
  <?php include '../components/footer.php'; ?>
  <!-- footer section ends -->

  <!-- custom js file link  -->
  <script src="../assets/js/script.js"></script>

</body>

</html>