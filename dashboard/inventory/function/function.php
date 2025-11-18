<?php

require "../../../components/dbcon.php";

if (isset($_POST['add-product'])) {
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/' . $image;

    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];


    $query = "INSERT INTO products(image, name, category, description, price) 
            VALUES ('$image', '$name', '$category', '$description', '$price')";
    $insert_query = mysqli_query($conn, $query);

    if ($insert_query) {
        move_uploaded_file($image_tmp_name, $image_folder);
        header("location:../pages/add-products.php");
        exit();
    }
}


if (isset($_POST['delete-btn'])) {
    $product_ID = $_POST['delete-btn'];
    $query = "DELETE FROM products WHERE product_ID='$product_ID'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        header("Location: ../pages/add-products.php");
        exit(0);
    }
}

if (isset($_POST['update-btn'])) //function that will trigger to collect the posted data
{
    $product_ID = $_POST['update-btn'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/' . $image;

    $query = "UPDATE products SET image='$image', name='$name', price='$price', category='$category', description='$description' WHERE product_ID='$product_ID'";
    $run_query = mysqli_query($conn, $query);

    if ($run_query) {
        move_uploaded_file($image_tmp_name, $image_folder);
        header("location:../pages/add-products.php");
        exit(0);
    }
}

if (isset($_POST['cancel-edit'])) //function that will trigger to collect the posted data
{
    $product_ID = $_POST['cancel-edit'];
    $query = "SELECT * FROM products WHERE product_ID='$product_ID'";
    $run_query = mysqli_query($conn, $query);

    if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_assoc($run_query)) {
            // $product_ID = $_POST['product_ID'];
            $name = $row['name'];
            $category = $row['category'];
            $description = $row['description'];
            $price = $row['price'];
            $image = $row['image'];
        }
    }

    $query2 = "UPDATE products SET image='$image', name='$name', price='$price', category='$category' WHERE product_ID='$product_ID'";
    $run_query2 = mysqli_query($conn, $query2);

    if ($image != '' || $name != '' || $category != '' || $description != '' || $price != '') {
        if ($run_query2) {
            move_uploaded_file($image_tmp_name, $image_folder);
            header("location:../pages/add-products.php");
            exit(0);
        }
    }
}
