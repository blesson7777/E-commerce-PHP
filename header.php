<?php
    session_start();
    include "connection.php";

    if(isset($_SESSION["userid"]))
    {
        $userid = $_SESSION["userid"];
    }
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Home || Vibgyor</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
        <!-- Material Design Iconic Font-V2.2.0 -->
        <link rel="stylesheet" href="css/material-design-iconic-font.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="css/font-awesome.min.css">
        <!-- Font Awesome Stars-->
        <link rel="stylesheet" href="css/fontawesome-stars.css">
        <!-- Meanmenu CSS -->
        <link rel="stylesheet" href="css/meanmenu.css">
        <!-- owl carousel CSS -->
        <link rel="stylesheet" href="css/owl.carousel.min.css">
        <!-- Slick Carousel CSS -->
        <link rel="stylesheet" href="css/slick.css">
        <!-- Animate CSS -->
        <link rel="stylesheet" href="css/animate.css">
        <!-- Jquery-ui CSS -->
        <link rel="stylesheet" href="css/jquery-ui.min.css">
        <!-- Venobox CSS -->
        <link rel="stylesheet" href="css/venobox.css">
        <!-- Nice Select CSS -->
        <link rel="stylesheet" href="css/nice-select.css">
        <!-- Magnific Popup CSS -->
        <link rel="stylesheet" href="css/magnific-popup.css">
        <!-- Bootstrap V4.1.3 Fremwork CSS -->
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <!-- Helper CSS -->
        <link rel="stylesheet" href="css/helper.css">
        <!-- Main Style CSS -->
        <link rel="stylesheet" href="style.css">
        <!-- Responsive CSS -->
        <link rel="stylesheet" href="css/responsive.css">
        <!-- Modernizr js -->
        <script src="js/vendor/modernizr-2.8.3.min.js"></script>
        <style>
            .position-relative {
                position: relative !important;
            }
            .hm-searchbox input {
                z-index: 1;
                position: relative;
            }
            #searchResults {
                display: none;
                position: absolute;
                top: 100%; /* place below the input */
                left: 0;
                width: 100%;
                z-index: 9999;
                max-height: 250px;
                overflow-y: auto;
                background: #fff;
                border: 1px solid #ccc;
                border-radius: 4px;
                margin-top: 2px; /* small gap below input */
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            #searchResults a img {
                margin-right: 10px;
            }

        </style>       
    </head>
    <body>
        <!-- Begin Body Wrapper -->
        <div class="body-wrapper">
            <!-- Begin Header Area -->
            <header class="li-header-4">
                <!-- Begin Header Top Area -->
                <div class="header-top">
                    <div class="container">
                        <div class="row">
                            <!-- Begin Header Top Left Area -->
                            <div class="col-lg-3 col-md-4">
                                <div class="header-top-left">
                                    <ul class="phone-wrap">
                                        <li><span>Telephone Enquiry:</span><a href="#">(+91) 999 888 7777</a></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Header Top Left Area End Here -->
                            <!-- Begin Header Top Right Area -->
                            <div class="col-lg-9 col-md-8">
                                <div class="header-top-right">
                                    <ul class="ht-menu">
                                        <!-- Begin Setting Area -->
                                         <?php 
                                            if(!isset($_SESSION['userlogin']))
                                            {
                                         ?>
                                        <li>
                                            <div class="ht-setting-trigger"><span>Guest</span></div>
                                            <div class="setting ht-setting">
                                                <ul class="ht-setting-list">
                                                    <li><a href="register.php">Register</a></li>
                                                    <li><a href="login.php">Login</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <?php } else { ?>
                                            <li>
                                            <div class="ht-setting-trigger"><span><?php echo $_SESSION['username'] ?></span></div>
                                            <div class="setting ht-setting">
                                                <ul class="ht-setting-list">
                                                    <li><a href="myorders.php">My Orders</a></li>
                                                    <li><a href="viewcart.php">Cart</a></li>
                                                    <li><a href="settings.php">Settings</a></li>
                                                    <li><a href="logout.php">Logout</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <?php } ?>
                                        <!-- Setting Area End Here -->
                                        <!-- Begin Currency Area -->

                                        <!-- Currency Area End Here -->
                                        <!-- Begin Language Area -->
 
                                        <!-- Language Area End Here -->
                                    </ul>
                                </div>
                            </div>
                            <!-- Header Top Right Area End Here -->
                        </div>
                    </div>
                </div>
                <!-- Header Top Area End Here -->
                <!-- Begin Header Middle Area -->
                <div class="header-middle pl-sm-0 pr-sm-0 pl-xs-0 pr-xs-0">
                    <div class="container">
                        <div class="row">
                            <!-- Begin Header Logo Area -->
                            <div class="col-lg-3">
                                <div class="logo pb-sm-30 pb-xs-30">
                                    <a href="index.html">
                                        <img src="images/menu/logo/3.png" alt="">
                                    </a>
                                </div>
                            </div>
                            <!-- Header Logo Area End Here -->
                            <!-- Begin Header Middle Right Area -->
                            <div class="col-lg-9 pl-0 ml-sm-15 ml-xs-15">
                                <!-- Begin Header Middle Searchbox Area -->
                                <form action="#" class="hm-searchbox position-relative">
                                    <input type="text" placeholder="Enter your search key ..." id="searchBox" autocomplete="off">
                                    <div id="searchResults" class="list-group"></div>  
                                    <button class="li-btn" type="submit"><i class="fa fa-search"></i></button>
                                </form>
                                <!-- Header Middle Searchbox Area End Here -->
                                <!-- Begin Header Middle Right Area -->
                                <div class="header-middle-right">
                                    <ul class="hm-menu">
                                        <!-- Begin Header Middle Wishlist Area 
                                        <li class="hm-wishlist">
                                            <a href="wishlist.html">
                                                <span class="cart-item-count wishlist-item-count">0</span>
                                                <i class="fa fa-heart-o"></i>
                                            </a>
                                        </li>-->
                                        <!-- Header Middle Wishlist Area End Here -->
                                        <!-- Begin Header Mini Cart Area -->
                                        <li class="hm-minicart">
                                            <div class="hm-minicart-trigger">
                                                <span class="item-icon"></span>
                                                <?php
                                                    if(isset($_SESSION["userlogin"]))
                                                        {
                                                            $uid1=$_SESSION["userid"];
                                                            $q11="select count(cartid) as cnt,sum(total) as samt from cart where 
                                                            userid='$userid' and status=1";
                                                            $r11=mysqli_query($conn,$q11);
                                                            $w11=mysqli_fetch_array($r11);
                                                ?>  
                                                <span class="item-text">₹<?php echo $w11['samt'] ?>
                                                    <span class="cart-item-count"><?php echo $w11['cnt'] ?></span>
                                                </span>
                                                <?php
                                                        }
                                                        else
                                                        {
                                                        
                                                ?>
                                                <span class="item-text">₹0.00
                                                    <span class="cart-item-count">0</span>
                                                </span>
                                                <?php
                                                       }
                                                ?>                                                 
                                            </div>
                                            <span></span>
                                            <div class="minicart">
                                                <ul class="minicart-product-list">
                                                    <?php 
                                                        if(isset($_SESSION["userlogin"])){
                                                            $qq = "select cart.qty as qty,cart.rate as rate,products.img as img,products.name as name,products.id from cart inner join products on 
                                                            cart.pid=products.id where cart.userid='$userid' and cart.status=1";
                                                            $rr = mysqli_query($conn,$qq);
                                                            while($data = mysqli_fetch_assoc($rr))
                                                            {
                                                    ?>
                                                        <li>
                                                            <a href="productdetails.php?id=<?php echo $data['id'] ?>" class="minicart-product-image">
                                                                <img src="products/<?php echo $data['img'] ?>" alt="cart products">
                                                            </a>
                                                            <div class="minicart-product-details">
                                                                <h6><a href="productdetails.php?id=<?php echo $data['id'] ?>"><?php echo $data['name'] ?></a></h6>
                                                                <span>₹<?php echo $data['rate'] ?> x <?php echo $data['qty'] ?></span>
                                                            </div>
                                                            <!--<button class="close">
                                                                <i class="fa fa-close"></i>
                                                            </button>-->
                                                        </li>
                                                    <?php } } ?>
                                                </ul>
                                                <p class="minicart-total">SUBTOTAL: <span>₹<?php if(isset($_SESSION["userlogin"])){ echo $w11['samt']; } ?> </span></p>
                                                <div class="minicart-button">
                                                    <a href="viewcart.php" class="li-button li-button-dark li-button-fullwidth li-button-sm">
                                                        <span>View Full Cart</span>
                                                    </a>
                                                    <a href="checkout.php" class="li-button li-button-fullwidth li-button-sm">
                                                        <span>Checkout</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <!-- Header Mini Cart Area End Here -->
                                    </ul>
                                </div>
                                <!-- Header Middle Right Area End Here -->
                            </div>
                            <!-- Header Middle Right Area End Here -->
                        </div>
                    </div>
                </div>
                <!-- Header Middle Area End Here -->
                <!-- Begin Header Bottom Area -->
                <div class="header-bottom header-sticky stick d-none d-lg-block d-xl-block">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                               <!-- Begin Header Bottom Menu Area -->
                               <div class="hb-menu">
                                   <nav>
                                       <ul>
                                       <li></li>
                                           <li></li>
                                           <li></li>
                                           <li></li>
                                           <li></li>
                                           <li><a href="index.php">Home</a></li>
                                           <li><a href="products.php">Products</a></li>
                                           <?php
                                                if(isset($_SESSION["userlogin"])){
                                            ?>
                                           <li><a href="myorders.php">My Orders</a></li>
                                           <?php } ?>
                                           <li><a href="contact.php">Contact</a></li>
                                       </ul>
                                   </nav>
                               </div>
                               <!-- Header Bottom Menu Area End Here -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Header Bottom Area End Here -->
                <!-- Begin Mobile Menu Area -->
                <div class="mobile-menu-area mobile-menu-area-4 d-lg-none d-xl-none col-12">
                    <div class="container"> 
                        <div class="row">
                            <div class="mobile-menu">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Mobile Menu Area End Here -->
            </header>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    $("#searchBox").on("keyup", function(e){
        let query = $(this).val();
        let dropdown = $("#searchResults");

        // Redirect to full search on Enter key
        /*if(e.keyCode === 13){
            if(query.trim() !== ""){
                window.location.href = "shop.php?search=" + encodeURIComponent(query);
            }
            return;
        }*/

        if(query.length > 1){
            $.get("search_suggestions.php", { term: query }, function(data){
                let results = JSON.parse(data);
                dropdown.empty();

                if(results.length > 0){
                    results.forEach(function(item){
                        dropdown.append(`
                            <a href="productdetails.php?id=${item.id}" 
                               class="list-group-item list-group-item-action d-flex align-items-center">
                                <img src="products/${item.img}" width="50" class="me-2 rounded">
                                <div>
                                    <div style="font-size:14px;">${item.name}</div>
                                    <div style="font-size:13px; color:green;">${item.cat}</div>
                                    <div style="font-size:13px; color:red;">Price Ranges ₹${item.ds} - ₹${item.og}</div>
                                </div>
                            </a>
                        `);
                    });
                    dropdown.show();
                } else {
                    dropdown.hide();
                }
            });
        } else {
            dropdown.hide();
        }
    });

    // Hide dropdown when clicking outside
    $(document).click(function(e){
        if(!$(e.target).closest("#searchBox, #searchResults").length){
            $("#searchResults").hide();
        }
    });
});
</script>