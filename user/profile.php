<?php

require '../components/dbcon.php';

session_start();

if (isset($_SESSION['user_ID'])) {
    $user_ID = $_SESSION['user_ID'];
} else {
    $user_ID = '';
    header('location:../login.php');
};

if (isset($_GET['delete'])) {
    $user_ID = $_GET['delete'];
    $query = "DELETE FROM users WHERE user_ID = '$user_ID'";
    $result = mysqli_query($conn, $query);

    header("location:../pages/login.php");
    exit(0);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>profile</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/profile.css">

</head>

<body>

    <!-- header section starts  -->
    <header>
        <a href="user_page.php" class="logo"> <img src="../assets/images/pizza-logo.png" alt="">
            <b>Hunger's Brunch</b></a>
        <nav class="navbar">
            <a href="user_page.php">home</a>
            <a href="menu.php">menu</a>
            <a href="about.php">about us</a>
            <a href="help.php">help</a>
        </nav>

        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <i class="fas fa-search" id="search-icon"></i>
            <a href="cart.php" class="fas fa-shopping-cart"></a>
            <a href="profile.php" class="fas fa-user-circle"></a>
        </div>

    </header>
    <!-- header section ends -->

    <form action="search.php" method="post" id="search-form">
        <input type="search" placeholder="search here" name="search-box" id="search-box" />
        <label for="search-box" class="fas fa-search"></label>
        <i class="fas fa-times" id="close"></i>
    </form>

    <section class="user-details" style="background-color: #fff;">

        <div class="user">
            <?php
            $query = "SELECT * FROM users WHERE user_ID='$user_ID'";
            $select_profile = mysqli_query($conn, $query);

            if (mysqli_num_rows($select_profile) > 0) {
                while ($fetch_profile = mysqli_fetch_assoc($select_profile)) {
            ?>

                    <h3>user profile</h3>
                    <input type="hidden" name="user_ID" value="<?= $fetch_profile['user_ID']; ?>">
                    <p><i class="fas fa-user"></i>Name: <span><?= $fetch_profile['name']; ?></span></p>
                    <p><i class="fas fa-phone"></i>Contact: <span>+63<?= $fetch_profile['contact']; ?></span></p>
                    <p><i class="fas fa-envelope"></i>Email: <span><?= $fetch_profile['email']; ?></span></p>
                    <p class="address"><i class="fas fa-map-marker-alt"></i>Address: <span><?= $fetch_profile['address']; ?></span></p>
                    <p><i class="fas fa-map-marker-alt"></i>Landmark: <span><?= $fetch_profile['landmark']; ?></span></p>
                    <center>

                        <div class="account">
                            <a href="update_profile.php?edit-btn=<?= $fetch_profile['user_ID'] ?>" class="btn">update info</a>

                            <a href="../components/user_logout.php" onclick="return confirm('logout from this website?');" class="logout-btn">logout</a>
                            <br>
                            <a href="profile.php?delete=<?= $fetch_profile['user_ID']; ?>" onclick="return confirm ('are you sure you want to delete this account?')" class="delete-btn">delete profile</a>
                        </div>
                    </center>

            <?php
                }
            }
            ?>
        </div>

    </section>


    <!-- footer section starts  -->
    <?php include '../components/footer.php'; ?>
    <!-- footer section ends -->


    <!-- custom js file link  -->
    <script src="../assets/js/script.js"></script>
    <script>
        let subMenu = document.getElementById("subMenu");

        function toggleMenu() {
            subMenu.classList.toggle("open-menu");
        }
    </script>

</body>

</html>