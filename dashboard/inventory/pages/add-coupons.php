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
    <title>Add-Coupons</title>
    <link rel="stylesheet" href="../../assets/css/dash.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/js/chartJS.js">
    <link rel="stylesheet" href="../css/coupons.css">
    <link rel="stylesheet" href="../css/header.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" /> -->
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
        <section>
            <form action="../function/coupons-function.php" method="post" class="add-product" enctype="multipart/form-data">
                <h3>add a new coupon</h3>
                <input type="text" name="coupCode" placeholder="Enter the coupon code" class="box" required>
                <input type="number" name="coupPercent" placeholder="Enter the discount percentage" class="box" required>
                <input type="number" name="coupOrigQuantity" placeholder="Enter the number of pieces" class="box" required>
                <input type="date" name="coupStartingDate" placeholder="Enter the starting date" class="box" required>
                <input type="date" name="coupExpirationDate" placeholder="Enter the expiration date" class="box" required>
                <input type="submit" value="add the coupon" name="add-product" class="add-btn" required>
            </form>
        </section>

        <section class="display-products" id="display">
            <table>
                <thead>
                    <th>coupon code</th>
                    <th>coupon percentage</th>
                    <th>quantity</th>
                    <th>starting date</th>
                    <th>expiration date</th>
                    <th>status</th>
                    <th>action</th>
                </thead>

                <tbody>
                    <?php
                    $query = "SELECT * FROM coupons";
                    $edit_query = mysqli_query($conn, $query);
                    if (mysqli_num_rows($edit_query) > 0) {
                        while ($row = mysqli_fetch_assoc($edit_query)) {
                    ?>

                            <tr>
                                <td hidden><?= $row['coupID']; ?></td>
                                <td><?= $row['coupCode']; ?></td>
                                <td><?= $row['coupPercent']; ?>%</td>
                                <td><?= $row['coupOrigQuantity']; ?></td>
                                <td><?= $row['coupStartingDate']; ?></td>
                                <td><?= $row['coupExpirationDate']; ?></td>
                                <?php
                                $expiration_date = $row['coupExpirationDate'];
                                $expiration_time = strtotime($expiration_date);
                                $current_timestamp = time();
                                $quantity = $row['coupOrigQuantity'];
                                $zero = 0;
                                if ($current_timestamp > $expiration_time) {
                                    $row['status'] = "Expired";
                                    $coupID = $row['coupID'];
                                    echo "<td style='background-color: red; color:white;' width='80'>" . $row['status'] . "</td>";
                                    $query = "UPDATE coupons SET status = 'Expired' WHERE coupID = '$coupID'";
                                    $result = mysqli_query($conn, $query);
                                } else if ($quantity <= 0) {
                                    $row['status'] = "Out of Stock";
                                    $coupID = $row['coupID'];
                                    echo "<td style='background-color: blue; color:white;' width='80'>" . $row['status'] . "</td>";
                                    $query = "UPDATE coupons SET status = 'Out of Stock' WHERE coupID = '$coupID'";
                                    $result = mysqli_query($conn, $query);
                                } else if ($current_timestamp < $expiration_time) {
                                    $row['status'] = "Available";
                                    $coupID = $row['coupID'];
                                    echo  "<td>" . $row['status'] . "</td>";
                                    $query = "UPDATE coupons SET status = 'Available' WHERE coupID = '$coupID'";
                                    $result = mysqli_query($conn, $query);
                                }
                                ?>
                                <td>
                                    <a href="update-coupons.php?edit-btn=<?= $row['coupID']; ?>" class="edit-btn">update</a>
                                    <form action="../function/coupons-function.php" method="post">
                                        <button type="submit" name="delete-btn" class="delete-btn" value="<?= $row['coupID']; ?>" onclick="return confirm('are you sure you want to delete this?');">Delete</button>
                                    </form>
                                </td>

                            </tr>
                    <?php
                        };
                    } else {
                        echo "<div class='empty'><span>no coupon added</span></div>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script> -->
    <script src="js/chartJS.js"></script>
    <script src="js/gitnajavas.js"></script>
    <script src="js/script.js"></script>

</body>

</html>