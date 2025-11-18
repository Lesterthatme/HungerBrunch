<?php

require "../../../components/dbcon.php";

session_start();

if (isset($_SESSION['admin_ID'])) {
    $admin_ID = $_SESSION['admin_ID'];
} else {
    $admin_ID = '';
    header('location:../../admin_login.php');
};

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="../css/add-products.css">
    <link rel="stylesheet" href="../css/products.css">

</head>

<body>

    <?php include "sidebar.php"; ?>


    <header class="p-header">

        <nav class="navbar">
            <a href="add-products.php">add products</a>
            <a href="products.php">view products</a>
        </nav>
        <a href="../main-inventory.php" class="go-back"><b>Go to Main Inventory</b></a>

    </header>

    <div class="container">
        <section class="products">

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
            <h1 class="heading">Latest Products</h1>

            <div class="cat-selector">
                <a href="products.php" class="cat">All Products</a>
                <a href="category-products.php?category=Pizza" class="cat">Pizza</a>
                <a href="category-products.php?category=Other Dishes" class="cat">Other Dishes</a>
                <a href="category-products.php?category=Add-Ons" class="cat">Add-Ons</a>
                <a href="category-products.php?category=Drinks" class="cat">Drinks</a>
            </div>

            <div class="box-container">
                <?php
                $query = "SELECT * FROM products WHERE category = '$category'";
                $select_products = mysqli_query($conn, $query);

                if (mysqli_num_rows($select_products) > 0) {
                    while ($fetch_product = mysqli_fetch_assoc($select_products)) {
                ?>

                        <form action="" method="post">
                            <div class="box">
                                <input type="hidden" value="<?= $fetch_product['product_ID'] ?>">
                                <img src="../uploaded_img/<?= $fetch_product['image']; ?>" alt="">
                                <h3><?= $fetch_product['name']; ?></h3>
                                <div><?= $fetch_product['category']; ?></div>

                                <div class="price">₱<?= $fetch_product['price']; ?></div>
                                <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                                <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                                <input type="hidden" name="image" value="<?= $fetch_product['image']; ?>">

                                <a href="update-products.php?edit-btn=<?= $fetch_product['product_ID']; ?>" class="edit-btn">update</a>
                                <a href="products.php?delete-btn=<?= $fetch_product['product_ID']; ?>" class="delete-btn" onclick="return confirm('are you sure you want to delete this?');">delete</a>

                            </div>

                        </form>
                <?php

                    }
                } else {
                    echo "<div class='empty'><span>no product added</span></div>";
                }

                ?>
            </div>
        </section>
    </div>
</body>

</html>