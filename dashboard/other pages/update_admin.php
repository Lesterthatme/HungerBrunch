<?php

include '../../components/dbcon.php';

session_start();

if (isset($_SESSION['admin_ID'])) {
   $admin_ID = $_SESSION['admin_ID'];
} else {
   $admin_ID = '';
   header('location:../admin_login.php');
};

if (isset($_POST['update'])) {
   $admin_ID = $_POST['update'];
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, $_POST['pass']);
   $confirm = mysqli_real_escape_string($conn, $_POST['confirm']);

   $select_admin = "SELECT * FROM admins WHERE admin_ID = '$admin_ID'";
   $result_admin = mysqli_query($conn, $select_admin);

   if (mysqli_num_rows($result_admin) > 0) {
      if ($pass != $confirm) {
         $message[] = 'confirm passowrd not matched!';
      } else {
         $insert_admin = "UPDATE admins SET name = '$name', email = '$email', pass = '$pass' WHERE admin_ID = '$admin_ID'";
         $admin = mysqli_query($conn, $insert_admin);
         // $message[] = 'new admin registered!';

         header("location: admin_accounts.php");
         exit();
      }
   }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update admin</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

   <?php include 'sidebar.php' ?>

   <?php
   if (isset($message)) {
      foreach ($message as $message) {
         echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
      }
   }
   ?>

   <!-- admin profile update section starts  -->

   <section class="register">



      <?php
      if (isset($_GET['update-btn'])) {
         $admin_ID = mysqli_real_escape_string($conn, $_GET['update-btn']);

         $query = "SELECT * FROM admins WHERE admin_ID = '$admin_ID'";
         $result = mysqli_query($conn, $query);

         if (mysqli_num_rows($result) > 0) {
            $fetch_profile = mysqli_fetch_array($result);

      ?>
            <form action="" method="POST">
               <h3>update profile</h3>
               <input type="hidden" value="<?= $fetch_profile['admin_ID']; ?>">
               <input type="text" name="name" maxlength="20" class="box" value="<?= $fetch_profile['name']; ?>">
               <input type="email" name="email" maxlength="20" class="box" value="<?= $fetch_profile['email']; ?>">
               <input type="password" name="pass" maxlength="20" class="box" value="<?= $fetch_profile['pass']; ?>">
               <input type="password" name="confirm" maxlength="20" class="box" placeholder="confirm password">
               <button type="submit" value="<?= $fetch_profile['admin_ID']; ?>" name="update" class="btn">update now</button>
            </form>
      <?php
         }
      }
      ?>
   </section>

   <!-- admin profile update section ends -->









   <!-- custom js file link  -->
   <script src="../js/admin_script.js"></script>

</body>

</html>