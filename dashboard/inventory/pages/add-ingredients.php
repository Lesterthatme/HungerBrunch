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
    <title>Add-Ingredients</title>
    <link rel="stylesheet" href="../../assets/css/dash.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/js/chartJS.js">
    <link rel="stylesheet" href="../css/ingredients.css">
    <link rel="stylesheet" href="../css/header.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Madimi+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" /> -->

</head>

<body>

    <?php include "sidebar.php"; ?>

    <header class="p-header">

        <nav class="navbar">
            <a href="add-ingredients.php">add ingredients</a>
            <a href="ingredients.php">view ingredients</a>
        </nav>
        <a href="../main-inventory.php" class="go-back"><b>Go to Main Inventory</b></a>

    </header>


    <div class="container">
        <section>
            <form action="../function/ingredients-function.php" method="post" class="add-product" enctype="multipart/form-data">
                <h3>add a new ingredient</h3>
                <input type="file" name="image" accept="image/png, image/jpg, image/jpeg" class="box" required>
                <input type="text" name="name" placeholder="Enter the ingredient" class="box" required>
                <select name="category" id="category" class="box" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="dry">Dry</option>
                    <option value="liquid">Liquid</option>
                    <option value="frozen">Frozen</option>
                </select>
                <!-- <input type="text" name="category" placeholder="Enter the category" class="box" required> -->
                <input type="number" name="quantity" placeholder="Enter the number of pieces" class="box" required>
                <input type="number" name="price" placeholder="Enter the price" class="box" required>
                <input type="date" name="expirationDate" placeholder="Enter the expiration date" class="box" required>
                <input type="submit" value="add the ingredient" name="add-ingredient" class="btn" required>
            </form>
        </section>

        <section class="display-products" id="display">
            <table>
                <thead>
                    <th>ingredient image</th>
                    <th>ingredient name</th>
                    <th>category</th>
                    <th>quantity</th>
                    <th>ingredient price</th>
                    <th>expiration date</th>
                    <th>status</th>
                    <th>action</th>
                </thead>

                <tbody>
                    <?php
                    $query = "SELECT * FROM ingredients";
                    $edit_query = mysqli_query($conn, $query);

                    $date = date('Y/m/d H:i:s');

                    if (mysqli_num_rows($edit_query) > 0) {
                        while ($row = mysqli_fetch_assoc($edit_query)) {
                    ?>

                            <tr>

                                <td><img src="../uploaded_img/<?= $row['image']; ?>" height="80" width="80"></td>
                                <td hidden><?= $row['ingredient_ID']; ?></td>
                                <td><?= $row['name']; ?></td>
                                <td><?= $row['category']; ?></td>
                                <td><?= $row['quantity']; ?></td>
                                <td><?= $row['price']; ?></td>
                                <td><?= $row['expirationDate']; ?></td>
                                <?php
                                $expiration_date = $row['expirationDate'];
                                $expiration_times = strtotime($expiration_date);
                                $current_timestamp = time();

                                if ($current_timestamp > $expiration_times) {
                                    $row['status'] = "Expired";
                                    $ingredient_ID = $row['ingredient_ID'];
                                    echo "<td style='background-color: red; color:white;' width='80'>" . $row['status'] . "</td>";
                                    $query = "UPDATE ingredients SET status = 'expired' WHERE ingredient_ID = '$ingredient_ID'";
                                    $result = mysqli_query($conn, $query);
                                } else {
                                    $row['status'] = "Available";
                                    $ingredient_ID = $row['ingredient_ID'];
                                    echo  "<td>" . $row['status'] . "</td>";
                                    $query = "UPDATE ingredients SET status = 'available' WHERE ingredient_ID = '$ingredient_ID'";
                                    $result = mysqli_query($conn, $query);
                                }
                                ?>

                                <td>
                                    <a href="update-ingredients.php?edit-btn=<?= $row['ingredient_ID']; ?>" class="edit-btn">update</a>
                                    <form action="../function/ingredients-function.php" method="post">
                                        <button type="submit" name="delete-btn" class="delete-btn" value="<?= $row['ingredient_ID']; ?>" onclick="return confirm('are you sure you want to delete this?');">Delete</button>
                                    </form>
                                </td>

                            </tr>
                    <?php
                        };
                    } else {
                        echo "<div class='empty'><span>no ingredient added</span></div>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script src="js/chartJS.js"></script>
    <script src="js/gitnajavas.js"></script>
    <script src="js/script.js"></script>
</body>

</html>