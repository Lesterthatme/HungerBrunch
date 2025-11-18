<?php

require '../../components/dbcon.php';

session_start();

if (isset($_SESSION['admin_ID'])) {
   $admin_ID = $_SESSION['admin_ID'];
} else {
   $admin_ID = '';
   header('location:../admin_login.php');
};

if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete = "DELETE FROM admins WHERE admin_ID = '$delete_id'";
   $delete_admin = mysqli_query($conn, $delete);
   header('location:admin_accounts.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>admins accounts</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

   <?php include 'sidebar.php' ?>

   <!-- admins accounts section starts  -->
   <div class="container">
      <section class="accounts">

         <h1 class="heading">admins account</h1>
         <center>
            <div class="box">
               <p>register new admin</p>
               <a href="register.php" class="option-btn">register</a>
            </div>

         </center>
         <div class="box-container">
            <?php
            $select_account = "SELECT * FROM `admins`";
            $select_result = mysqli_query($conn, $select_account);
            if (mysqli_num_rows($select_result) > 0) {
               while ($fetch_accounts = mysqli_fetch_assoc($select_result)) {
            ?>
                  <div class="box">
                     <p> admin id : <span><?= $fetch_accounts['admin_ID']; ?></span> </p>
                     <p> username : <span><?= $fetch_accounts['name']; ?></span> </p>
                     <div class="flex-btn">
                        <a href="admin_accounts.php?delete=<?= $fetch_accounts['admin_ID']; ?>" class="delete-btn" onclick="return confirm('delete this account?');">delete</a>
                        <a href="update_admin.php?update-btn=<?= $fetch_accounts['admin_ID']; ?>" class="option-btn">update</a>
                     </div>
                  </div>
            <?php
               }
            } else {
               echo '<p class="empty">no accounts available</p>';
            }
            ?>

         </div>

      </section>
   </div>
   <!-- admins accounts section ends -->




















   <!-- custom js file link  -->
   <script src="../js/admin_script.js"></script>

</body>

</html>