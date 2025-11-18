<?php

include '../components/dbcon.php';

if (isset($_POST['add-to-cart'])) {
   if (isset($_SESSION['user_id'])) {
      $user_id = $_SESSION['user_id'];
   } else {
      $user_id = '';
      header("location:login.php");
      exit(0);
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>category</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

   <header>
      <a href="../landing-page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
         <b>Hunger's Brunch</b></a>
      <nav class="navbar">
         <a href="../landing-page.php">home</a>
         <a class="active" href="../pages/menu.php">menu</a>
         <a href="../pages/about.php">about us</a>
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

   <section class="products" style="background-color: #fff;">

      <?php
      $category = $_GET['category'];
      if ($category === "Pizza") {
         $category = "Pizza";
      } else if ($category === "Other Dishes") {
         $category = "Other Dishes";
      } else if ($category === "Add-Ons") {
         $category = "Add-Ons";
      } else if ($category === "Drinks") {
         $category = "Drinks";
      }

      ?>

      <h1 class="title" style="padding-top: 7rem;"><?= $category ?></h1>

      <div class="cat-selector">
         <a href="menu.php" class="cat">All Products</a>
         <a href="category.php?category=Pizza" class="cat">Pizza</a>
         <a href="category.php?category=Other Dishes" class="cat">Other Dishes</a>
         <a href="category.php?category=Add-Ons" class="cat">Add-Ons</a>
         <a href="category.php?category=Drinks" class="cat">Drinks</a>
      </div>

      <div class=" box-container">

         <?php
         $category = $_GET['category'];
         $query = "SELECT * FROM products WHERE category = '$category'";
         $select_products = mysqli_query($conn, $query);

         if (mysqli_num_rows($select_products) > 0) {
            while ($fetch_product = mysqli_fetch_assoc($select_products)) {
         ?>
               <form action="" method="post">
                  <div class="box">

                     <img src="../dashboard/inventory/uploaded_img/<?= $fetch_product['image']; ?>" alt="">
                     <a href="category.php?category=<?= $fetch_product['category']; ?>" class="cat"><?= $fetch_product['category']; ?></a>

                     <h3 class="name"><?= $fetch_product['name']; ?></h3>
                     <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                     <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                     <input type="hidden" name="image" value="<?= $fetch_product['image']; ?>">
                     <h2 class="desc" style="text-transform: none; font-size: 2rem; margin-bottom:5px;"><?= $fetch_product['description']; ?></h2>


                     <div class="flex">
                        <div class="price">₱ <?= $fetch_product['price']; ?></div>
                        <input type="number" name="qty" class="qty" min="1" max="99" value="1" onkeypress="if(this.value.length == 0) return false;" />
                     </div>

                     <input type="submit" class="add-to-cart" name="add-to-cart" value="add to cart">

                  </div>

               </form>
         <?php
            }
         } else {
            echo '<p class="empty">no products added yet!</p>';
         }
         ?>

      </div>

   </section>

   <!-- footer section starts  -->
   <?php include '../components/footer.php'; ?>
   <!-- footer section ends -->


   <!-- custom js file link  -->
   <script src="../assets/js/script.js"></script>


</body>

</html>