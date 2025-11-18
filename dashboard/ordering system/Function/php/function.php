<?php

use LDAP\Result;

require '/xampp/htdocs/Hungers_Brunch_Web-Based_Ordering_System/components/dbcon.php';
$datetoday = date('Y-m-d');
$datetodayfull = date('Y-m-d H:i:s');

if (isset($_POST['submit-btn'])) {

    $productName = mysqli_real_escape_string($conn, $_POST['hidden1']);
    $quantityProduct = mysqli_real_escape_string($conn, $_POST['hidden2']);
    $pRice = mysqli_real_escape_string($conn, $_POST['hidden3']);
    $sUm = mysqli_real_escape_string($conn, $_POST['hidden4']);

    $querychecker = "SELECT * FROM summaryoforders 
                        WHERE productName = '$productName'";
    $resultchecker = mysqli_query($conn, $querychecker);
    $fetchproductName = '';
    while($row = mysqli_fetch_array( $resultchecker)){
        $fetchproductName = $row['productName'];
        $fetchquantityProducts = $row['quantityProduct'];
        $fetchsums = $row['sum'];
    }
    if($fetchproductName == ''){
        $fetchproductName = 'wala';
    }

    if ($fetchproductName == $productName) {
        $fetchquantityProduct = intval($fetchquantityProducts);
        $fetchsum = intval($fetchsums);
        
        $tempquantityproduct = intval($quantityProduct) + $fetchquantityProduct;
        $tempsum = intval($sUm) + $fetchsum;

        $query = "UPDATE summaryoforders 
                        SET quantityProduct=$tempquantityproduct, sum=  $tempsum
                        WHERE productName = '$productName'";
        $result = mysqli_query($conn, $query);


        if ($result) {
            header('Location: ../../pages/Ordering-page.php');
            exit(0);
        }
    } else {
        if ($quantityProduct != '' || $pRice != '' || $sUm != '') {
            $query = "INSERT INTO summaryoforders values
                    ('$productName','$quantityProduct'
                    ,'$pRice','$sUm', '$datetoday', 0)";
            $result = mysqli_query($conn, $query);

            if ($result) {
                header('Location: ../../pages/Ordering-page.php');
                exit(0);
            }
        }
    }
}

if (isset($_POST['delete-by-id'])) {
    $temp = mysqli_real_escape_string($conn, $_POST['delete-by-id']);

    $query = "DELETE FROM summaryoforders WHERE productName='$temp' ";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('Location: ../../pages/Ordering-page.php');
        exit(0);
    }
}

if (isset($_POST['delete-by-id-soO'])) {
    $temp = mysqli_real_escape_string($conn, $_POST['delete-by-id-soO']);

    $query = "DELETE FROM summaryoforders WHERE productName='$temp' ";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('Location: ../../pages/Paymenttab-Order-page.php');
        exit(0);
    }
}

if (isset($_POST['edit-submit-btn'])) {

    $productName = mysqli_real_escape_string($conn, $_POST['hidden1']);
    $quantityProduct = mysqli_real_escape_string($conn, $_POST['hidden2']);
    $pRice = mysqli_real_escape_string($conn, $_POST['hidden3']);
    $sUm = mysqli_real_escape_string($conn, $_POST['hidden4']);
    $condition = mysqli_real_escape_string($conn, $_POST['edit-submit-btn']);

    $querychecker = "SELECT * FROM summaryoforders 
                        WHERE productName = '$productName'";
    $resultchecker = mysqli_query($conn, $querychecker);
    $fetchproductName = '';
    while($row = mysqli_fetch_array( $resultchecker)){
        $fetchproductName = $row['productName'];
        $fetchquantityProducts = $row['quantityProduct'];
        $fetchsums = $row['sum'];
    }
    if($fetchproductName == ''){
        $fetchproductName = 'wala';
    }
    
    // $temp = mysqli_fetch_assoc($resultchecker);

    if ($condition == "pangedit") {

        if ($fetchproductName == $productName) {
            $query = "UPDATE summaryoforders 
                            SET quantityProduct='$quantityProduct', sum= '$sUm'
                            WHERE productName = '$productName'";
            $result = mysqli_query($conn, $query);

            if ($result) {
                header('Location: ../../pages/Ordering-page.php');
                exit(0);
            }
        } else {
            if ($quantityProduct != '' || $pRice != '' || $sUm != '') {
                $query = "INSERT INTO summaryoforders 
                    values('$productName','$quantityProduct'
                            ,'$pRice','$sUm','$datetoday', 0)";
                $result = mysqli_query($conn, $query);

                if ($result) {
                    header('Location: ../../pages/Ordering-page.php');
                    exit(0);
                }
            }
        }
    }
}

