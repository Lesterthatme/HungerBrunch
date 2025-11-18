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
    $ingredient_ID = $_GET['delete-btn'];
    $query = "DELETE FROM ingredients WHERE ingredient_ID='$ingredient_ID'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        header("Location: ingredients.php");
        exit(0);
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingredients</title>

    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="../css/products.css">
    <link rel="stylesheet" href="../css/ingredients.css">

</head>

<body>

    <?php include "sidebar.php"; ?>


    <header class="p-header">
        <nav class="navbar">
            <a href="add-ingredients.php">add ingredients</a>
            <a href="ingredients.php">view ingredients</a>
        </nav>
        <a href="../main-inventory.php" class="go-back"><b>Go to Main Inventory</b></a>
    </header>

    <div class="container">
        <section class="products">

            <h1 class="heading">Ingredients</h1>

            <div class="cat-selector">
                <a href="ingredients.php" class="cat">All Ingredients</a>
                <a href="category-ingredients.php?category=dry" class="cat">Dry</a>
                <a href="category-ingredients.php?category=liquid" class="cat">Liquid</a>
                <a href="category-ingredients.php?category=frozen" class="cat">Frozen</a>
                <a href="expired-ingredients.php?status=expired" class="cat">Expired</a>
            </div>

            <div class="box-container">
                <?php
                $query = "SELECT * FROM ingredients ORDER BY expirationDate DESC";
                $select_products = mysqli_query($conn, $query);

                if (mysqli_num_rows($select_products) > 0) {
                    while ($fetch_product = mysqli_fetch_assoc($select_products)) {
                ?>

                        <form action="" method="post">
                            <div class="box">
                                <input type="hidden" value="<?= $fetch_product['ingredient_ID'] ?>">
                                <img src="../uploaded_img/<?= $fetch_product['image']; ?>" alt="">
                                <?php
                                if ($fetch_product['status'] === "expired") {
                                    echo "<h2 style='color: red; margin-top:10px; font-size:30px;'>" . $fetch_product['status'] . "</h2>";
                                }
                                ?>

                                <h3><?= $fetch_product['name']; ?></h3>
                                <div><?= $fetch_product['category']; ?></div>
                                <div><?= $fetch_product['expirationDate'] ?></div>

                                <div class="price">₱<?= $fetch_product['price']; ?></div>
                                <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                                <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                                <input type="hidden" name="image" value="<?= $fetch_product['image']; ?>">

                                <a href="update-ingredients.php?edit-btn=<?= $fetch_product['ingredient_ID']; ?>" class="edit-btn">update</a>
                                <a href="ingredients.php?delete-btn=<?= $fetch_product['ingredient_ID']; ?>" class="delete-btn" onclick="return confirm('are you sure you want to delete this?');">delete</a>

                            </div>

                        </form>
                <?php
                    };
                } else {
                    echo "<div class='empty'><span>no ingredient added</span></div>";
                }
                ?>
            </div>
        </section>
    </div>
</body>

</html>