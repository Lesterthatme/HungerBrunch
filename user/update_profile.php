<?php
include '../components/dbcon.php';

session_start();

if (isset($_SESSION['user_ID'])) {
  $user_ID = $_SESSION['user_ID'];
} else {
  $user_ID = '';
  header('location:user_page.php');
};

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>register</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="../assets/css/register.css" />
</head>

<body>

  <header>
    <a href="user_page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
      <b>Hunger's Brunch</b></a>
    <nav class="navbar">
      <a href="user_page.php">home</a>
      <a href="menu.php">menu</a>
      <a href="about.php">about us</a>
      <a href="help.php">help</a>
    </nav>

    <div class="icons">
      <i class="fas fa-bars" id="menu-bars"></i>
      <i class="fas fa-search" id="search-icon"></i>
      <a href="cart.php" class="fas fa-shopping-cart"></a>
      <a href="profile.php" class="fas fa-user-circle"></a>
    </div>

  </header>

  <form action="search.php" method="post" id="search-form">
    <input type="search" placeholder="search here" name="search-box" id="search-box" />
    <label for="search-box" class="fas fa-search"></label>
    <i class="fas fa-times" id="close"></i>
  </form>

  <section class="form-container" style="background-color: #fff;">
    <?php
    if (isset($_GET['edit-btn'])) {
      $user_ID = mysqli_real_escape_string($conn, $_GET['edit-btn']);
      $query = "SELECT * FROM users WHERE user_ID='$user_ID'";
      $run_query = mysqli_query($conn, $query);

      if (mysqli_num_rows($run_query) > 0) {
        $row = mysqli_fetch_array($run_query);

    ?>


        <form action="../components/edit_profile.php" method="post">
          <h3>update profile</h3>
          <input type="hidden" id="user_ID" name="user_ID" value="<?= $row['user_ID']; ?> ">
          <input type="text" name="name" required placeholder="Enter your fullname" class="box" maxlength="50" value="<?= $row['name']; ?> " />
          <input type="email" name="email" required placeholder="Enter your email" class="box" maxlength="50" value="<?= $row['email']; ?>" />
          <input type="text" name="address" required placeholder="Enter your address" class="box" maxlength="50" value="<?= $row['address']; ?>" />
          <input type="text" name="landmark" required placeholder="Enter your nearest landmark" class="box" maxlength="50" value="<?= $row['landmark']; ?>" />
          <br>
          <input type="number" name="contact" id="contact" required placeholder="Contact: +63 -" class="box" maxlength="50" value="<?= $row['contact']; ?>" />
          <input type="password" name="pass" required placeholder="Enter your password" class="box" maxlength="50" value="<?= $row['pass']; ?>" />
          <input type="submit" value="edit profile" class="btn" name="edit-profile" />
        </form>
    <?php
      };
    };
    ?>
  </section>

  <?php include "../components/footer.php"; ?>

  <!-- custom js file link  -->
  <script src="../assets/js/script.js"></script>
  <script>
    let subMenu = document.getElementById("subMenu");

    function toggleMenu() {
      subMenu.classList.toggle("open-menu");
    }
  </script>
</body>

</html>