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
    <title>Update-Coupons</title>
    <link rel="stylesheet" href="../../assets/css/dash.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../js/chartJS.js">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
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
        <section class="edit-form">
            <?php
            if (isset($_GET['edit-btn'])) {
                $coupID = mysqli_real_escape_string($conn, $_GET['edit-btn']);
                $query = "SELECT * FROM coupons WHERE coupID='$coupID'";
                $run_query = mysqli_query($conn, $query);


                if (mysqli_num_rows($run_query) > 0) {
                    $row = mysqli_fetch_array($run_query);

            ?>
                    <form action="../function/coupons-function.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" id="coupID" name="coupID" value="<?= $row['coupID']; ?> ">
                        <input type="text" class="box" required name="coupCode" value="<?= $row['coupCode']; ?>">
                        <input type="number" class="box" required name="coupPercent" value="<?= $row['coupPercent']; ?>">
                        <input type="number" class="box" required name="coupOrigQuantity" value="<?= $row['coupOrigQuantity']; ?>">
                        <input type="date" class="box" required name="coupStartingDate" value="<?= $row['coupStartingDate']; ?>">
                        <input type="date" class="box" required name="coupExpirationDate" value="<?= $row['coupExpirationDate']; ?>">
                        <button type="submit" value="<?= $row['coupID']; ?>" name="update-btn" id="update-edit" class="btn">update the product</button>
                        <button type="submit" value="<?= $row['coupID']; ?>" name="cancel-edit" id="close-edit" class="option-btn">cancel</button>
                    </form>
            <?php
                }
            }
            ?>
        </section>

    </div>

    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script> -->
    <script src="js/chartJS.js"></script>
    <script src="js/gitnajavas.js"></script>
    <!-- <script src="js/script.js"></script> -->
</body>

</html>