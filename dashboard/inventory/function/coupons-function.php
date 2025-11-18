<?php

require "../../../components/dbcon.php";

if (isset($_POST['add-product'])) {
    $coupCode = $_POST['coupCode'];
    $coupPercent = $_POST['coupPercent'];
    $coupOrigQuantity = $_POST['coupOrigQuantity'];
    $coupStartingDate = $_POST['coupStartingDate'];
    $coupExpirationDate = $_POST['coupExpirationDate'];

    $query = "INSERT INTO coupons(coupCode, coupPercent, coupOrigQuantity, coupStartingDate, coupExpirationDate) VALUES ('$coupCode', '$coupPercent', '$coupOrigQuantity', '$coupStartingDate', '$coupExpirationDate')";
    $insert_query = mysqli_query($conn, $query);

    if ($insert_query) {
        header("location:../pages/add-coupons.php");
        exit();
    }
};


if (isset($_POST['delete-btn'])) {
    $coupID = $_POST['delete-btn'];
    $query = "DELETE FROM coupons WHERE coupID='$coupID'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        header("Location: ../pages/add-coupons.php");
        exit(0);
    }
}

if (isset($_POST['update-btn'])) //function that will trigger to collect the posted data
{
    $coupID = $_POST['update-btn'];
    $coupCode = $_POST['coupCode'];
    $coupPercent = $_POST['coupPercent'];
    $coupOrigQuantity = $_POST['coupOrigQuantity'];
    $coupStartingDate = $_POST['coupStartingDate'];
    $coupExpirationDate = $_POST['coupExpirationDate'];

    $query = "UPDATE coupons SET coupCode='$coupCode', coupPercent='$coupPercent', coupOrigQuantity='$coupOrigQuantity', coupStartingDate='$coupStartingDate', coupExpirationDate='$coupExpirationDate' WHERE coupID='$coupID'";
    $run_query = mysqli_query($conn, $query);

    if ($run_query) {
        header("location:../pages/add-coupons.php");
        exit(0);
    }
}

if (isset($_POST['cancel-edit'])) //function that will trigger to collect the posted data
{
    $coupID = $_POST['cancel-edit'];
    $query = "SELECT * FROM coupons WHERE coupID = '$coupID'";
    $run_query = mysqli_query($conn, $query);

    if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_assoc($run_query)) {
            $coupCode = $_POST['coupCode'];
            $coupPercent = $_POST['coupPercent'];
            $coupOrigQuantity = $_POST['coupOrigQuantity'];
            $coupStartingDate = $_POST['coupStartingDate'];
            $coupExpirationDate = $_POST['coupExpirationDate'];
        }
    }

    $query2 = "UPDATE coupons SET coupCode='$coupCode', coupPercent='$coupPercent', coupOrigQuantity='$coupOrigQuantity', coupStartingDate='$coupStartingDate', coupExpirationDate='$coupExpirationDate' WHERE coupID='$coupID'";
    $run_query2 = mysqli_query($conn, $query2);

    if ($coupID != '' || $coupCode != '' || $coupPercent != '' || $coupOrigQuantity != '' || $coupStartingDate != '' || $coupExpirationDate != '') {
        header("location:../pages/add-coupons.php");
        exit(0);
    }
}