if (isset($_POST['ordersuccessful'])) {
    $cusModepayment = mysqli_real_escape_string($conn, $_POST['cusModepayment']);
    $cusOption = mysqli_real_escape_string($conn, $_POST['cusOption']);
    $cusNameers = mysqli_real_escape_string($conn, $_POST['cusNameers']);
    $cusNameers1 = mysqli_real_escape_string($conn, $_POST['cusNameers1']);
    $cusAddress = mysqli_real_escape_string($conn, $_POST['cusAddress']);
    $cusNumber = mysqli_real_escape_string($conn, $_POST['cusNumber']);
    $cusLandmark = mysqli_real_escape_string($conn, $_POST['cusLandmark']);
    $deliveryFee = mysqli_real_escape_string($conn, $_POST['deliveryFee']);
    $discountCode = mysqli_real_escape_string($conn, $_POST['discountCode']);
    $voucherUse = mysqli_real_escape_string($conn, $_POST['voucherUse']);
    $sumers = mysqli_real_escape_string($conn, $_POST['sumers']);
    $discountsumers = mysqli_real_escape_string($conn, $_POST['discountsumers']);
    $finalcusName = '';
    
    

    if ($cusNameers != '') {
        $finalcusName = $cusNameers;
    } else {
        $finalcusName =  $cusNameers1;
    }

    $finalvoucher = '';
    if ($discountCode != '') {
        $finalvoucher = $discountCode;
    } else {
        $finalvoucher =  $voucherUse;
    }

    $query2 = "SELECT MAX(groupID) AS groupIDs FROM summaryofsales";
    $result2 = mysqli_query($conn, $query2);
    $row = mysqli_fetch_assoc($result2);
    $groupIDs = $row['groupIDs'];

    $tempgroupid = intval($groupIDs);
    $query3 = "UPDATE summaryoforders SET groupID=($tempgroupid + 1)";
    $result3 = mysqli_query($conn, $query3);

    $query = "INSERT INTO summaryofsales SELECT * FROM summaryoforders";
    $result = mysqli_query($conn, $query);

    $sumerss = intval($sumers);
    $discountsumerss = intval($discountsumers);

    $tempgroupidforquery4 = $tempgroupid + 1;

    if ($cusAddress == '') {
        $cusAddress = 'none';
    }
    if ($cusNumber == '') {
        $cusNumber = 0;
    }
    if ($cusLandmark == '') {
        $cusLandmark = 'none';
    }
    if ($deliveryFee == '') {
        $deliveryFee = 0;
    }

    if ($finalvoucher != 'out of order' && $finalvoucher != '') {
        
        $query5 = "SELECT * FROM coupons WHERE coupCode = '$finalvoucher'";
        $result5 = mysqli_query($conn, $query5);
        $temp5 = mysqli_fetch_assoc($result5);
        $discountmobeshyko = $temp5['coupPercent']; // para san to?

        $query4 = "INSERT INTO summaryofsalesfullinfo( fullDate, cusName, cusDiscounted, cusOrigprice, user_ID, groupID, cusModepayment, cusOption,
                    cusAddress, cusNumber, cusLandmark, deliveryFee, discountCode, 
                    discountPercent, sTatus)
                            SELECT '$datetodayfull', '$finalcusName', $discountsumerss , $sumerss, 0 , $tempgroupidforquery4, '$cusModepayment', ' $cusOption', '$cusAddress', $cusNumber, '$cusLandmark', $deliveryFee, 'none', 0, 'Pending'";

        $result4 = mysqli_query($conn, $query4);
        $conditionlang = $temp5['coupCode'];

        if ($finalvoucher == $conditionlang) {
            $coupID = $temp5['coupID'];
            $natirasabilang = $temp5['coupOrigQuantity'];

            $natirasabilangngcoupon = intval($natirasabilang) - 1;
            $temp01 = intval($sumers);
            $temp02 = intval($discountsumers);
            $nadiscountnibrader = $temp01 - $temp02;
            $coupCode = $temp5['coupCode'];

            $query6 = "INSERT INTO usedcoupon
                values($coupID, 1, $natirasabilangngcoupon, '$datetoday', $nadiscountnibrader, $tempgroupidforquery4)";
            $result6 = mysqli_query($conn, $query6);


            $query7 = "UPDATE coupons SET coupOrigQuantity = $natirasabilangngcoupon
                            WHERE coupCode = '$coupCode'";
            $result7 = mysqli_query($conn, $query7);
        }
    } else {
        $query8 = "INSERT INTO summaryofsalesfullinfo(fullDate, cusName, cusDiscounted, cusOrigprice,  user_ID, groupID, cusModepayment, cusOption,
                    cusAddress, cusNumber, cusLandmark, deliveryFee, discountCode, 
                    discountPercent, sTatus)
                            SELECT '$datetodayfull', '$finalcusName', $discountsumerss , $sumerss, 0 , $tempgroupidforquery4, '$cusModepayment', ' $cusOption', '$cusAddress', $cusNumber, '$cusLandmark', $deliveryFee, 'none', 0, 'Pending'";
        $result8 = mysqli_query($conn, $query8);
    }


    $query9 = "SELECT * FROM summaryoforders";
    $result9 = mysqli_query($conn, $query9);

    if (mysqli_num_rows($result9) > 0) {

        foreach ($result9 as $temp9) {
            $temporaryquantitydinesaloop = $temp9['quantityProduct'];
            $temporaryquantitydinesaloops = intval($temporaryquantitydinesaloop);
            $temporarypangalandinesaloop = $temp9['productName'];
            
            $query11 = "SELECT * FROM totalofeachproduct WHERE productName = '$temporarypangalandinesaloop'";
            $result11 = mysqli_query($conn, $query11);
            $tempniresult11 = mysqli_fetch_assoc($result11);
            $intnatempniresult11 = intval($tempniresult11['productSumOrders']);
            $totalsumparamaupdateyungquantity = $intnatempniresult11 + $temporaryquantitydinesaloop;
            $query10 = "UPDATE totalofeachproduct SET productSumOrders = $totalsumparamaupdateyungquantity WHERE productName = '$temporarypangalandinesaloop' ";
            $result10 = mysqli_query($conn, $query10);
        }
    }

    $query1 = "DELETE FROM summaryoforders"; // dito na delete talaga sa lahat
    $result1 = mysqli_query($conn, $query1);
    $tempgroupidforquery4 = 0;

    if ($result == true) {  
        header('Location: ../../pages/Createorder-Ordering-page.php');
        exit(0);
    }
}

