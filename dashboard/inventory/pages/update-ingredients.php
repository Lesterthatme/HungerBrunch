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
    <title>Update Ingreidents</title>
    <link rel="stylesheet" href="../../css/dash.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../js/chartJS.js">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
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
        <section class="edit-form">
            <?php
            if (isset($_GET['edit-btn'])) {
                $ingredient_ID = mysqli_real_escape_string($conn, $_GET['edit-btn']);
                $query = "SELECT * FROM ingredients WHERE ingredient_ID='$ingredient_ID'";
                $run_query = mysqli_query($conn, $query);


                if (mysqli_num_rows($run_query) > 0) {
                    $row = mysqli_fetch_array($run_query);

            ?>
                    <form action="../function/ingredients-function.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" id="ingredient_ID" name="ingredient_ID" value="<?= $row['ingredient_ID']; ?> ">
                        <img src="../uploaded_img/<?= $row['image']; ?>" height="200">
                        <input type="file" name="image" accept="image/png, image/jpg, image/jpeg" class="box">
                        <input type="text" name="name" placeholder="Enter the ingredient" value="<?= $row['name'] ?>" class="box">
                        <select name="category" id="category" class="box" value="<?= $row['category'] ?>">
                            <option value="" disabled selected>Select Category</option>
                            <option value="dry">Dry</option>
                            <option value="liquid">Liquid</option>
                            <option value="frozen">Frozen</option>
                        </select>
                        <input type="number" name="quantity" placeholder="Enter the number of pieces" class="box" value="<?= $row['quantity'] ?>">
                        <input type="number" name="price" placeholder="Enter the price" class="box" value="<?= $row['price'] ?>">
                        <input type="date" name="expirationDate" placeholder="Enter the expiration date" class="box" value="<?= $row['expirationDate'] ?>">
                        <button type="submit" value="<?= $row['ingredient_ID']; ?>" name="update-btn" id="update-edit" class="option-btn">update the product</button>
                        <button type="submit" value="<?= $row['ingredient_ID']; ?>" name="cancel-edit" id="close-edit" class="delete-btn">cancel</button>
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