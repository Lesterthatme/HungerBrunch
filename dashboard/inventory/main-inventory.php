<?php

require "../../components/dbcon.php";

session_start();

if (isset($_SESSION['admin_ID'])) {
    $admin_ID = $_SESSION['admin_ID'];
} else {
    $admin_ID = '';
    header('location:../admin_login.php');
};
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>inventory</title>
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="../assets/css/dash.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body style="background-color: rgb(162, 226, 162)">

    <?php include "sidebar.php"; ?>

    <!-- Start Invent -->
    <div class="container" method="post">
        <h1 align="middle">Inventory</h1>
        <h2>Select from the choices:</h2>
        <a href="pages/add-ingredients.php"><input type="submit" name="ingredients-btn" value="Ingredients" class="ing"></a>
        <a href="pages/add-products.php"><input type="submit" name="products-btn" value="Products" class="products"></a>
        <a href="pages/add-coupons.php"><input type="submit" name="coupons-btn" value="Coupons" class="coupons"></a>

    </div>

    <!-- Scripts -->
    <!-- ApexCharts -->
    <!-- Custom JS -->
    <script src="js/gitnajavas.js"></script>
</body>

</html>