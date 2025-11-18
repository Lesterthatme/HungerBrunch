<?php

include '../../components/dbcon.php';

session_start();

if (isset($_SESSION['admin_ID'])) {
   $admin_ID = $_SESSION['admin_ID'];
} else {
   $admin_ID = '';
   header('location:../admin_login.php');
};

if (isset($_POST['submit'])) {

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, $_POST['pass']);
   $confirm = mysqli_real_escape_string($conn, $_POST['confirm']);

   $select_admin = "SELECT * FROM admins WHERE email = '$email' AND pass = '$pass'";
   $result_admin = mysqli_query($conn, $select_admin);

   if (mysqli_num_rows($result_admin) > 0) {
      $message[] = 'username already exists!';
   } else {
      if ($pass != $confirm) {
         $message[] = 'confirm passowrd not matched!';
      } else {
         $insert_query = "INSERT INTO admins (name, email, pass) VALUES('$name', '$email', '$pass')";
         $insert_admin = mysqli_query($conn, $insert_query);
         $message[] = 'new admin registered!';

         header("location: admin_accounts.php");
         exit(0);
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
   <title>register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../../assets/css/dash.css">
   <link rel="stylesheet" href="....//assets/css/dashboard.css">
   <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

   <?php include 'sidebar.php'; ?>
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
   <!-- register admin section starts  -->

   <section class="register">

      <form action="" method="POST">
         <h3>register new</h3>
         <input type="email" name="email" maxlength="100" required placeholder="enter email" class="box">
         <input type="text" name="name" maxlength="100" required placeholder="enter username" class="box">
         <input type="password" name="pass" maxlength="20" required placeholder="enter password" class="box">
         <input type="password" name="confirm" maxlength="20" required placeholder="confirm password" class="box">
         <input type="submit" value="register now" name="submit" class="btn">
      </form>

   </section>

   <!-- register admin section ends -->
















   <!-- custom js file link  -->
   <script src="../js/admin_script.js"></script>

</body>

</html>