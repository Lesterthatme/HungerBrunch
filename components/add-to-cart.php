<?php

require "dbcon.php";

session_start();



if (isset($_SESSION['user_ID'])) {
    $user_ID = $_SESSION['user_ID'];

    $current_date = date('Y-m-d');
} else {
    $user_ID = '';
    header('location:../pages/login.php');
};


if (isset($_POST['add-to-cart'])) {

    $product_ID = $_POST['add-to-cart'];

    if ($user_ID == '') {
        header('location:../pages/login.php');
        exit(0);
    } else {
        $product_ID = mysqli_real_escape_string($conn, $_POST['product_ID']); 
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $image = mysqli_real_escape_string($conn, $_POST['image']);
        $qty = mysqli_real_escape_string($conn, $_POST['qty']);

        //ginawang number ang mga variables
        $intprice = intval($price);
        $intqty = intval($qty);
        $sumito = $intprice * $intqty;         

        $query4 = "SELECT * FROM cart WHERE name = '$name' AND product_ID = '$product_ID'";
        $result4 = mysqli_query($conn, $query4);

        if(mysqli_num_rows($result4) == 1){

            $query = "SELECT * FROM cart WHERE name = '$name' AND product_ID='$product_ID'"; 
            $check_cart = mysqli_query($conn, $query);
            $pangcheck = mysqli_fetch_assoc($check_cart);
    
            $updateQuantityparadine = intval($pangcheck['quantity']) + $intqty;
            $updateSumparadine = intval($pangcheck['sum']) + $sumito;
    
            $query2 = "UPDATE cart SET quantity = $updateQuantityparadine, sum = $updateSumparadine
                        WHERE product_ID = '$product_ID' AND name = '$name'"; 
            $result2 = mysqli_query($conn, $query2);
        }else{
            $insert_cart = "INSERT INTO cart (user_ID, product_ID, name, category, price, quantity, image, sum, date, groupID) 
                    VALUES ('$user_ID','$product_ID', '$name', '$category', '$price', '$qty', '$image',$sumito,'$current_date',0)";
            $insert_query = mysqli_query($conn, $insert_cart);
        }

        header("location:../user/menu.php");
    }
}
?>