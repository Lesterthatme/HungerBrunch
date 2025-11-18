<?php
require '../../../components/dbcon.php';
require '../Function/php/FunctionPhp-Ordering-page.php';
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
    <title>Ordering System</title>
    <link rel="shortcut icon" type="x-icon" href="../Assets/Images/logo/logo.png" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- link for js -->
    <script src="../Function/js/Ordering-page.js"></script>

    <!-- link for css -->
    <link rel="stylesheet" href="../Assets/CSS/Ordering-page.css">
    <link rel="stylesheet" href="../Assets/CSS/Ordering-responsiveness.css">


</head>

<body>
    <div id="fixed">
        <header>
            <div class="container">
                <div class="logos">
                    <div class="logo-1">
                        <img src="../Assets/Images/logo/logo.png" alt="logo" width="150px">
                    </div>
                    <div class="logo-2">
                        <a href="../../other pages/dashboard.php" style="text-decoration: none;">
                            <h1>Hunger's Brunch</h1>
                        </a>
                    </div>
                </div>
                <div class="order-tab">
                    <div class="order-tab1">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <div class="order-tab2">
                        <button> Orders </button>
                        <?php
                        $query = "SELECT SUM(quantityProduct) AS total_amount FROM summaryoforders";
                        $result = mysqli_query($conn, $query);
                        $row = mysqli_fetch_assoc($result);
                        $totalorders = $row['total_amount'];

                        if ($totalorders != 0) {
                        } else {
                            $totalorders = 0;
                        }
                        ?>
                        <input type="number" readonly value="<?= $totalorders ?>">
                        <!-- kulang pa para madagdagan yung orders-->
                    </div>
                </div>
            </div>
        </header>
        <!-- -----------Navigation--------- -->
        <div class="navigation">
            <div class="navigation-section1">
                <p>Products</p>
            </div>

            <div class="navigation-section2">
                <ul>
                    <li onclick="opentabes('pizza-tab')"><a href="#-pizza">Scroll</a></li>
                    <li>
                        <a href="Ordering-page.php?price=min">Min. Price</a>
                    </li>
                    <li>
                        <a href="Ordering-page.php?price=max">Max. Price</a>
                    </li>
                    <li onclick="opentabes('pizza-tab')"><a href="Ordering-page.php?price=default">Default</a></li>
                </ul>
            </div>

        </div>
        <div id="padding-content">
            <hr>
            <div class="navigation2">
                <div class="navigation2-section1">
                    <ul>
                        <li class="tab-links active-link" onclick="opentab('pizza-tab'); opentab2();"><a href="#-pizza">Pizza</a></li>
                        <li class="tab-links" onclick="opentab('otherdishes-tab'); opentab2();"><a href="#-otherdishes">Other Dishes</a></li>
                        <li class="tab-links" onclick="opentab('drinks-tab'); opentab2();"><a href="#-drinks">Drinks</a></li>
                        <li class="tab-links" onclick="opentab('addons-tab'); opentab2();"><a href="#-addons">Add ons</a></li>
                    </ul>
                </div>
                <div class="navigation2-section2">
                    <ul>
                        <li class="fist-li">
                            <label for="find">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </label>

                            <input type="search" id="find" class="find" name="find" placeholder="Seach Products" onkeyup="search()" onclick="opentab('pizza-tab')" value="">
                        </li>
                        <li onclick="valuewers(1)"><i class="fa-solid fa-pizza-slice"></i></li>
                        <li onclick="valuewers(2)"><i class="fa-solid fa-bowl-food"></i></li>
                        <li onclick="valuewers(3)"><i class="fa-solid fa-mug-saucer"></i></li>
                        <li onclick="valuewers(4)"><i class="fa-solid fa-bowl-rice"></i></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- -----------body--------- -->
        <div id="body-main">
            <div class="body-section1">
                <?php
                if (isset($_GET['price'])) {
                    $presyoFreh = mysqli_real_escape_string($conn, $_GET['price']);

                    switch ($presyoFreh) {
                        case 'min':
                ?>
                            <div class="tab-contents active-tab" id="pizza-tab">
                                <div class="boxproperty boxie1">

                                    <div class="Menu Pizzabox4" onclick="pinindot(4)" id="-pizza">
                                        <div class="Pizzabox4-picture"></div>
                                        <div class="Pizzabox4-description">
                                            <h2>Sausage Sensation Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 290</h3>
                                            <p>A bold flavor punch with savory sausage</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox6" onclick="pinindot(6)">
                                        <div class="Pizzabox6-picture"></div>
                                        <div class="Pizzabox6-description">
                                            <h2>Fresh Garden Medley Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 310</h3>
                                            <p> harmonize atop a bed of melted cheese and tangy tomato sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox1" onclick="pinindot(1)">
                                        <div class="Pizzabox1-picture"></div>
                                        <div class="Pizzabox1-description">
                                            <h2>Margherita Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 320</h3>
                                            <p>Made with fresh harvested tomatoes</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox2" onclick="pinindot(2)">
                                        <div class="Pizzabox2-picture"></div>
                                        <div class="Pizzabox2-description">
                                            <h2>Mushroom Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 340</h3>
                                            <p>Offers a rich umami taste with earthy undertones</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox5" onclick="pinindot(5)">
                                        <div class="Pizzabox5-picture"></div>
                                        <div class="Pizzabox5-description">
                                            <h2>Mediterranean Delight Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 360</h3>
                                            <p>Savor the taste of the Mediterranean with every mouthwatering bite of this delectable creation</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox3" onclick="pinindot(3)">
                                        <div class="Pizzabox3-picture"></div>
                                        <div class="Pizzabox3-description">
                                            <h2>Italian Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 390</h3>
                                            <p>A timeless delight that encapsulates the artistry and tradition of Italian cuisine</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox7" onclick="pinindot(7)">
                                        <div class="Pizzabox7-picture"></div>
                                        <div class="Pizzabox7-description">
                                            <h2>Mekus mekus Pizza</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox8" onclick="pinindot(8)">
                                        <div class="Pizzabox8-picture"></div>
                                        <div class="Pizzabox8-description">
                                            <h2>Mekus mekus Pizza</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox9" onclick="pinindot(9)">
                                        <div class="Pizzabox9-picture"></div>
                                        <div class="Pizzabox9-description">
                                            <h2>Mekus mekus Pizza</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-contents" id="otherdishes-tab">
                                <div class="boxproperty boxie2">
                                    <!-- <h1 class="title" id="-otherdishes">All about chicken:</h1> -->
                                    <div class="Menu Otherdishes-Fries2" onclick="pinindot(17)" id="-otherdishes">
                                        <div class="Otherdishes-Fries2-picture"></div>
                                        <div class="Otherdishes-Fries2-description">
                                            <h2>Original Flavor Fries</h2>
                                            <h3 style="color: green; font-weight:600">PHP 50</h3>
                                            <p>Our signature fries</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries1" onclick="pinindot(16)">
                                        <div class="Otherdishes-Fries1-picture"></div>
                                        <div class="Otherdishes-Fries1-description">
                                            <h2>French Fries</h2>
                                            <h3 style="color: green; font-weight:600">PHP 60</h3>
                                            <p>Golden and crispy, served with your choice of dipping sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta2" onclick="pinindot(23)">
                                        <div class="Otherdishes-Pasta2-picture"></div>
                                        <div class="Otherdishes-Pasta2-description">
                                            <h2>Italian Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>Embodies comfort and tradition, delighting palates worldwide with its irresistible taste and timeless appeal</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken2" onclick="pinindot(11)">
                                        <div class="Otherdishes-chicken2-picture"></div>
                                        <div class="Otherdishes-chicken2-description">
                                            <h2>Chicken Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>Crispy, bite-sized chicken perfect for dipping</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken1" id="-otherdishes" onclick="pinindot(10)">
                                        <div class="Otherdishes-chicken1-picture"></div>
                                        <div class="Otherdishes-chicken1-description">
                                            <h2>Crispy Fried Chicken</h2>
                                            <h3 style="color: green; font-weight:600">PHP 120</h3>
                                            <p>Buttermilk-brined, seasoned, and fried to a golden crunch.</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta1" onclick="pinindot(22)">
                                        <div class="Otherdishes-Pasta1-picture"></div>
                                        <div class="Otherdishes-Pasta1-description">
                                            <h2>Carbonara</h2>
                                            <h3 style="color: green; font-weight:600">PHP 120</h3>
                                            <p>Classic Italian pasta with a creamy egg and cheese sauce</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-contents" id="drinks-tab">
                                <div class="boxproperty boxie3">

                                    <div class="Menu Drinksbox4" onclick="pinindot(31)" id="-drinks">
                                        <div class="Drinksbox4-picture"></div>
                                        <div class="Drinksbox4-description">
                                            <h2>Water</h2>
                                            <h3 style="color: green; font-weight:600">Free</h3>
                                            <p></p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox1" id="-drinks" onclick="pinindot(28)">
                                        <div class="Drinksbox1-picture"></div>
                                        <div class="Drinksbox1-description">
                                            <h2>Coke</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>one of the world's most recognizable carbonated beverages</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox5" onclick="pinindot(32)">
                                        <div class="Drinksbox5-picture"></div>
                                        <div class="Drinksbox5-description">
                                            <h2>Ice Tea</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>A refreshing blend of brewed tea</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox3" onclick="pinindot(30)">
                                        <div class="Drinksbox3-picture"></div>
                                        <div class="Drinksbox3-description">
                                            <h2>Orange Juice</h2>
                                            <h3 style="color: green; font-weight:600">PHP 40</h3>
                                            <p>Freshly pick from farm to restaurant</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox2" onclick="pinindot(29)">
                                        <div class="Drinksbox2-picture"></div>
                                        <div class="Drinksbox2-description">
                                            <h2>Coke Float</h2>
                                            <h3 style="color: green; font-weight:600">php 50</h3>
                                            <p>Refreshing carbonated drinks with delicious ice cream on top</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox6" onclick="pinindot(33)">
                                        <div class="Drinksbox6-picture"></div>
                                        <div class="Drinksbox6-description">
                                            <h2>Cold Coffee</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p> A smooth and invigorating beverage crafted by chilling freshly brewed coffee</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-contents" id="addons-tab">
                                <div class="boxproperty boxie4">

                                    <div class="Menu Addonsbox4" onclick="pinindot(37)">
                                        <div class="Addonsbox4-picture"></div>
                                        <div class="Addonsbox4-description">
                                            <h2>Plain Rice</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox1" id="-addons" onclick="pinindot(34)">
                                        <div class="Addonsbox1-picture"></div>
                                        <div class="Addonsbox1-description">
                                            <h2>Mashed Potato</h2>
                                            <h3 style="color: green; font-weight:600">PHP 60</h3>
                                            <p>Creamy, buttery, and perfectly seasoned</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox2" onclick="pinindot(35)">
                                        <div class="Addonsbox2-picture"></div>
                                        <div class="Addonsbox2-description">
                                            <h2>Mushroom Soup</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p>A creamy soup with tender mushrooms and subtle herbs</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox3" onclick="pinindot(36)">
                                        <div class="Addonsbox3-picture"></div>
                                        <div class="Addonsbox3-description">
                                            <h2>Caesar Salad</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p>Crisp salad with creamy dressing and garlicky croutons</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox5" onclick="pinindot(38)">
                                        <div class="Addonsbox5-picture"></div>
                                        <div class="Addonsbox5-description">
                                            <h2>Bacon-Wrapped Dates</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>A delicious appetizer made by stuffing Medjool dates with creamy cheese</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox6" onclick="pinindot(39)">
                                        <div class="Addonsbox6-picture"></div>
                                        <div class="Addonsbox6-description">
                                            <h2>Chessy hot Corn</h2>
                                            <h3 style="color: green; font-weight:600">PHP 125</h3>
                                            <p>A popular party appetizer that combines the flavors of corn, cheese, and various spices</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                            break;
                        case 'max':
                        ?>
                            <div class="tab-contents active-tab" id="pizza-tab">
                                <div class="boxproperty boxie1">

                                    <div class="Menu Pizzabox3" onclick="pinindot(3)" id="-pizza">
                                        <div class="Pizzabox3-picture"></div>
                                        <div class="Pizzabox3-description">
                                            <h2>Italian Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 390</h3>
                                            <p>A timeless delight that encapsulates the artistry and tradition of Italian cuisine</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox5" onclick="pinindot(5)">
                                        <div class="Pizzabox5-picture"></div>
                                        <div class="Pizzabox5-description">
                                            <h2>Mediterranean Delight Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 360</h3>
                                            <p>Savor the taste of the Mediterranean with every mouthwatering bite of this delectable creation</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox2" onclick="pinindot(2)">
                                        <div class="Pizzabox2-picture"></div>
                                        <div class="Pizzabox2-description">
                                            <h2>Mushroom Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 340</h3>
                                            <p>Offers a rich umami taste with earthy undertones</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox1" id="-pizza" onclick="pinindot(1)">
                                        <div class="Pizzabox1-picture"></div>
                                        <div class="Pizzabox1-description">
                                            <h2>Margherita Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 320</h3>
                                            <p>Made with fresh harvested tomatoes</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox6" onclick="pinindot(6)">
                                        <div class="Pizzabox6-picture"></div>
                                        <div class="Pizzabox6-description">
                                            <h2>Fresh Garden Medley Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 310</h3>
                                            <p> harmonize atop a bed of melted cheese and tangy tomato sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox4" onclick="pinindot(4)">
                                        <div class="Pizzabox4-picture"></div>
                                        <div class="Pizzabox4-description">
                                            <h2>Sausage Sensation Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 290</h3>
                                            <p>A bold flavor punch with savory sausage</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-contents" id="otherdishes-tab">
                                <div class="boxproperty boxie2">

                                    <div class="Menu Otherdishes-Pasta1" onclick="pinindot(22)">
                                        <div class="Otherdishes-Pasta1-picture"></div>
                                        <div class="Otherdishes-Pasta1-description">
                                            <h2>Carbonara</h2>
                                            <h3 style="color: green; font-weight:600">PHP 120</h3>
                                            <p>Classic Italian pasta with a creamy egg and cheese sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken1" id="-otherdishes" onclick="pinindot(10)">
                                        <div class="Otherdishes-chicken1-picture"></div>
                                        <div class="Otherdishes-chicken1-description">
                                            <h2>Crispy Fried Chicken</h2>
                                            <h3 style="color: green; font-weight:600">PHP 120</h3>
                                            <p>Buttermilk-brined, seasoned, and fried to a golden crunch.</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken2" onclick="pinindot(11)">
                                        <div class="Otherdishes-chicken2-picture"></div>
                                        <div class="Otherdishes-chicken2-description">
                                            <h2>Chicken Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>Crispy, bite-sized chicken perfect for dipping</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta2" onclick="pinindot(23)">
                                        <div class="Otherdishes-Pasta2-picture"></div>
                                        <div class="Otherdishes-Pasta2-description">
                                            <h2>Italian Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>Embodies comfort and tradition, delighting palates worldwide with its irresistible taste and timeless appeal</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries1" onclick="pinindot(16)">
                                        <div class="Otherdishes-Fries1-picture"></div>
                                        <div class="Otherdishes-Fries1-description">
                                            <h2>French Fries</h2>
                                            <h3 style="color: green; font-weight:600">PHP 60</h3>
                                            <p>Golden and crispy, served with your choice of dipping sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries2" onclick="pinindot(17)">
                                        <div class="Otherdishes-Fries2-picture"></div>
                                        <div class="Otherdishes-Fries2-description">
                                            <h2>Original Flavor Fries</h2>
                                            <h3 style="color: green; font-weight:600">PHP 50</h3>
                                            <p>Our signature fries</p>
                                        </div>
                                    </div>
                                    <!-- <h1 class="title" id="-otherdishes">All about chicken:</h1> -->

                                </div>
                            </div>

                            <div class="tab-contents" id="drinks-tab">
                                <div class="boxproperty boxie3">

                                    <div class="Menu Drinksbox6" onclick="pinindot(33)" id="-drinks">
                                        <div class="Drinksbox6-picture"></div>
                                        <div class="Drinksbox6-description">
                                            <h2>Cold Coffee</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p> A smooth and invigorating beverage crafted by chilling freshly brewed coffee</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox2" onclick="pinindot(29)">
                                        <div class="Drinksbox2-picture"></div>
                                        <div class="Drinksbox2-description">
                                            <h2>Coke Float</h2>
                                            <h3 style="color: green; font-weight:600">php 50</h3>
                                            <p>Refreshing carbonated drinks with delicious ice cream on top</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox3" onclick="pinindot(30)">
                                        <div class="Drinksbox3-picture"></div>
                                        <div class="Drinksbox3-description">
                                            <h2>Orange Juice</h2>
                                            <h3 style="color: green; font-weight:600">PHP 40</h3>
                                            <p>Freshly pick from farm to restaurant</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox5" onclick="pinindot(32)">
                                        <div class="Drinksbox5-picture"></div>
                                        <div class="Drinksbox5-description">
                                            <h2>Ice Tea</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>A refreshing blend of brewed tea</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox1" id="-drinks" onclick="pinindot(28)">
                                        <div class="Drinksbox1-picture"></div>
                                        <div class="Drinksbox1-description">
                                            <h2>Coke</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>one of the world's most recognizable carbonated beverages</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox4" onclick="pinindot(31)">
                                        <div class="Drinksbox4-picture"></div>
                                        <div class="Drinksbox4-description">
                                            <h2>Water</h2>
                                            <h3 style="color: green; font-weight:600">Free</h3>
                                            <p></p>
                                        </div>
                                    </div>
                                    <!-- ----------------- -->

                                </div>
                            </div>

                            <div class="tab-contents" id="addons-tab">
                                <div class="boxproperty boxie4">

                                    <div class="Menu Addonsbox6" onclick="pinindot(39)" id="-addons">
                                        <div class="Addonsbox6-picture"></div>
                                        <div class="Addonsbox6-description">
                                            <h2>Chessy hot Corn</h2>
                                            <h3 style="color: green; font-weight:600">PHP 125</h3>
                                            <p>A popular party appetizer that combines the flavors of corn, cheese, and various spices</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox5" onclick="pinindot(38)">
                                        <div class="Addonsbox5-picture"></div>
                                        <div class="Addonsbox5-description">
                                            <h2>Bacon-Wrapped Dates</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>A delicious appetizer made by stuffing Medjool dates with creamy cheese</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox3" onclick="pinindot(36)">
                                        <div class="Addonsbox3-picture"></div>
                                        <div class="Addonsbox3-description">
                                            <h2>Caesar Salad</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p>Crisp salad with creamy dressing and garlicky croutons</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox2" onclick="pinindot(35)">
                                        <div class="Addonsbox2-picture"></div>
                                        <div class="Addonsbox2-description">
                                            <h2>Mushroom Soup</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p>A creamy soup with tender mushrooms and subtle herbs</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox1" id="-addons" onclick="pinindot(34)">
                                        <div class="Addonsbox1-picture"></div>
                                        <div class="Addonsbox1-description">
                                            <h2>Mashed Potato</h2>
                                            <h3 style="color: green; font-weight:600">PHP 60</h3>
                                            <p>Creamy, buttery, and perfectly seasoned</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox4" onclick="pinindot(37)">
                                        <div class="Addonsbox4-picture"></div>
                                        <div class="Addonsbox4-description">
                                            <h2>Plain Rice</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>
                                    <!-- ----------------- -->

                                </div>
                            </div>
                        <?php
                            break;

                        default:
                        ?>
                            <div class="tab-contents active-tab" id="pizza-tab">
                                <div class="boxproperty boxie1">

                                    <div class="Menu Pizzabox1" id="-pizza" onclick="pinindot(1)">
                                        <div class="Pizzabox1-picture"></div>
                                        <div class="Pizzabox1-description">
                                            <h2>Margherita Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 320</h3>
                                            <p>Made with fresh harvested tomatoes</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox2" onclick="pinindot(2)">
                                        <div class="Pizzabox2-picture"></div>
                                        <div class="Pizzabox2-description">
                                            <h2>Mushroom Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 340</h3>
                                            <p>Offers a rich umami taste with earthy undertones</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox3" onclick="pinindot(3)">
                                        <div class="Pizzabox3-picture"></div>
                                        <div class="Pizzabox3-description">
                                            <h2>Italian Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 390</h3>
                                            <p>A timeless delight that encapsulates the artistry and tradition of Italian cuisine</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox4" onclick="pinindot(4)">
                                        <div class="Pizzabox4-picture"></div>
                                        <div class="Pizzabox4-description">
                                            <h2>Sausage Sensation Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 290</h3>
                                            <p>A bold flavor punch with savory sausage</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox5" onclick="pinindot(5)">
                                        <div class="Pizzabox5-picture"></div>
                                        <div class="Pizzabox5-description">
                                            <h2>Mediterranean Delight Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 360</h3>
                                            <p>Savor the taste of the Mediterranean with every mouthwatering bite of this delectable creation</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox6" onclick="pinindot(6)">
                                        <div class="Pizzabox6-picture"></div>
                                        <div class="Pizzabox6-description">
                                            <h2>Fresh Garden Medley Pizza</h2>
                                            <h3 style="color: green; font-weight:600">Php 310</h3>
                                            <p> harmonize atop a bed of melted cheese and tangy tomato sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox7" onclick="pinindot(7)">
                                        <div class="Pizzabox7-picture"></div>
                                        <div class="Pizzabox7-description">
                                            <h2>Mekus mekus Pizza</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox8" onclick="pinindot(8)">
                                        <div class="Pizzabox8-picture"></div>
                                        <div class="Pizzabox8-description">
                                            <h2>Mekus mekus Pizza</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Pizzabox9" onclick="pinindot(9)">
                                        <div class="Pizzabox9-picture"></div>
                                        <div class="Pizzabox9-description">
                                            <h2>Mekus mekus Pizza</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-contents" id="otherdishes-tab">
                                <div class="boxproperty boxie2">
                                    <!-- <h1 class="title" id="-otherdishes">All about chicken:</h1> -->

                                    <div class="Menu Otherdishes-chicken1" id="-otherdishes" onclick="pinindot(10)">
                                        <div class="Otherdishes-chicken1-picture"></div>
                                        <div class="Otherdishes-chicken1-description">
                                            <h2>Crispy Fried Chicken</h2>
                                            <h3 style="color: green; font-weight:600">PHP 120</h3>
                                            <p>Buttermilk-brined, seasoned, and fried to a golden crunch.</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken2" onclick="pinindot(11)">
                                        <div class="Otherdishes-chicken2-picture"></div>
                                        <div class="Otherdishes-chicken2-description">
                                            <h2>Chicken Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>Crispy, bite-sized chicken perfect for dipping</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken3" onclick="pinindot(12)">
                                        <div class="Otherdishes-chicken3-picture"></div>
                                        <div class="Otherdishes-chicken3-description">
                                            <h2>Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken4" onclick="pinindot(13)">
                                        <div class="Otherdishes-chicken4-picture"></div>
                                        <div class="Otherdishes-chicken4-description">
                                            <h2>Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken5" onclick="pinindot(14)">
                                        <div class="Otherdishes-chicken5-picture"></div>
                                        <div class="Otherdishes-chicken5-description">
                                            <h2>Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-chicken6" onclick="pinindot(15)">
                                        <div class="Otherdishes-chicken6-picture"></div>
                                        <div class="Otherdishes-chicken6-description">
                                            <h2>Nuggets</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <!-- <h1 class="title">All about Fries:</h1> -->
                                    <div class="Menu Otherdishes-Fries1" onclick="pinindot(16)">
                                        <div class="Otherdishes-Fries1-picture"></div>
                                        <div class="Otherdishes-Fries1-description">
                                            <h2>French Fries</h2>
                                            <h3 style="color: green; font-weight:600">PHP 60</h3>
                                            <p>Golden and crispy, served with your choice of dipping sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries2" onclick="pinindot(17)">
                                        <div class="Otherdishes-Fries2-picture"></div>
                                        <div class="Otherdishes-Fries2-description">
                                            <h2>Original Flavor Fries</h2>
                                            <h3 style="color: green; font-weight:600">PHP 50</h3>
                                            <p>Our signature fries</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries3" onclick="pinindot(18)">
                                        <div class="Otherdishes-Fries3-picture"></div>
                                        <div class="Otherdishes-Fries3-description">
                                            <h2>Mekus mekus Fries</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries4" onclick="pinindot(19)">
                                        <div class="Otherdishes-Fries4-picture"></div>
                                        <div class="Otherdishes-Fries4-description">
                                            <h2>Mekus mekus Fries</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries5" onclick="pinindot(20)">
                                        <div class="Otherdishes-Fries5-picture"></div>
                                        <div class="Otherdishes-Fries5-description">
                                            <h2>Mekus mekus Fries</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Fries6" onclick="pinindot(21)">
                                        <div class="Otherdishes-Fries6-picture"></div>
                                        <div class="Otherdishes-Fries6-description">
                                            <h2>Mekus mekus Fries</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <!-- <h1 class="title">All about Pasta:</h1> -->
                                    <div class="Menu Otherdishes-Pasta1" onclick="pinindot(22)">
                                        <div class="Otherdishes-Pasta1-picture"></div>
                                        <div class="Otherdishes-Pasta1-description">
                                            <h2>Carbonara</h2>
                                            <h3 style="color: green; font-weight:600">PHP 120</h3>
                                            <p>Classic Italian pasta with a creamy egg and cheese sauce</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta2" onclick="pinindot(23)">
                                        <div class="Otherdishes-Pasta2-picture"></div>
                                        <div class="Otherdishes-Pasta2-description">
                                            <h2>Italian Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>Embodies comfort and tradition, delighting palates worldwide with its irresistible taste and timeless appeal</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta3" onclick="pinindot(24)">
                                        <div class="Otherdishes-Pasta3-picture"></div>
                                        <div class="Otherdishes-Pasta3-description">
                                            <h2>Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta4" onclick="pinindot(25)">
                                        <div class="Otherdishes-Pasta4-picture"></div>
                                        <div class="Otherdishes-Pasta4-description">
                                            <h2>Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta5" onclick="pinindot(26)">
                                        <div class="Otherdishes-Pasta5-picture"></div>
                                        <div class="Otherdishes-Pasta5-description">
                                            <h2>Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Otherdishes-Pasta6" onclick="pinindot(27)">
                                        <div class="Otherdishes-Pasta6-picture"></div>
                                        <div class="Otherdishes-Pasta6-description">
                                            <h2>Spaghetti</h2>
                                            <h3 style="color: green; font-weight:600">$10.00</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-contents" id="drinks-tab">
                                <div class="boxproperty boxie3">
                                    <div class="Menu Drinksbox1" id="-drinks" onclick="pinindot(28)">
                                        <div class="Drinksbox1-picture"></div>
                                        <div class="Drinksbox1-description">
                                            <h2>Coke</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>one of the world's most recognizable carbonated beverages</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox2" onclick="pinindot(29)">
                                        <div class="Drinksbox2-picture"></div>
                                        <div class="Drinksbox2-description">
                                            <h2>Coke Float</h2>
                                            <h3 style="color: green; font-weight:600">php 50</h3>
                                            <p>Refreshing carbonated drinks with delicious ice cream on top</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox3" onclick="pinindot(30)">
                                        <div class="Drinksbox3-picture"></div>
                                        <div class="Drinksbox3-description">
                                            <h2>Orange Juice</h2>
                                            <h3 style="color: green; font-weight:600">PHP 40</h3>
                                            <p>Freshly pick from farm to restaurant</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox4" onclick="pinindot(31)">
                                        <div class="Drinksbox4-picture"></div>
                                        <div class="Drinksbox4-description">
                                            <h2>Water</h2>
                                            <h3 style="color: green; font-weight:600">Free</h3>
                                            <p></p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox5" onclick="pinindot(32)">
                                        <div class="Drinksbox5-picture"></div>
                                        <div class="Drinksbox5-description">
                                            <h2>Ice Tea</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>A refreshing blend of brewed tea</p>
                                        </div>
                                    </div>

                                    <div class="Menu Drinksbox6" onclick="pinindot(33)">
                                        <div class="Drinksbox6-picture"></div>
                                        <div class="Drinksbox6-description">
                                            <h2>Cold Coffee</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p> A smooth and invigorating beverage crafted by chilling freshly brewed coffee</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-contents" id="addons-tab">
                                <div class="boxproperty boxie4">
                                    <div class="Menu Addonsbox1" id="-addons" onclick="pinindot(34)">
                                        <div class="Addonsbox1-picture"></div>
                                        <div class="Addonsbox1-description">
                                            <h2>Mashed Potato</h2>
                                            <h3 style="color: green; font-weight:600">PHP 60</h3>
                                            <p>Creamy, buttery, and perfectly seasoned</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox2" onclick="pinindot(35)">
                                        <div class="Addonsbox2-picture"></div>
                                        <div class="Addonsbox2-description">
                                            <h2>Mushroom Soup</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p>A creamy soup with tender mushrooms and subtle herbs</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox3" onclick="pinindot(36)">
                                        <div class="Addonsbox3-picture"></div>
                                        <div class="Addonsbox3-description">
                                            <h2>Caesar Salad</h2>
                                            <h3 style="color: green; font-weight:600">PHP 80</h3>
                                            <p>Crisp salad with creamy dressing and garlicky croutons</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox4" onclick="pinindot(37)">
                                        <div class="Addonsbox4-picture"></div>
                                        <div class="Addonsbox4-description">
                                            <h2>Plain Rice</h2>
                                            <h3 style="color: green; font-weight:600">PHP 30</h3>
                                            <p>A variety of our bestselling flavors</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox5" onclick="pinindot(38)">
                                        <div class="Addonsbox5-picture"></div>
                                        <div class="Addonsbox5-description">
                                            <h2>Bacon-Wrapped Dates</h2>
                                            <h3 style="color: green; font-weight:600">PHP 100</h3>
                                            <p>A delicious appetizer made by stuffing Medjool dates with creamy cheese</p>
                                        </div>
                                    </div>

                                    <div class="Menu Addonsbox6" onclick="pinindot(39)">
                                        <div class="Addonsbox6-picture"></div>
                                        <div class="Addonsbox6-description">
                                            <h2>Chessy hot Corn</h2>
                                            <h3 style="color: green; font-weight:600">PHP 125</h3>
                                            <p>A popular party appetizer that combines the flavors of corn, cheese, and various spices</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="tab-contents active-tab" id="pizza-tab">
                        <div class="boxproperty boxie1">

                            <div class="Menu Pizzabox1" id="-pizza" onclick="pinindot(1)">
                                <div class="Pizzabox1-picture"></div>
                                <div class="Pizzabox1-description">
                                    <h2>Margherita Pizza</h2>
                                    <h3 style="color: green; font-weight:600">Php 320</h3>
                                    <p>Made with fresh harvested tomatoes</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox2" onclick="pinindot(2)">
                                <div class="Pizzabox2-picture"></div>
                                <div class="Pizzabox2-description">
                                    <h2>Mushroom Pizza</h2>
                                    <h3 style="color: green; font-weight:600">Php 340</h3>
                                    <p>Offers a rich umami taste with earthy undertones</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox3" onclick="pinindot(3)">
                                <div class="Pizzabox3-picture"></div>
                                <div class="Pizzabox3-description">
                                    <h2>Italian Pizza</h2>
                                    <h3 style="color: green; font-weight:600">Php 390</h3>
                                    <p>A timeless delight that encapsulates the artistry and tradition of Italian cuisine</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox4" onclick="pinindot(4)">
                                <div class="Pizzabox4-picture"></div>
                                <div class="Pizzabox4-description">
                                    <h2>Sausage Sensation Pizza</h2>
                                    <h3 style="color: green; font-weight:600">Php 290</h3>
                                    <p>A bold flavor punch with savory sausage</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox5" onclick="pinindot(5)">
                                <div class="Pizzabox5-picture"></div>
                                <div class="Pizzabox5-description">
                                    <h2>Mediterranean Delight Pizza</h2>
                                    <h3 style="color: green; font-weight:600">Php 360</h3>
                                    <p>Savor the taste of the Mediterranean with every mouthwatering bite of this delectable creation</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox6" onclick="pinindot(6)">
                                <div class="Pizzabox6-picture"></div>
                                <div class="Pizzabox6-description">
                                    <h2>Fresh Garden Medley Pizza</h2>
                                    <h3 style="color: green; font-weight:600">Php 310</h3>
                                    <p> harmonize atop a bed of melted cheese and tangy tomato sauce</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox7" onclick="pinindot(7)">
                                <div class="Pizzabox7-picture"></div>
                                <div class="Pizzabox7-description">
                                    <h2>Mekus mekus Pizza</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox8" onclick="pinindot(8)">
                                <div class="Pizzabox8-picture"></div>
                                <div class="Pizzabox8-description">
                                    <h2>Mekus mekus Pizza</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Pizzabox9" onclick="pinindot(9)">
                                <div class="Pizzabox9-picture"></div>
                                <div class="Pizzabox9-description">
                                    <h2>Mekus mekus Pizza</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-contents" id="otherdishes-tab">
                        <div class="boxproperty boxie2">
                            <!-- <h1 class="title" id="-otherdishes">All about chicken:</h1> -->

                            <div class="Menu Otherdishes-chicken1" id="-otherdishes" onclick="pinindot(10)">
                                <div class="Otherdishes-chicken1-picture"></div>
                                <div class="Otherdishes-chicken1-description">
                                    <h2>Crispy Fried Chicken</h2>
                                    <h3 style="color: green; font-weight:600">PHP 120</h3>
                                    <p>Buttermilk-brined, seasoned, and fried to a golden crunch.</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-chicken2" onclick="pinindot(11)">
                                <div class="Otherdishes-chicken2-picture"></div>
                                <div class="Otherdishes-chicken2-description">
                                    <h2>Chicken Nuggets</h2>
                                    <h3 style="color: green; font-weight:600">PHP 100</h3>
                                    <p>Crispy, bite-sized chicken perfect for dipping</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-chicken3" onclick="pinindot(12)">
                                <div class="Otherdishes-chicken3-picture"></div>
                                <div class="Otherdishes-chicken3-description">
                                    <h2>Nuggets</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-chicken4" onclick="pinindot(13)">
                                <div class="Otherdishes-chicken4-picture"></div>
                                <div class="Otherdishes-chicken4-description">
                                    <h2>Nuggets</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-chicken5" onclick="pinindot(14)">
                                <div class="Otherdishes-chicken5-picture"></div>
                                <div class="Otherdishes-chicken5-description">
                                    <h2>Nuggets</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-chicken6" onclick="pinindot(15)">
                                <div class="Otherdishes-chicken6-picture"></div>
                                <div class="Otherdishes-chicken6-description">
                                    <h2>Nuggets</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <!-- <h1 class="title">All about Fries:</h1> -->
                            <div class="Menu Otherdishes-Fries1" onclick="pinindot(16)">
                                <div class="Otherdishes-Fries1-picture"></div>
                                <div class="Otherdishes-Fries1-description">
                                    <h2>French Fries</h2>
                                    <h3 style="color: green; font-weight:600">PHP 60</h3>
                                    <p>Golden and crispy, served with your choice of dipping sauce</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Fries2" onclick="pinindot(17)">
                                <div class="Otherdishes-Fries2-picture"></div>
                                <div class="Otherdishes-Fries2-description">
                                    <h2>Original Flavor Fries</h2>
                                    <h3 style="color: green; font-weight:600">PHP 50</h3>
                                    <p>Our signature fries</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Fries3" onclick="pinindot(18)">
                                <div class="Otherdishes-Fries3-picture"></div>
                                <div class="Otherdishes-Fries3-description">
                                    <h2>Mekus mekus Fries</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Fries4" onclick="pinindot(19)">
                                <div class="Otherdishes-Fries4-picture"></div>
                                <div class="Otherdishes-Fries4-description">
                                    <h2>Mekus mekus Fries</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Fries5" onclick="pinindot(20)">
                                <div class="Otherdishes-Fries5-picture"></div>
                                <div class="Otherdishes-Fries5-description">
                                    <h2>Mekus mekus Fries</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Fries6" onclick="pinindot(21)">
                                <div class="Otherdishes-Fries6-picture"></div>
                                <div class="Otherdishes-Fries6-description">
                                    <h2>Mekus mekus Fries</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <!-- <h1 class="title">All about Pasta:</h1> -->
                            <div class="Menu Otherdishes-Pasta1" onclick="pinindot(22)">
                                <div class="Otherdishes-Pasta1-picture"></div>
                                <div class="Otherdishes-Pasta1-description">
                                    <h2>Carbonara</h2>
                                    <h3 style="color: green; font-weight:600">PHP 120</h3>
                                    <p>Classic Italian pasta with a creamy egg and cheese sauce</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Pasta2" onclick="pinindot(23)">
                                <div class="Otherdishes-Pasta2-picture"></div>
                                <div class="Otherdishes-Pasta2-description">
                                    <h2>Italian Spaghetti</h2>
                                    <h3 style="color: green; font-weight:600">PHP 100</h3>
                                    <p>Embodies comfort and tradition, delighting palates worldwide with its irresistible taste and timeless appeal</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Pasta3" onclick="pinindot(24)">
                                <div class="Otherdishes-Pasta3-picture"></div>
                                <div class="Otherdishes-Pasta3-description">
                                    <h2>Spaghetti</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Pasta4" onclick="pinindot(25)">
                                <div class="Otherdishes-Pasta4-picture"></div>
                                <div class="Otherdishes-Pasta4-description">
                                    <h2>Spaghetti</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Pasta5" onclick="pinindot(26)">
                                <div class="Otherdishes-Pasta5-picture"></div>
                                <div class="Otherdishes-Pasta5-description">
                                    <h2>Spaghetti</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Otherdishes-Pasta6" onclick="pinindot(27)">
                                <div class="Otherdishes-Pasta6-picture"></div>
                                <div class="Otherdishes-Pasta6-description">
                                    <h2>Spaghetti</h2>
                                    <h3 style="color: green; font-weight:600">$10.00</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-contents" id="drinks-tab">
                        <div class="boxproperty boxie3">
                            <div class="Menu Drinksbox1" id="-drinks" onclick="pinindot(28)">
                                <div class="Drinksbox1-picture"></div>
                                <div class="Drinksbox1-description">
                                    <h2>Coke</h2>
                                    <h3 style="color: green; font-weight:600">PHP 30</h3>
                                    <p>one of the world's most recognizable carbonated beverages</p>
                                </div>
                            </div>

                            <div class="Menu Drinksbox2" onclick="pinindot(29)">
                                <div class="Drinksbox2-picture"></div>
                                <div class="Drinksbox2-description">
                                    <h2>Coke Float</h2>
                                    <h3 style="color: green; font-weight:600">php 50</h3>
                                    <p>Refreshing carbonated drinks with delicious ice cream on top</p>
                                </div>
                            </div>

                            <div class="Menu Drinksbox3" onclick="pinindot(30)">
                                <div class="Drinksbox3-picture"></div>
                                <div class="Drinksbox3-description">
                                    <h2>Orange Juice</h2>
                                    <h3 style="color: green; font-weight:600">PHP 40</h3>
                                    <p>Freshly pick from farm to restaurant</p>
                                </div>
                            </div>

                            <div class="Menu Drinksbox4" onclick="pinindot(31)">
                                <div class="Drinksbox4-picture"></div>
                                <div class="Drinksbox4-description">
                                    <h2>Water</h2>
                                    <h3 style="color: green; font-weight:600">Free</h3>
                                    <p></p>
                                </div>
                            </div>

                            <div class="Menu Drinksbox5" onclick="pinindot(32)">
                                <div class="Drinksbox5-picture"></div>
                                <div class="Drinksbox5-description">
                                    <h2>Ice Tea</h2>
                                    <h3 style="color: green; font-weight:600">PHP 30</h3>
                                    <p>A refreshing blend of brewed tea</p>
                                </div>
                            </div>

                            <div class="Menu Drinksbox6" onclick="pinindot(33)">
                                <div class="Drinksbox6-picture"></div>
                                <div class="Drinksbox6-description">
                                    <h2>Cold Coffee</h2>
                                    <h3 style="color: green; font-weight:600">PHP 80</h3>
                                    <p> A smooth and invigorating beverage crafted by chilling freshly brewed coffee</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-contents" id="addons-tab">
                        <div class="boxproperty boxie4">
                            <div class="Menu Addonsbox1" id="-addons" onclick="pinindot(34)">
                                <div class="Addonsbox1-picture"></div>
                                <div class="Addonsbox1-description">
                                    <h2>Mashed Potato</h2>
                                    <h3 style="color: green; font-weight:600">PHP 60</h3>
                                    <p>Creamy, buttery, and perfectly seasoned</p>
                                </div>
                            </div>

                            <div class="Menu Addonsbox2" onclick="pinindot(35)">
                                <div class="Addonsbox2-picture"></div>
                                <div class="Addonsbox2-description">
                                    <h2>Mushroom Soup</h2>
                                    <h3 style="color: green; font-weight:600">PHP 80</h3>
                                    <p>A creamy soup with tender mushrooms and subtle herbs</p>
                                </div>
                            </div>

                            <div class="Menu Addonsbox3" onclick="pinindot(36)">
                                <div class="Addonsbox3-picture"></div>
                                <div class="Addonsbox3-description">
                                    <h2>Caesar Salad</h2>
                                    <h3 style="color: green; font-weight:600">PHP 80</h3>
                                    <p>Crisp salad with creamy dressing and garlicky croutons</p>
                                </div>
                            </div>

                            <div class="Menu Addonsbox4" onclick="pinindot(37)">
                                <div class="Addonsbox4-picture"></div>
                                <div class="Addonsbox4-description">
                                    <h2>Plain Rice</h2>
                                    <h3 style="color: green; font-weight:600">PHP 30</h3>
                                    <p>A variety of our bestselling flavors</p>
                                </div>
                            </div>

                            <div class="Menu Addonsbox5" onclick="pinindot(38)">
                                <div class="Addonsbox5-picture"></div>
                                <div class="Addonsbox5-description">
                                    <h2>Bacon-Wrapped Dates</h2>
                                    <h3 style="color: green; font-weight:600">PHP 100</h3>
                                    <p>A delicious appetizer made by stuffing Medjool dates with creamy cheese</p>
                                </div>
                            </div>

                            <div class="Menu Addonsbox6" onclick="pinindot(39)">
                                <div class="Addonsbox6-picture"></div>
                                <div class="Addonsbox6-description">
                                    <h2>Chessy hot Corn</h2>
                                    <h3 style="color: green; font-weight:600">PHP 125</h3>
                                    <p>A popular party appetizer that combines the flavors of corn, cheese, and various spices</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>

            <div class="body-section2">
                <div class="body-section2-upper">
                    <button onclick="neworder(1)" style="cursor: wait;">Order Processing</button>

                    <div class="body-section2-upper-preview">
                        <div class="picture_na_pinindot"> </div>

                        <div class="details_ng_pinindot">
                            <h1 id="nakasaad2" class="nakasaad2_css"></h1>
                            <p id="nakasaad3" class="nakasaad3_css"></p>

                            <p style="margin-top: 2px;">Quantity</p>
                            <?php

                            $tempnum = 0;
                            $tempquantity = 0;

                            if (isset($_GET['name'])) {
                                $productName = mysqli_real_escape_string($conn, $_GET['name']);

                                $query = "SELECT * FROM summaryoforders WHERE productName='$productName'";
                                $query_result = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_result) > 0) {
                                    $temp = mysqli_fetch_assoc($query_result);

                                    $tempnum = bilangers($temp['productName']);
                                    $tempquantity = $temp['quantityProduct'];



                            ?>
                                    <div class="nakasaad4_css">
                                        <span style="cursor: pointer;" id="nagmiminuss"><i class="fa-solid fa-chevron-left"></i></span>
                                        <span style="background-color: green; color: white; border-radius: 7px; width: 20%;" id="totalclicks"><?= $temp['quantityProduct'] ?></span>
                                        <span style="cursor: pointer;" id="nagaadds"><i class="fa-solid fa-angle-right"></i></span>
                                    </div>


                                    <form action="../Function/php/function.php" method="POST">
                                        <div class="submit-btn">
                                            <button type="submit" name="edit-submit-btn" value="pangedit">Done</button>
                                        </div>


                                        <div class="hiddens">


                                            <input type="text" id="hidden1" name="hidden1" value="<?= $temp['productName'] ?>">
                                            <input type="number" id="hidden2" name="hidden2" value="<?= $temp['quantityProduct'] ?>">
                                            <input type="number" id="hidden3" name="hidden3" value="<?= $temp['pRice'] ?>">
                                            <input type="number" id="hidden4" name="hidden4" value="<?= $temp['sum'] ?>">
                                        </div>
                                    </form>

                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>

                </div>

                <div class="body-section2-bottom">
                    <table style="width: 100%;">
                        <tr>
                            <th align="left" style="width: 33%;">Product</th>
                            <th align="center" style="font-size: 18px;"><i class="fa-solid fa-hashtag"></i></th>
                            <th></th>
                            <th align="center" style="font-size: 18px;">Price</th>
                            <th></th>
                            <th align="center" style="font-size: 18px; width: 20%">Sum</th>
                            <th align="center" style="width: 17%;"> </th>
                        </tr>
                        <?php
                        $query = "SELECT * FROM summaryoforders";
                        $query_result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($query_result) > 0) {
                            foreach ($query_result as $result) {
                        ?>
                                <tr>
                                    <td><?= $result['productName'] ?></td>
                                    <td align="center"><?= $result['quantityProduct'] ?></td>
                                    <td>x</td>
                                    <td align="center"><?= $result['pRice'] ?></td>
                                    <td>=</td>
                                    <td align="center"><?= $result['sum'] ?></td>
                                    <td align="center">
                                        <div class="pinipindot-na-action">
                                            <button style="cursor: not-allowed;"><i class="fa-regular fa-pen-to-square"></i></button>

                                            <form action="../Function/php/function.php" method="POST">
                                                <button value="<?= $result['productName']; ?>" type="submit" name="delete-by-id"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                        <?php
                            }
                        } else {
                            echo "No Orders yet";
                        }
                        ?>
                    </table>
                </div>

                <div class="final-button">
                    <div class="magkasama">
                        <label for="totals"><span>Total:</span></label>
                        <?php
                        $query = "SELECT SUM(sum) AS total_amount FROM summaryoforders";
                        $result = mysqli_query($conn, $query);
                        $row = mysqli_fetch_assoc($result);
                        $totalAmount = $row['total_amount'];

                        if ($totalAmount == 0) {
                            $totalAmount = 0;
                        }
                        ?>
                        <input type="text" class="totals" name="totals" id="totals" value="<?= $totalAmount ?>" readonly>
                    </div>
                    <form action="../Function/function.php" method="POST">
                        <button type="submit"><a href="Paymenttab-Order-page.php">Review orders</a></button>
                    </form>
                </div>
            </div>


        </div>

    </div>


</body>

</html>

<script>
    const nagmiminus = document.getElementById("nagmiminuss");
    const nagaadd = document.getElementById("nagaadds");
    const totalclick = document.getElementById("totalclicks");

    const php_variable = "<?php echo $tempnum; ?>"; //array index para tawagin yung specific name ng product
    totalsum = parseInt(php_variable);

    const php_quantity = "<?php echo $tempquantity; ?>"; //bilang ng orders
    nagcocount = parseInt(php_quantity);


    const element = document.getElementsByClassName("picture_na_pinindot");
    element[0].style.backgroundImage = "url(../Assets/Images/other/23978.jpg)";

    const element2 = document.getElementById("nakasaad2");
    element2.innerHTML = "Click first before changes happens";

    nagmiminus.addEventListener("click", () => {
        if (nagcocount == 1) {
            nagcocount = 1;
        } else {
            nagcocount--;
            totalclick.innerHTML = nagcocount;
            pinindot(totalsum);
        }
    });

    nagaadd.addEventListener("click", () => {
        nagcocount++;
        totalclick.innerHTML = nagcocount;
        pinindot(totalsum);
    });

    function valuewers(value) {
        var sasearch = document.getElementById("find");

        switch (value) {
            case 1:
                var templalagyanan = "<?php echo saunabes(1); ?>";
                sasearch.value = templalagyanan;
                templalagyanan = '';
                break;
            case 2:
                var templalagyanan = "<?php echo saunabes(2); ?>";
                sasearch.value = templalagyanan;
                templalagyanan = '';
                break;
            case 3:
                var templalagyanan = "<?php echo saunabes(3); ?>";
                sasearch.value = templalagyanan;
                templalagyanan = '';
                break;
            case 4:
                var templalagyanan = "<?php echo saunabes(4); ?>";
                sasearch.value = templalagyanan;
                templalagyanan = '';
                break;
        }
    }
</script>