<?php

require '../../components/dbcon.php';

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="assets/css/sos.css">

    <link rel="stylesheet" href="assets/css/dashboard.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="assets/js/Digis.js">
    <link rel="stylesheet" href="assets/js/chartJS.js">
    

    <style>

    </style>
</head>

<body>

    <!-- Sidebar -->

    <?php include "sidebar.php"; ?>

    <main class="main-container">
        

        <div class="main-cards">
            <div class="card">
                <div class="card-inner">
                    <p class="text-primary">PRODUCTS SOLD</p>
                    <span class="material-symbols-outlined text-blue">inventory_2</span>
                </div>
                <?php
                $query01 = "SELECT SUM(quantityProduct) as totalnabenta FROM summaryofsales";
                $result01 = mysqli_query($conn, $query01);
                $query_result01 = mysqli_fetch_assoc($result01);
                ?>
                <span class="text-primary font-weight-bold"><?= $query_result01['totalnabenta'] ?></span>
            </div>

            <div class="card">
                <div class="card-inner">
                    <p class="text-primary">NUMBER OF ORDERS</p>
                    <span class="material-symbols-outlined text-orange">add_shopping_cart</span>
                </div>
                <?php
                $query02 = "SELECT MAX(receiptNumber) AS topreceipt, SUM(cusOrigprice) as totalkinita FROM summaryofsalesfullinfo";
                $result02 = mysqli_query($conn, $query02);
                $query_result02 = mysqli_fetch_assoc($result02);

                ?>
                <span class="text-primary font-weight-bold"><?= $query_result02['topreceipt'] ?></span>
                <!-- ALA PANG FUNCTION -->
            </div>

            <div class="card">
                <div class="card-inner">
                    <p class="text-primary">TOTAL SALES</p>
                    <span class="material-symbols-outlined text-green">shopping_cart</span>
                </div>
                <span class="text-primary font-weight-bold">Php <?= $query_result02['totalkinita'] ?></span>
                <!-- ALA PANG FUNCTION -->
            </div>

            <div class="card">
                <div class="card-inner">
                    <p class="text-primary">EXPIRED INGREDIENTS</p>
                    <span class="material-symbols-outlined text-red">notification_important</span>
                </div>

                <?php
                $query = "SELECT SUM(quantity) as expired_quantity FROM ingredients WHERE status = 'expired'";
                $result = mysqli_query($conn, $query);

                $row = mysqli_fetch_assoc($result);
                $expired_quantity = $row['expired_quantity'];
                ?>

                <span class="text-primary font-weight-bold"><?= $expired_quantity; ?></span>
                <!-- ALA PANG FUNCTION -->
            </div>
        </div>
    </main>
    <!-- End Sidebar-->

    <div class="bodyofROS">

        <div class="outerdiv">
            <form action="" method="POST">
                <div class="dateprompt">
                    <h1>Request Date</h1>
                    <div class="dates">
                        <div class="date1">
                            <label for="araw1">From Date:</label>
                            <input type="date" name="fromDate" id="araw1">
                        </div>
                        <div class="date2">
                            <label for="araw2">To Date:</label>
                            <input type="date" name="toDate" id="araw2">
                        </div>
                    </div>
                    <div class="btn">
                        <button type="reset"> RESET</button>
                        <button type="submit" name="submit-btn-sos">SUBMIT</button>
                    </div>
                </div>
            </form>

            <div class="boxSos">
                <table style="width: 98%;">
                    <tr>
                        <th style="width: 30%; font-size: 25px; font-weight:900;">DATE</th>
                        <th style="border-left: 2px solid rgb(108, 105, 105); font-size: 25px; font-weight:900;">TOTAL OF ORDERS</th>
                        <th style="width: 30%; border-left: 2px solid rgb(108, 105, 105); font-size: 25px; font-weight:900;">SUM</th>
                    </tr>
                    <?php
                    if (isset($_POST['submit-btn-sos'])) {
                        $fromDate = $_POST['fromDate'];
                        $toDate = $_POST['toDate'];
                        $query = "SELECT dAte,SUM(quantityProduct) AS totalProducts, SUM(sUm) as totalsum FROM summaryofsales WHERE dAte BETWEEN '$fromDate' AND '$toDate' GROUP BY dAte";
                        $result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($result) > 0) {
                            foreach ($result as $temp) {
                    ?>
                                <tr>
                                    <td align="CENTER"><?= $temp['dAte'] ?></td>
                                    <td align="center"><?= $temp['totalProducts'] ?></td>
                                    <td align="center"><?= $temp['totalsum'] ?></td>
                                </tr>
                        <?php
                            }
                        }

                        $query1 = "SELECT SUM(sUm) as totalnakinita FROM summaryofsales WHERE dAte BETWEEN '$fromDate' AND '$toDate'";
                        $result1 = mysqli_query($conn, $query1);
                        $temp = mysqli_fetch_assoc($result1);
                        $totalsummation = $temp['totalnakinita'];
                        ?>
                        <tr>
                            <td colspan="2" align="right" style="padding-right: 15px; border-top: 2px solid black; font-weight:700;">Total:</td>
                            <td align="center" style="padding-right: 15px; border-top: 2px solid black;">Php <?= $totalsummation ?></td>
                        </tr>
                    <?php
                    }
                    ?>

                </table>
            </div>
        </div>
    </div>

    <!-- <div class="summaryofsales">
        <br> <br>
        <div class="headersasummaryofsales">
            <h1 style="font-size: 3rem;">FULL SUMMARY OF SALES</h1>
        </div>

        <div class="showsection">
            <table style="border: 2px solid white;">
                <tr>
                    <th style="width: 10%; border: 2px solid white">NAME</th>
                    <th style="border: 2px solid white">DISCOUNTED PRICE</th>
                    <th style="border: 2px solid white">ORIGINAL PRICE</th>
                    <th style="border: 2px solid white">ORDER ID</th>
                    <th style="border: 2px solid white">PAYMENT MODE</th>
                    <th style="width: 12%; border: 2px solid white">ADDRESS</th>
                    <th style="width: 10%; border: 2px solid white">NUMBER</th>
                    <th style="width: 12%; border: 2px solid white">LANDMARK</th>
                    <th style="border: 2px solid white">DELIVERY FEE</th>
                    <th style="border: 2px solid white">DISCOUNT CODE</th>
                    <th style="border: 2px solid white">DISCOUNT PERCENT</th>
                    <th style="width: 12%; border: 2px solid white">DATE</th>
                    <th style="border: 2px solid white">STATUS</th>
                </tr>
                <?php
                $query = "SELECT * FROM summaryofsalesfullinfo";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    foreach ($result as $temp) {
                ?>
                        <tr>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusName'] ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusDiscounted'] ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusOrigPrice']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['groupID'] ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusModePayment']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusAddress']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusNumber']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['cusLandmark']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['deliveryFee']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['discountCode']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['discountPercent']  ?></td>
                            <td style="border: 2px solid white" align="center"><?= $temp['fulldate']  ?></td>
                            <?php
                            if ($temp['sTatus'] == 'Completed') {
                            ?>
                                <td style="border: 2px solid white; background-color: green;" align="center"><?= $temp['sTatus'] ?></td>
                            <?php
                            } else if ($temp['sTatus'] == 'Pending') {
                            ?>
                                <td style="border: 2px solid white; background-color: red;" align="center"><?= $temp['sTatus'] ?></td>
                        </tr>
            <?php
                            }
                        }
                    }
            ?>

            </table>
        </div>
    </div> -->

</body>

</html>