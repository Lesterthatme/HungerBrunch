<?php

require "../../../components/dbcon.php";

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
    <title>Add-Products</title>
    <link rel="stylesheet" href="../../assets/css/dash.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../js/chartJS.js">
    <!-- <link rel="stylesheet" href="css/header.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" /> -->


</head>

<body>

    <div class="sidebar">
        <?php
        $query = "SELECT name FROM admins WHERE admin_ID='$admin_ID'";
        $result = mysqli_query($conn, $query);

        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        ?>
        <header><span><img src="../../assets/images/log.png" alt="" height="150px" style="margin-top: 10px;"></span></header>
        <!-- <header><span class="material-symbols-outlined" alt="" style="font-size: 150px; position: relative; top: 20px; color: white;">account_circle</header></span> -->
        <header style="position: relative; bottom: 15px; color: white; font-weight:600;"><?= $name; ?></header>

        <ul class="main" style="margin-top: 0;">
            <li class="active">
                <a href="../../other pages/dashboard.php">
                    <i class="fas fa-desktop"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="../../ordering system/pages/Createorder-Ordering-page.php">
                    <i class="fas fa-cart-arrow-down"></i>
                    <span>Start an Order</span>
                </a>
            </li>
            <li>
                <a href="../../other pages/placed_orders.php">
                    <i class="fas fa-book"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="../main-inventory.php">
                    <i class="fas fa-book"></i>
                    <span>Inventory</span>
                </a>
            </li>
            <li>
                <a href="../../other pages/messages.php">
                    <i class="fas fa-clock"></i>
                    <span>Messages</span>
                </a>
            </li>
            <li>
                <a href="../../summary/sos.php">
                    <i class="fas fa-edit"></i>
                    <span>Summary of sales</span>
                </a>
            </li>
            <li>
                <a href="../../other pages/admin_accounts.php">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                </a>
            </li>
            <li>
                <a href="../../other pages/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script src="js/chartJS.js"></script>
    <script src="js/gitnajavas.js"></script>
    <script src="js/script.js"></script>
</body>

</html>