function saunabes($value)
{

    global $conn;
    $finalize = '';

    switch ($value) {
        case 1:
            $query = "SELECT productName as pangalan from totalofeachproduct WHERE  productSumOrders = (SELECT MAX(productSumOrders) 
                        FROM totalofeachproduct WHERE productID BETWEEN 1 AND 6)";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $finalname = $row['pangalan'];

            $finalize = $finalname;
            break;
        case 2:
            $query = "SELECT productName as pangalan from totalofeachproduct WHERE productSumOrders = (SELECT MAX(productSumOrders) 
                        FROM totalofeachproduct WHERE productID BETWEEN 10 AND 27)";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $finalname = $row['pangalan'];



            $finalize = $finalname;
            break;
        case 3:
            $query = "SELECT productName as pangalan from totalofeachproduct WHERE  productSumOrders = (SELECT MAX(productSumOrders) 
                        FROM totalofeachproduct WHERE productID BETWEEN 28 AND 33)";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $finalname = $row['pangalan'];

            $finalize = $finalname;
            break;
        case 4:
            $query = "SELECT productName as pangalan from totalofeachproduct WHERE  productSumOrders = (SELECT MAX(productSumOrders) 
                        FROM totalofeachproduct WHERE productID BETWEEN 34 AND 39)";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $finalname = $row['pangalan'];

            $finalize = $finalname;
            break;
    }

    return "$finalize";
}

if (isset($_POST['voidOrders'])) {
    $query = "DELETE FROM summaryoforders";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('Location: ../../pages/Createorder-Ordering-page.php');
        exit(0);
    }
}

if (isset($_POST['Order-completed-pendingorders'])) {
    $receiptNumber = mysqli_real_escape_string($conn, $_POST['Order-completed-pendingorders']);

    $query = "UPDATE summaryofsalesfullinfo SET sTatus = 'Completed' WHERE receiptNumber = $receiptNumber";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('Location: ../../pages/Pending-orders-Ordering-page.php');
        exit(0);
    }
}