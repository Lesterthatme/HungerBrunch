<?php

include '../components/dbcon.php';

session_start();

if (isset($_SESSION['user_ID'])) {
    $user_ID = $_SESSION['user_ID']; 
} else {
    $user_ID = '';
    header('location:user_page.php');
};

if (isset($_POST['submit'])) {
    
    $placed_on = date('Y/m/d H:i:s'); 
    $name = mysqli_real_escape_string($conn, $_POST['name']); 
    $method = mysqli_real_escape_string($conn, $_POST['method']); 
    $cusOption = "Online"; 
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = $_POST['contact']; 
    $landmark = mysqli_real_escape_string($conn, $_POST['landmark']); 
    $deliveryFee = 70;       

    $query_cart = "SELECT * FROM cart WHERE user_ID = '$user_ID'";
    $check_cart = mysqli_query($conn, $query_cart);

    if (mysqli_num_rows($check_cart) > 0) {

        $queryniLester = "SELECT MAX(groupID) as maxInSales FROM summaryofsales";
        $resultLester = mysqli_query($conn, $queryniLester);
        $maxvaluesaSales = mysqli_fetch_assoc($resultLester);
        $newGroupID =  $maxvaluesaSales['maxInSales'] + 1;

        $queryniLester4 = "SELECT SUM(sum) as sumers FROM cart";
        $resultLester4 = mysqli_query($conn, $queryniLester4);
        $gagamitinsacusdiscountedatorigprice = mysqli_fetch_assoc($resultLester4);
        $temp04 = $gagamitinsacusdiscountedatorigprice['sumers'];

            $queryniLester1 = "UPDATE cart SET groupID = $newGroupID";
            $resultLester1 = mysqli_query($conn, $queryniLester1);

                $queryniLester2 = "INSERT INTO summaryofsales SELECT name, quantity, price, sum, date, groupID FROM cart";
                $resultLester2 = mysqli_query($conn, $queryniLester2);

                    $queryniLester3 = "INSERT INTO summaryofsalesfullinfo(fulldate, cusName, cusDiscounted, cusOrigPrice, user_ID, groupID, cusModePayment, cusOption, cusAddress, cusNumber, cusLandmark, deliveryFee, discountCode, discountPercent, sTatus) 
                        SELECT '$placed_on', '$name', $temp04,  $temp04, $user_ID, $newGroupID, '$method', '$cusOption', '$address', $contact, '$landmark', $deliveryFee, 'none', 0, 'Pending'";
                    $resultLester3 = mysqli_query($conn, $queryniLester3);

        $delete_query = "DELETE FROM `cart` WHERE user_ID = '$user_ID'";
        $delete_cart = mysqli_query($conn, $delete_query);
        $groupID = $fetch_orders['groupID'];

        header("location:../user/order_complete.php");
        exit(0);
        
    }
} else {
    $message[] = 'your cart is empty';
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/checkout.css">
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

    <section class="checkout" style="background-color: #fff;">
        <form action="" method="post">
            <h3 class="title">order summary</h3>
            <div class="cart-items">
                <?php
                $grand_total = 0;
                $cart_items[] = '';
                $select_cart = "SELECT * FROM cart WHERE user_ID = '$user_ID'";
                $select_result = mysqli_query($conn, $select_cart);

                if (mysqli_num_rows($select_result) > 0) {
                    while ($fetch_cart = mysqli_fetch_assoc($select_result)) {

                        $cart_items[] = $fetch_cart['name'] . '(' . $fetch_cart['price'] . ' x' . $fetch_cart['quantity'] . ') <br>'; // no need

                        $total_products = implode($cart_items);//no need

                        $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);

                        $total = ($fetch_cart['price'] * $fetch_cart['quantity']);


                        // mga data ng orders di lang nakalabas
                        $user_ID = $fetch_cart['user_ID'];
                        $date = date('Y/m/d H:i:s'); //now()
                        $productName = $fetch_cart['name'];
                        $quantityProduct = $fetch_cart['quantity'];
                        $pRice = $fetch_cart['price'];
                        $sum = $total;

                ?>
                        <p><span class="name"><?= $fetch_cart['name']; ?></span><span class="price">$<?= $fetch_cart['price']; ?> x <?= $fetch_cart['quantity']; ?></span></p>
                <?php
                    }
                } else {
                    echo '<p class="empty">your cart is empty</p>';
                }
                ?>

                <div class="grand-total">
                    <p class="name">grand total :<span class="price">₱<?= $grand_total; ?></span></p>
                </div>
                <a href="cart.php" class="btn">view cart</a>

            </div>

            <div class="user-info">
                <h3>user info</h3>
                <?php
                $query = "SELECT * FROM users WHERE user_ID='$user_ID'";
                $select_profile = mysqli_query($conn, $query);

                if (mysqli_num_rows($select_profile) > 0) {
                    while ($fetch_profile = mysqli_fetch_assoc($select_profile)) {
                ?>
                        <input type="hidden" name="total_products" value="<?= $total_products; ?>">
                        <input type="hidden" name="total_price" value="<?= $grand_total; ?>">
                        <input type="hidden" name="name" value="<?= $fetch_profile['name']; ?>">
                        <input type="hidden" name="email" value="<?= $fetch_profile['email']; ?>">
                        <input type="hidden" name="contact" value="<?= $fetch_profile['contact']; ?>">
                        <input type="hidden" name="address" value="<?= $fetch_profile['address']; ?>">
                        <input type="hidden" name="landmark" value="<?= $fetch_profile['landmark']; ?>">

                        <!-- <input type="hidden" name="placed_on" value="<?= date('Y/m/d H:i:s'); ?>"> -->

                        <p><i class="fas fa-user"></i><span><span><?= $fetch_profile['name']; ?></span></span></p>
                        <p><i class="fas fa-phone"></i><span><?= $fetch_profile['contact']; ?></span></p>
                        <p><i class="fas fa-envelope"></i><span><?= $fetch_profile['email']; ?></span></p>
                        <p><i class="fas fa-map-marker-alt"></i><span><?= $fetch_profile['address']; ?></span></p>
                        <p><i class="fas fa-map-marker-alt"></i><span><?= $fetch_profile['landmark']; ?></span></p>


                <?php
                    }
                }
                ?>

                <select name="method" id="" class="select-box" required>
                    <option value="" disabled selected>please select payment method</option>
                    <option value="Cash">cash</option>
                    <option value="Credit Card">credit card</option>
                    <option value="Debit Card">debit card</option>
                    <option value="GCash">GCash</option>
                </select>

                <input type="submit" value="place order" class="btn" name="submit" style="background-color: red; width:100%; font-size:4rem; padding: 0.5rem;">
            </div>


        </form>
    </section>

    <!-- footer section starts -->
    <?php include "../components/footer.php"; ?>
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