<?php

require '../components/dbcon.php';

session_start();

if (isset($_POST['submit'])) {

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, $_POST['pass']);


   $select_admin = "SELECT * FROM admins WHERE email = '$email' AND pass = '$pass'";
   $result_admin = mysqli_query($conn, $select_admin);

   if (mysqli_num_rows($result_admin) > 0) {
      $fetch_admin = mysqli_fetch_assoc($result_admin);

      if ($fetch_admin['email'] === $email && $fetch_admin['pass'] === $pass) {
         $_SESSION['admin_ID'] = $fetch_admin['admin_ID'];
         $_SESSION['name'] = $fetch_admin['name'];
         $_SESSION['email'] = $fetch_admin['email'];
         $_SESSION['pass'] = $fetch_admin['pass'];

         header('location: other pages/dashboard.php');
         exit(0);
      }
   } else {
      $message[] = 'incorrect username or password!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="assets/css/admin.css">

</head>

<body>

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

   <!-- admin login form section starts  -->
   <center>
      <div class="title">
         <h1 class="heading" style="color: rgb(242, 204, 29); margin-top: -1rem;">hunger's brunch restaurant</h1>

         <h1 class="heading" style="margin-top: -3rem;">admin panel</h1>

      </div>


      <section class="form-container" style="margin-top: 0;">

         <form action="" method="POST">
            <h3>login now</h3>
            <p>default email = <span>admin1</span> & password = <span>123</span></p>
            <input type="email" name="email" maxlength="50" required placeholder="enter your email" class="box">
            <input type="password" name="pass" maxlength="20" required placeholder="enter your password" class="box">
            <input type="submit" value="login now" name="submit" class="btn">
         </form>

      </section>
   </center>

   <!-- admin login form section ends -->

</body>

</html>