<?php

include '../../components/dbcon.php';

session_start();

if (isset($_SESSION['admin_ID'])) {
   $admin_ID = $_SESSION['admin_ID'];
} else {
   $admin_ID = '';
   header('location:../admin_login.php');
};


if (isset($_GET['id'])) {
   $id = $_GET['id'];
   $select_message = "UPDATE messages SET status='Done' WHERE id = '$id'";
   $confirm = mysqli_query($conn, $select_message);
   header('location:messages.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>messages</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

   <?php include 'sidebar.php' ?>

   <!-- messages section starts  -->

   <section class="messages">

      <?php
      $status = $_GET['status'];
      if ($status === "Done") {
         $status = "Done";
      } else if ($status === "Unread") {
         $status = "Unread";
      }
      ?>

      <h1 class="heading">messages</h1>

      <div class="cat-selector">
         <a href="messages.php" class="cat">All</a>
         <a href="messages-category.php?status=Done" class="cat">Done</a>
         <a href="messages-category.php?status=Unread" class="cat">Unread</a>
      </div>

      <div class="box-container">
         <?php
         $status = $_GET['status'];
         $select_messages = "SELECT * FROM messages WHERE status = '$status' ORDER BY id DESC";
         $select_result = mysqli_query($conn, $select_messages);

         if (mysqli_num_rows($select_result) > 0) {
            while ($fetch_messages = mysqli_fetch_assoc($select_result)) {
         ?>
               <div class="box">
                  <p> Date : <span><?= $fetch_messages['date']; ?></span> </p>
                  <p> Name : <span><?= $fetch_messages['name']; ?></span> </p>
                  <p> Number : <span><?= $fetch_messages['number']; ?></span> </p>
                  <p> Email : <span><?= $fetch_messages['email']; ?></span> </p>
                  <p> Message :
                     <br> <textarea><?= $fetch_messages['message']; ?></textarea>
                  </p>

                  <div class="flex-btn">
                     <a href="messages.php?id=<?= $fetch_messages['id']; ?>" name="id" class="delete-btn<?= ($fetch_messages['status'] == "Unread") ? '' : 'disabled'; ?>">done</a>
                  </div>

               </div>

         <?php
            }
         } else {
            echo '<p class="empty">no messages</p>';
         }
         ?>



      </div>

   </section>

   <!-- messages section ends -->









   <!-- custom js file link  -->
   <script src="../js/admin_script.js"></script>

</body>

</html>