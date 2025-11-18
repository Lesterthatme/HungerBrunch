<?php

include '../components/dbcon.php';

session_start();

if (isset($_SESSION['user_ID'])) {
   $user_ID = $_SESSION['user_ID'];
} else {
   $user_ID = '';
};

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>search page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../assets/css/user_style.css">

</head>

<body>

   <!-- header section starts  -->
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

   </header> <!-- header section ends -->

   <form action="search.php" method="post" id="search-form">
      <input type="search" placeholder="search here" name="search-box" id="search-box" />
      <label for="search-box" class="fas fa-search"></label>
      <i class="fas fa-times" id="close"></i>
   </form>

   <section class="products" style="background-color: #fff;">

      <h1 class="title" style="padding-top: 7rem;"><?= $_POST['search-box'] ?></h1>
      <div class="box-container">

         <?php
         if (isset($_POST['search-box']) or isset($_POST['search_btn'])) {
            $search_box = $_POST['search-box'];
            $select_products = "SELECT * FROM products WHERE name LIKE '%{$search_box}%' OR category LIKE '%{$search_box}%'";
            $products = mysqli_query($conn, $select_products);

            if (mysqli_num_rows($products) > 0) {
               while ($fetch_product = mysqli_fetch_assoc($products)) {
         ?>
                  <form action="../components/add-to-cart.php" method="post">
                     <div class="box">

                        <img src="../dashboard/inventory/uploaded_img/<?= $fetch_product['image']; ?>" alt="">
                        <a href="category.php?category=<?= $fetch_product['category']; ?>" class="cat"><?= $fetch_product['category']; ?></a>

                        <h3 class="name" style="margin-bottom: 2px;"><?= $fetch_product['name']; ?></h3>
                        <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                        <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                        <input type="hidden" name="image" value="<?= $fetch_product['image']; ?>">
                        <h5 class="desc" style="text-transform: none; font-size: 1rem; margin-bottom:5px;"><?= $fetch_product['description']; ?></h5>


                        <div class="flex">
                           <div class="price">$<?= $fetch_product['price']; ?></div>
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
         }
         ?>

      </div>

   </section>

   <!-- footer section starts  -->
   <?php include '../components/footer.php'; ?>
   <!-- footer section ends -->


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