<?php

require "../../../components/dbcon.php";

session_start();

if (isset($_SESSION['admin_ID'])) {
    $admin_ID = $_SESSION['admin_ID'];
} else {
    $admin_ID = '';
    header('location:../../admin_login.php');
};

if (isset($_GET['delete-btn'])) {
    $coupID = $_GET['delete-btn'];
    $query = "DELETE FROM coupons WHERE coupID='$coupID'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        header("Location: coupons.php");
        exit(0);
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coupons</title>

    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="../css/products.css">
    <link rel="stylesheet" href="../css/coupons.css">

</head>

<body>

    <?php include "sidebar.php"; ?>


    <header class="p-header">
        <nav class="navbar">
            <a href="add-coupons.php">add coupons</a>
            <a href="coupons.php">view coupons</a>
        </nav>

        <a href="../main-inventory.php" class="go-back"><b>Go to Main Inventory</b></a>
    </header>

    <div class="container">
        <section class="products">

            <?php
            $status = $_GET['status'];
            if ($status === "Available") {
                $status = "Available";
            } else if ($status === "Expired") {
                $status = "Expired";
            } else if ($status === "Out of Stock") {
                $status = "Out of Stock";
            }

            ?>

            <h1 class="heading">coupons</h1>

            <div class="cat-selector">
                <a href="coupons.php" class="cat">All coupons</a>
                <a href="category-coupons.php?status=Available" class="cat">available</a>
                <a href="category-coupons.php?status=Expired" class="cat">expired</a>
                <a href="category-coupons.php?status=Out of Stock" class="cat">Out of Stock</a>
            </div>

            <div class="box-container">
                <?php
                $status = $_GET['status'];
                $query = "SELECT * FROM coupons WHERE status = '$status' ORDER BY coupExpirationDate DESC";
                $select_products = mysqli_query($conn, $query);

                if (mysqli_num_rows($select_products) > 0) {
                    while ($fetch_product = mysqli_fetch_assoc($select_products)) {
                ?>

                        <form action="" method="post">
                            <div class="box">
                                <input type="hidden" value="<?= $fetch_product['coupID'] ?>">
                                <?php
                                if ($fetch_product['status'] === "Out of Stock" || $fetch_product['status'] === "Expired") {
                                    echo "<h2 style='color: red; margin-top:10px; font-size:30px;'>" . $fetch_product['status'] . "</h2>";
                                }
                                ?>

                                <h3><?= $fetch_product['coupCode']; ?></h3>
                                <h2><?= $fetch_product['coupOrigQuantity']; ?> pcs</h2>
                                <div>Starting Date: <?= $fetch_product['coupStartingDate'] ?></div>
                                <div>Expiration Date: <?= $fetch_product['coupExpirationDate'] ?></div>


                                <h2 class="price"><?= $fetch_product['coupPercent']; ?>% Discount</h2>
                                <input type="hidden" name="name" value="<?= $fetch_product['coupCode']; ?>">
                                <input type="hidden" name="price" value="<?= $fetch_product['coupPercent']; ?>">

                                <a href="update-coupons.php?edit-btn=<?= $fetch_product['coupID']; ?>" class="edit-btn">update</a>

                                <a href="coupons.php?delete-btn=<?= $fetch_product['coupID']; ?>" class="delete-btn" onclick="return confirm('are you sure you want to delete this?');">delete</a>

                            </div>

                        </form>
                <?php
                    };
                } else {
                    echo "<div class='empty'><span>no coupon added</span></div>";
                }
                ?>
            </div>
        </section>
    </div>
</body>

</html>