<?php
require '../../../components/dbcon.php';
require '../Function/php/function.php';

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordering page</title>
    <link rel="shortcut icon" type="x-icon" href="../Assets/Images/logo/logo.png" />
    <!-- link for font-awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- link for CSS -->
    <link rel="stylesheet" href="../Assets/CSS/Pending-orders.css">
    <link rel="stylesheet" href="../Assets/CSS/Pending-responsive.css">

    
</head>
<body>

    <div class="header">
        <div class="header1">
            <a href="Createorder-Ordering-page.php">Back to Start Ordering</a>
            <img src="../Assets/Images/logo/logo.png" width="120px">
            <h1>Hunger's Brunch</h1>
        </div>
        <div class="header2">
            <div id="time"></div>
        </div>
    </div>

    <div class="outerngmain">
    <div class="main">
        <div class="grid-container">
            <!-- i while loop -->
            <?php
                $query = "SELECT * FROM summaryofsalesfullinfo WHERE sTatus = 'Pending'";
                $result = mysqli_query($conn, $query);
                
                if(mysqli_num_rows($result)>0){
                    foreach($result as $temp){

                $tempgroupid = $temp['groupID'];
            ?>
            <div class="grid-items">
                <div class="p1">
                    <p > Receipt Number :  </p>
                    <p> <?= $temp['receiptNumber'] ?></p>
                </div>
                
                <br>
                <hr>
                <div class="p2">
                    <p> Name :  </p>
                    <p> <?= $temp['cusName'] ?></p>
                </div>
                
                
                <br>
                    
                    <table>
                    <tr>
                        <th align="left" style="font-size: 25px; font-weight:600;">Product Name</th>
                        <th align="center" style="font-size: 25px; font-weight:600;">Quantity</th>
                    </tr>
                    <?php
                        $query1 = "SELECT * FROM summaryofsales WHERE groupID = $tempgroupid ";
                        $result1 = mysqli_query($conn, $query1);
                        if(mysqli_num_rows($result1)>0){
                            foreach($result1 as $ordernipate){
                    ?>
                        <tr>
                            <td style="font-size: 20px;"><?= $ordernipate['productName']?></td>
                            <td align="center" style="font-size: 20px;"><?= $ordernipate['quantityProduct']?></td>
                        </tr>

                    <?php
                            }
                        }
                    ?>
                    </table>
                        <br>
                <div class="buttonsapending">
                    <form action="../Function/php/function.php" method="POST">
                        <!-- yung sa status, naka button -->
                        <button name="Order-completed-pendingorders" value="<?= $temp['receiptNumber']?>">order completed</button>
                    </form>
                </div>

            </div>
            <?php
                    }
                }
                else{
            ?>
            <div class="completo">
                <p ><mark  style="font-size: 90px; color: black; text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5); font-weight:700; background-color:aliceblue;"> all orders are completed.</p>
            </div>
                
            <?php
                }

            ?>
            
            
        </div>
    </div>
    </div>

    <script>

        function displayDateTime() {
            var currentDate = new Date();
            var dateTimeString = "Date: " + currentDate.toLocaleString();
            document.getElementById("time").innerText = dateTimeString;
        }

        // Call the function once the page loads to display the initial date and time
        window.onload = function() {
        displayDateTime();
        // Update the time every second
        setInterval(displayDateTime, 1000);
        };
    </script>

    
</body>
</html>