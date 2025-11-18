<?php

require "../../../components/dbcon.php";

if (isset($_POST['add-ingredient'])) {
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/' . $image;
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expirationDate = $_POST['expirationDate'];

    $query = "INSERT INTO ingredients(image, name, category, quantity, price, expirationDate) VALUES ('$image', '$name', '$category', '$quantity', '$price', '$expirationDate')";
    $insert_query = mysqli_query($conn, $query);

    if ($insert_query) {
        move_uploaded_file($image_tmp_name, $image_folder);
        header("location:../pages/add-ingredients.php");
        exit();
    }
};


if (isset($_POST['delete-btn'])) {
    $ingredient_ID = $_POST['delete-btn'];
    $query = "DELETE FROM ingredients WHERE ingredient_ID='$ingredient_ID'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        header("Location: ../pages/add-ingredients.php");
        exit(0);
    }
}

if (isset($_POST['update-btn'])) //function that will trigger to collect the posted data
{
    $ingredient_ID = $_POST['update-btn'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expirationDate = $_POST['expirationDate'];
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/' . $image;

    $query = "UPDATE ingredients SET image='$image', name='$name', price='$price', category='$category', quantity='$quantity', expirationDate='$expirationDate' WHERE ingredient_ID='$ingredient_ID'";
    $run_query = mysqli_query($conn, $query);

    if ($run_query) {
        move_uploaded_file($image_tmp_name, $image_folder);
        header("location:../pages/add-ingredients.php");
        exit(0);
    }
}

if (isset($_POST['cancel-edit'])) //function that will trigger to collect the posted data
{
    $ingredient_ID = $_POST['cancel-edit'];
    $query = "SELECT * FROM ingredients WHERE ingredient_ID='$ingredient_ID'";
    $run_query = mysqli_query($conn, $query);

    if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_assoc($run_query)) {
            $name = $row['name'];
            $category = $row['category'];
            $quantity = $row['quantity'];
            $price = $row['price'];
            $expirationDate = $row['expirationDate'];
            $image = $row['image'];
        }
    }

    $query2 = "UPDATE ingredients SET image='$image', name='$name', price='$price', category='$category', quantity='$quantity', expirationDate='$expirationDate' WHERE ingredient_ID='$ingredient_ID'";
    $run_query2 = mysqli_query($conn, $query2);

    if ($image != '' || $name != '' || $category != '' || $price != '' || $quantity != '' || $expirationDate != '') {
        if ($run_query2) {
            move_uploaded_file($image_tmp_name, $image_folder);
            header("location:../pages/add-ingredients.php");
            exit(0);
        }
    }
}
