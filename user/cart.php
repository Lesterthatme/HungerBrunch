<?php

include '../components/dbcon.php';

session_start();

if (isset($_SESSION['user_ID'])) {
   $user_ID = $_SESSION['user_ID'];
} else {
   $user_ID = '';
   header('location:user_page.php');
};

if (isset($_GET['remove'])) {
   $cart_id = $_GET['remove'];

   $select_item = "SELECT * FROM cart WHERE product_ID = '$cart_id'";
   $selected = mysqli_query($conn, $select_item);

   $row = mysqli_fetch_assoc($selected);
   $productName = $row['name'];

   $delete_to_orders = "DELETE FROM summaryoforders WHERE productName = '$productName'";
   $deleted = mysqli_query($conn, $delete_to_orders);

   $delete_cart_item = "DELETE FROM cart WHERE product_ID = '$cart_id'";
   $result_delete = mysqli_query($conn, $delete_cart_item);


   if ($result_delete) {
      header("location:cart.php");
      exit(0);
   }
}

if (isset($_GET['delete-all'])) {
   $delete_all = "DELETE FROM cart WHERE user_ID = '$user_ID'";
   $result_delete = mysqli_query($conn, $delete_all);

   if ($result_delete) {
      header("location:cart.php");
      exit(0);
   }
}

if (isset($_POST['update-btn'])) {
   $cart = $_POST['update_quantity_id'];
   $qty = $_POST['update_qty'];

   $update_quantity_result = "UPDATE cart SET quantity='$qty' WHERE product_ID='$cart'";
   $update_result = mysqli_query($conn, $update_quantity_result);

   $update_quantity_result = "UPDATE summaryoforders SET quantityProduct='$qty' WHERE productName='$cart'";
   $update_result = mysqli_query($conn, $update_quantity_result);

   if ($update_result) {
      header("location:cart.php");
      exit(0);
   }
}

if (isset($_POST['add-btn'])) {
   $name = $_POST['name'];
   $cart = $_POST['update_quantity_id'];
   $qty = $_POST['update_qty'];

   $new_quantity = $qty + 1;
   $update_quantity_result = "UPDATE cart SET quantity='$new_quantity' WHERE product_ID='$cart'";
   $update_result = mysqli_query($conn, $update_quantity_result);

   //dagdag ni lester
   $newquery = "SELECT * FROM cart WHERE product_ID='$cart'";
   $newresult = mysqli_query($conn, $newquery);
   $newtemp = mysqli_fetch_assoc($newresult);
   $newSum = $newtemp['price'] * $newtemp['quantity'];

   $update_quantity_result1 = "UPDATE cart SET sum=$newSum WHERE product_ID='$cart'";
   $update_result1 = mysqli_query($conn, $update_quantity_result1);

   // $update_quantity = "UPDATE summaryoforders SET quantityProduct='$new_quantity' WHERE productName='$name'"; ala nato
   // $result = mysqli_query($conn, $update_quantity);


   if ($update_result) {
      header("location:cart.php");
      exit(0);
   }
}

if (isset($_POST['less-btn'])) {
   $name = $_POST['name'];
   $cart = $_POST['update_quantity_id'];
   $qty = $_POST['update_qty'];

   $new_quantity = $qty - 1;
   if ($new_quantity <= 0) {
      header("location:cart.php");
      exit(0);
   } else {
      $update_quantity_result = "UPDATE cart SET quantity='$new_quantity' WHERE product_ID='$cart'";
      $update_result = mysqli_query($conn, $update_quantity_result);

      //dagdag ni lester
      $newquery = "SELECT * FROM cart WHERE product_ID='$cart'";
      $newresult = mysqli_query($conn, $newquery);
      $newtemp = mysqli_fetch_assoc($newresult);
      $newSum = $newtemp['price'] * $newtemp['quantity'];

      $update_quantity_result1 = "UPDATE cart SET sum=$newSum WHERE product_ID='$cart'";
      $update_result1 = mysqli_query($conn, $update_quantity_result1);

      // $update_quantity = "UPDATE summaryoforders SET quantityProduct='$new_quantity' WHERE productName='$name'";
      // $result = mysqli_query($conn, $update_quantity);

      if ($update_result) {
         header("location:cart.php");
         exit(0);
      }
   }
}


$grand_total = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>shopping cart</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../assets/css/style.css">
   <link rel="stylesheet" href="../assets/css/cart.css">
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

   </header>
   <!-- header section ends -->

   <form action="search.php" method="post" id="search-form">
      <input type="search" placeholder="search here" name="search-box" id="search-box" />
      <label for="search-box" class="fas fa-search"></label>
      <i class="fas fa-times" id="close"></i>
   </form>

   <div class="container" style="background-color: #fff;">
      <section class="shopping-cart" style="background-color: #fff;">
         <h1 class="heading"> shopping cart</h1>

         <table>

            <?php
            $grand_total = 0;
            $select_cart = "SELECT * FROM cart WHERE user_ID = '$user_ID'"; // tama lang para sa distinct na user lang ma f- fetch
            $select_result = mysqli_query($conn, $select_cart);

            if (mysqli_num_rows($select_result) > 0) {
               while ($fetch_cart = mysqli_fetch_assoc($select_result)) {
            ?>
                  <form action="" method="post">
                     <tr>
                        <input type="hidden" name="cart_id" value="<?= $fetch_cart['product_ID']; ?>">

                        <td><img src="../dashboard/inventory/uploaded_img/<?= $fetch_cart['image']; ?>" height="80" alt=""></td>

                        <td><?= $fetch_cart['name']; ?></td>

                        <td>₱<?= number_format($fetch_cart['price']); ?></td>

                        <td>
                           <form action="" method="post">
                              <input type="hidden" name="name" value="<?= $fetch_cart['name']; ?>">

                              <input type="hidden" name="update_quantity_id" min="1" value="<?= $fetch_cart['product_ID']; ?>">
                              
                              <button type="submit" class="less-btn" name="less-btn">-</button>

                              <input type="number" name="update_qty" readonly class="qty" min="1" max="99" value="<?= $fetch_cart['quantity']; ?>" maxlength="2">

                              <button type="submit" class="add-btn" name="add-btn">+</button>
                              </a>
                           </form>
                        </td>
                        <td>₱<?= $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?></td>
                        
                        <td><a href="cart.php?remove=<?= $fetch_cart['product_ID']; ?>" onclick="return confirm ('remove item from cart?')" class="delete-btn"><i class="fas fa-trash"></i>remove</a></td>
                     </tr>
                  </form>
            <?php
                  $grand_total += $sub_total;
               }
            } else {
               echo '<p style="text-align:center; font-size: 20px; margin-bottom:1rem;" class="empty"> your cart is empty!</p>';
            }
            ?>
            <tr class="table-bottom">
               <td colspan="4">grand total</td>
               <td>₱<?= $grand_total; ?></td>
               <td><a href="cart.php?delete-all" onclick="return confirm ('are you sure you want to delete all?');" class="delete-btn" name="delete-all"><i class="fas fa-trash"></i>delete all</a></td>
            </tr>

         </table>
         <div class="checkout-btn">
            <a href="checkout.php" class="btn<?= ($grand_total > 1) ? '' : 'disabled'; ?>">proceed to checkout</a>
         </div>
      </section>
   </div>

   <!-- shopping cart section ends -->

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