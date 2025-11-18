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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Update-Products</title>
    <link rel="stylesheet" href="../../css/dash.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../js/chartJS.js">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../css/add-products.css">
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
        <section class="edit-form">
            <?php
            if (isset($_GET['edit-btn'])) {
                $product_ID = mysqli_real_escape_string($conn, $_GET['edit-btn']);
                $query = "SELECT * FROM products WHERE product_ID='$product_ID'";
                $run_query = mysqli_query($conn, $query);


                if (mysqli_num_rows($run_query) > 0) {
                    $row = mysqli_fetch_array($run_query);

            ?>
                    <form action="../function/function.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" id="product_ID" name="product_ID" value="<?= $row['product_ID']; ?> ">
                        <img src="../uploaded_img/<?= $row['image']; ?>" height="200">
                        <input type="text" class="box" required name="name" value="<?= $row['name']; ?>">
                        <select name="category" id="category" class="box" value="<?= $row['category'] ?>">
                            <option value="" disabled selected>Select Category</option>
                            <option value="Pizza">Pizza</option>
                            <option value="Other Dished">Other Dishes</option>
                            <option value="Drinks">Drinks</option>
                            <option value="Add-Ons">Add-Ons</option>
                        </select>
                        <input type="number" class="box" required name="price" value="<?= $row['price']; ?>">
                        <input type="text" class="box" required name="description" value="<?= $row['description']; ?>">
                        <input type="file" class="box" name="image" accept="image/png, image/jpg, image/jpeg, image/avif">
                        <button type="submit" value="<?= $row['product_ID']; ?>" name="update-btn" id="update-edit" class="btn">update the product</button>
                        <button type="submit" value="<?= $row['product_ID'] ?>" name="cancel-edit" id="close-edit" class="option-btn">cancel</button>
                    </form>
            <?php
                };
            };
            ?>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script src="js/chartJS.js"></script>
    <script src="js/gitnajavas.js"></script>
    <!-- <script src="js/script.js"></script> -->
</body>

</html>