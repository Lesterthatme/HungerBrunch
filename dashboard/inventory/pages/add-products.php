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
    <title>Add-Products</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/add-products.css">
    <link rel="stylesheet" href="../../assets/css/dash.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>

    <?php include "sidebar.php"; ?>

    <header class="p-header">

        <nav class="navbar">
            <a href="add-products.php">add products</a>
            <a href="products.php">view products</a>
        </nav>
        <a href="../main-inventory.php" class="go-back"><b>Go to Main Inventory</b></a>

    </header>

    <div class="container">
        <section>
            <form action="../function/function.php" method="post" class="add-product" enctype="multipart/form-data">
                <h3>add a new product</h3>
                <input type="file" name="image" accept="image/png, image/jpg, image/jpeg, image/avif" class="box" required>
                <input type="text" name="name" placeholder="Enter the product name" class="box" required>
                <select name="category" id="category" class="box" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="Pizza">Pizza</option>
                    <option value="Other Dishes">Other Dishes</option>
                    <option value="Drinks">Drinks</option>
                    <option value="Add-Ons">Add-Ons</option>
                </select>
                <input type="number" name="price" placeholder="Enter the product price" class="box" required>
                <input type="text" name="description" placeholder="Enter the product description" class="box" required>
                <input type="submit" value="add the product" name="add-product" class="add-btn" required>
            </form>
        </section>

        <section class="display-products" id="display">
            <table>
                <thead>
                    <th>product image</th>
                    <th>product name</th>
                    <th>product category</th>
                    <th>product price</th>
                    <th>description</th>
                    <th>action</th>
                </thead>

                <tbody>
                    <?php
                    $query = "SELECT * FROM products";
                    $edit_query = mysqli_query($conn, $query);
                    if (mysqli_num_rows($edit_query) > 0) {
                        while ($row = mysqli_fetch_assoc($edit_query)) {
                    ?>

                            <tr>
                                <td><img src="../uploaded_img/<?= $row['image']; ?>" height="100" alt=""></td>
                                <td hidden><?= $row['product_ID']; ?></td>
                                <td><?= $row['name']; ?></td>
                                <td><?= $row['category']; ?></td>
                                <td><?= $row['price']; ?></td>
                                <td><?= $row['description']; ?></td>

                                <td>
                                    <a href="update-products.php?edit-btn=<?= $row['product_ID']; ?>" class="edit-btn">update</a>
                                    <form action="../function/function.php" method="post">
                                        <button type="submit" name="delete-btn" class="delete-btn" value="<?= $row['product_ID']; ?>" onclick="return confirm('are you sure you want to delete this?');">Delete</button>
                                    </form>
                                </td>

                            </tr>
                    <?php
                        };
                    } else {
                        echo "<div class='empty'><span>no product added</span></div>";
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