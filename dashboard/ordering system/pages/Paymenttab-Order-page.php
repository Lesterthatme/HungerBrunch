<?php
    require '../../../components/dbcon.php';
    require '../Function/php/function.php';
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
    <link rel="stylesheet" href="../Assets/CSS/Payment-ordering.css">
    <link rel="stylesheet" href="../Assets/CSS/Paymenttab-responsive.css">

    
</head>
<body>
    <div class="header">
        <div class="header1">
            <a href="Ordering-page.php">Back to Ordering</a>
            <img src="../Assets/Images/logo/logo.png" width="120px">
            <h1>Hunger's Brunch</h1>
        </div>
        <div class="header2">
            <div id="time"></div>
        </div>
    </div>

    <div class="main">
        <div class="main1">
            <fieldset>
                <legend>Summary of Orders</legend>
                <table >
                            <tr>
                                <th align="left" style="width:33%; font-size: clamp(1rem, 2vw, 2rem);">Product</th>
                                <th align="center" style="font-size: clamp(1rem, 2vw, 3rem);"><i class="fa-solid fa-hashtag"></i></th>
                                <th style="width:5%;"></th>
                                <th align="center" style="font-size: clamp(1rem, 2vw, 3rem);">Price</th>
                                <th style="width:5%;"></th>
                                <th align="center" style="font-size: clamp(1rem, 2vw, 3rem); width: 20%">Sum</th>
                                <th align="center" style="width: 17%;" >    </th>
                            </tr>
                            <?php
                            $query = "SELECT * FROM summaryoforders";
                            $query_result = mysqli_query($conn, $query);
                            if(mysqli_num_rows($query_result)>0){
                                foreach($query_result as $result){
                            ?>
                            <tr>
                                <td align="left"><?= $result['productName']?></td>
                                <td align="center"><?= $result['quantityProduct']?></td>
                                <td align="center">x</td>
                                <td align="center"><?= $result['pRice']?></td>
                                <td align="center">=</td>
                                <td align="center">
                                    <?= $result['sum']?>
                                </td>
                                <td align="center">
                                    <div class="pinipindot-na-action">
                                        <form action="../Function/php/function.php" method="POST">
                                            <button value="<?= $result['productName']; ?>"  type="submit" name="delete-by-id-soO"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php
                                }
                            }
                            else{
                            ?>
                            <tr>
                                <td colspan="7">
                                    <p class="noplaceorder" style="display: flex; justify-content: center;">No Place Order</p>
                                </td>
                            </tr>
                            
                            <?php
                            }
                            ?>
                        </table>
            </fieldset>
            <div class="main1-sum">
                <div class="section1">
                <?php
                                $query = "SELECT SUM(sUm) AS total_amount FROM summaryoforders";
                                $result = mysqli_query($conn, $query);
                                $row = mysqli_fetch_assoc($result);
                                $totalAmount = $row['total_amount'];
                                $voucherTot = 0;
                                $vouchercode = '';
                                
                                if(isset($_POST['checkVoucher'])){ //eto na yung need ikabit yung voucher
                                    $voucher = mysqli_real_escape_string($conn, $_POST['vouCher']);
                                    global $vouchercode;
                                    if($voucher != ''){
                                        $query1 = "SELECT * FROM coupons WHERE coupCode = '$voucher'";
                                        $result1 = mysqli_query($conn, $query1);
                                        $temp1 = mysqli_fetch_assoc($result1);

                                        if(mysqli_num_rows( $result1)>0){
                                            if($voucher == $temp1['coupCode'] && $temp1['coupOrigQuantity'] != 0 ){
                                                if($temp1['coupStartingDate'] <= $datetoday && $temp1['coupExpirationDate'] >= $datetoday){
                                                    voucherss(intval($temp1['coupPercent']));
                                                    $vouchercode = $voucher;
                                                }
                                                else{
                                                    voucherss(0);
                                                    $vouchercode = 'out of order';
                                                }
                                            }
                                            else{
                                                voucherss(0);
                                                $vouchercode = 'out of order';
                                            }
                                        }
                                        else{
                                            voucherss(0);
                                            $vouchercode = 'out of order';
                                        }
                                        
                                    }
                                    else{
                                        voucherss(0);
                                        $vouchercode = 'out of order';
                                    }
                                    
                                }

                                if($totalAmount == 0){
                                    $totalAmount = 0;
                                }

                                function voucherss($value){
                                    global  $voucherTot;
                                    $voucherTot += $value;
                                }

                                
                    ?>
                    <p><del>Discount:</del></p>
                    <input type="text" value="<?= $voucherTot ?> %" readonly>

                </div>

                <div class="section3">
                    <p>The total is:</p>
                    
                    <input type="text" readonly value="Php <?=  ($totalAmount - ($totalAmount *  ($voucherTot/100)))?>.00">

                </div>

                <div class="section4">
                    <p>The original Price: <del>Php <?=$totalAmount?></del></p>
                </div>
                
            </div>
        </div>
        
        <div class="main2">

            <fieldset>
                <legend>Customer's Information</legend>
                <form action="" method="POST">  
                    <div class="voucherSec">
                        <label for="vouCher">Voucher</label>
                        <input type="text" id="vouCher" name="vouCher" placeholder="Use voucher first ! ! !">
                        <button type="submit" name="checkVoucher">Use</button> 
                        
                    </div>
                </form>
                <form action="../Function/php/function.php" method="POST">
                    <div class="modepay">
                        <label for="modePayment">Mode of Payment</label>
                        <div class="modepay1">
                            <div class="modesec1">
                                <div class="modepay2">
                                    <input type="radio" name="cusModepayment" value="cash" id="cashs" required>
                                    <label for="cashs" style="padding-right: 20px;">Cash</label>
                                
                                    <input type="radio" name="cusModepayment" value="gcash" id="gcashs" required>
                                    <label for="gcashs">G-cash</label>
                                </div>
                            </div>
                            <div class="modesec2">
                                <div class="modepay3">
                                    <input type="radio" name="cusModepayment" value="Credit Card" id="ccard" required>
                                    <label for="ccard" style="padding-right: 20px;">Credit Card</label>
                                
                                    <input type="radio" name="cusModepayment" value="Debit Card" id="dcard" required>
                                    <label for="dcard">Debit Card</label>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>

                    <div class="otherOpt">
                        <input type="radio" name="cusOption" id="walk" onclick="toggleMenu(2)" value="Dine-in" required>
                        <label for="walk">Dine-in</label>
                        <input type="radio" name="cusOption" onclick="toggleMenu(1)" id="deliver" value="Take-out" required>
                        <label for="deliver">Take-out</label>
                    </div>
                    <div class="cdeliver" id="cdeliver">
                        <div class="contactAdd">
                            <input type="text" name="cusAddress"  placeholder="Address" >
                            <input type="text" class="CusName" name="cusNameers" placeholder="Name">   
                            <input type="number" name="cusNumber"  placeholder="Contact Number">  
                            <input type="text" name="cusLandmark"  placeholder="Land Mark">  
                            <input type="number" name="deliveryFee"  placeholder="Delivery Fee"> 
                            <label for="voucherCode">Discount Code:</label>
                            <input type="text" value="<?=$vouchercode?>" name="discountCode" readonly id="voucherCode">

                            <div class="hiders" style="display: none;">
                                <?php
                                if($voucherTot == 0){
                                ?>
                                    <input type="number" name="discountsumers" readonly value="<?=  $totalAmount?>">
                                    <input type="number" name="sumers" readonly value="<?=  $totalAmount?>">
                                <?php
                                }
                                else{
                                ?>
                                    <input type="number" name="discountsumers" readonly value="<?=  ($totalAmount - ($totalAmount *  ($voucherTot/100)))?>">
                                    <input type="number" name="sumers" readonly value="<?=  $totalAmount?>">
                                <?php
                                }
                                ?>
                                
                            </div>
                        </div>         
                                
                    </div>

                    <div class="ccdeliver" id="ccdeliver">
                    
                        <div class="contactAdds">
                            <input type="text" class="CusNames"  name="cusNameers1" placeholder="Name">
                            <br>
                            <label for="voucherCode">Discount Code:</label>
                            <input type="text" value="<?=$vouchercode?>" name="voucherUse" readonly id="voucherCode"> 
                        </div>         
                                
                    </div>

                    <div class="endbutton">
                        <button type="submit" name="voidOrders">Void Orders</button>
                        <button type="submit" name="ordersuccessful" class="finalhuhuh" >Print Receipt</button>
                        
                    </div>

                </form>

            </fieldset>
        </div>

    </div>

    

    
</body>
</html>

<script>
        let cdeliver = document.getElementById("cdeliver");
        let ccdeliver = document.getElementById("ccdeliver");
    
        function toggleMenu(value) {
            if(value == 1)
            {
                cdeliver.classList.toggle("open-cdeliver");
                ccdeliver.classList.remove("open-ccdeliver");
            }
            else{
                ccdeliver.classList.toggle("open-ccdeliver");
                cdeliver.classList.remove("open-cdeliver");
            }
            
            
        }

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