<?php

include '../../components/dbcon.php';

session_start();

if (isset($_SESSION['admin_ID'])) {
    $admin_ID = $_SESSION['admin_ID'];
} else {
    $admin_ID = '';
    header('location:../admin_login.php');
};

if (isset($_GET['btn'])) {
    $receipt = $_GET['btn'];

    $update_order = "UPDATE summaryofsalesfullinfo SET sTatus = 'Completed' WHERE receiptNumber = '$receipt'";
    $edit_order = mysqli_query($conn, $update_order);
    header('location:placed_orders.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>placed orders</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjsales.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="../assets/css/orders.css">
    <link rel="stylesheet" href="../assets/css/admin.css">


</head>

<body>


    <?php include "sidebar.php"; ?>

    <div class="container">
        <section class="placed-orders">

            <?php
            $sTatus = $_GET['sTatus'];
            if ($sTatus === "Pending") {
                $sTatus = "Pending";
            } else if ($sTatus === "Completed") {
                $sTatus = "Completed";
            }
            ?>

            <h1 class="heading">Placed Orders</h1>

            <div class="cat-selector">
                <a href="placed_orders.php" class="cat">All</a>
                <a href="orders-category.php?sTatus=Pending" class="cat">Pending Orders</a>
                <a href="orders-category.php?sTatus=Completed" class="cat">Completed</a>
            </div>

            <div class="box-container">
                <?php
                $sTatus = $_GET['sTatus'];
                $query = "SELECT * FROM summaryofsalesfullinfo WHERE sTatus = '$sTatus' ORDER BY fulldate ASC";
                $select_products = mysqli_query($conn, $query);

                if (mysqli_num_rows($select_products) > 0) {
                    while ($fetch_product = mysqli_fetch_assoc($select_products)) {
                ?>
                        <?php
                        $select_query = "SELECT * FROM summaryofsalesfullinfo";
                        $select_orders = mysqli_query($conn, $select_query);

                        if (mysqli_num_rows($select_orders) > 0) {
                            while ($fetch_orders = mysqli_fetch_assoc($select_orders)) {
                        ?>
                                <div class="box">
                                    <p> receipt number : <span><?= $fetch_orders['receiptNumber']; ?></span> </p>
                                    <p hidden><?= $fetch_orders['groupID']; ?></p>
                                    <p> date : <span><?= $fetch_orders['fulldate']; ?></span> </p>
                                    <p> name : <span><?= $fetch_orders['cusName']; ?></span> </p>
                                    <p> order option : <span><?= $fetch_orders['cusOption']; ?></span> </p>

                                    <p>Products: </p>

                                    <?php
                                    $groupID = $fetch_orders['groupID'];
                                    $grand_total = 0;
                                    $cart_items[] = '';

                                    $select_cart = "SELECT * FROM summaryofsales WHERE groupID = '$groupID'";
                                    $result = mysqli_query($conn, $select_cart);
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($fetch_cart = mysqli_fetch_assoc($result)) {

                                            $cart_items[] = $fetch_cart['productName'] . ' (' . $fetch_cart['pRice'] . ' x ' . $fetch_cart['quantityProduct'] . ') - ';
                                            $total_products = implode($cart_items);
                                            // $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
                                    ?>

                                            <p><span class="name"><?= $fetch_cart['productName'] . " ("; ?></span><span class="price">$<?= $fetch_cart['pRice']; ?> x <?= $fetch_cart['quantityProduct'] . ")"; ?></span></p>

                                    <?php
                                        }
                                    } else {
                                        echo '<p class="empty">your cart is empty!</p>';
                                    }
                                    ?>
                                    <p> Original Price : <span>$<?= $fetch_orders['cusOrigPrice']; ?></span> </p>
                                    <p> Discounted Price : <span>$<?= $fetch_orders['cusDiscounted']; ?></span> </p>
                                    <p> Delivery Fee : <span>$<?= $fetch_orders['deliveryFee']; ?></span></p>
                                    <br>
                                    <p> Mode of Payment : <span><?= $fetch_orders['cusModePayment']; ?></span> </p>
                                    <p> Address : <span><?= $fetch_orders['cusAddress']; ?></span> </p>
                                    <p> Landmark : <span><?= $fetch_orders['cusLandmark']; ?></span></p>
                                    <p> Contact No. : <span>+63<?= $fetch_orders['cusNumber']; ?></span> </p>
                                    <p> Discount Code : <span><?= $fetch_orders['discountCode']; ?></span> </p>
                                    <p> Discount Percent : <span><?= $fetch_orders['discountPercent']; ?>%</span> </p>


                                    <div class="flex-btn">
                                        <a href="placed_orders.php?btn=<?= $fetch_orders['receiptNumber']; ?>" name="completed" class="delete-btn<?= ($fetch_orders['sTatus'] == "Pending") ? '' : 'disabled'; ?>">order completed</a>
                                    </div>

                                </div>
                        <?php
                            }
                        } ?>
                <?php
                    }
                } ?>

            </div>
        </section>
    </div>


    <!-- JavaScript files if needed -->

</body>

</html>