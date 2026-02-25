<?php
    include "header.php";
?>
            <div class="slider-with-banner">
                <div class="container">
                    <div class="row">
                        <!-- Begin Slider Area -->
                        <div class="col-lg-8 col-md-8">
                            <div class="slider-area pt-sm-30 pt-xs-30">
                                <div class="slider-active owl-carousel">
                                    <!-- Begin Single Slide Area -->
                                    <div class="single-slide align-center-left animation-style-01 bg-1">
                                        <div class="slider-progress"></div>
                                        <div class="slider-content">
                                            <h5>Sale Offer <span>-30% Off</span> This Week</h5>
                                            <h2>For Women Who Live in the Moment</h2>
                                            <h3>Starting at <span>₹1209.00</span></h3>
                                            <div class="default-btn slide-btn">
                                                <a class="links" href="products.php">Shop Now</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Single Slide Area End Here -->
                                    <!-- Begin Single Slide Area -->
                                    <div class="single-slide align-center-left animation-style-02 bg-2">
                                        <div class="slider-progress"></div>
                                        <div class="slider-content">
                                            <h5>Sale Offer <span>Dasara</span> This Week</h5>
                                            <h2>Dazzle in Devotion</h2>
                                            <h3>Starting at <span>₹824.00</span></h3>
                                            <div class="default-btn slide-btn">
                                                <a class="links" href="products.php">Shop Now</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Single Slide Area End Here -->
                                    <!-- Begin Single Slide Area -->
                                    <div class="single-slide align-center-left animation-style-01 bg-3">
                                        <div class="slider-progress"></div>
                                        <div class="slider-content">
                                            <h5>Sale Offer <span>-10% Off</span> This Week</h5>
                                            <h2>Classic Pick for Everyday</h2>
                                            <h3>Starting at <span>₹1849.00</span></h3>
                                            <div class="default-btn slide-btn">
                                                <a class="links" href="products.php">Shop Now</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Single Slide Area End Here -->
                                </div>
                            </div>
                        </div>
                        <!-- Slider Area End Here -->
                        <!-- Begin Li Banner Area -->
                        <div class="col-lg-4 col-md-4 text-center pt-sm-30 pt-xs-30">
                            <div class="li-banner">
                                <a href="#">
                                    <img src="images/banner/1_1.jpg" alt="">
                                </a>
                            </div>
                            <div class="li-banner mt-15 mt-md-30 mt-xs-25 mb-xs-5">
                                <a href="#">
                                    <img src="images/banner/1_2.jpg" alt="">
                                </a>
                            </div>
                        </div>
                        <!-- Li Banner Area End Here -->
                    </div>
                </div>
            </div>
            <!-- Slider With Banner Area End Here -->
            <!-- Begin Static Top Area -->
            <div class="static-top-wrap">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="static-top-content mt-sm-30">
                                Shopping is a must with
                                <span>DISCOUNTS!</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="product-area li-laptop-product pt-60 pb-45 pt-sm-50 pt-xs-60">
                <div class="container">
                    <div class="row">
                        <!-- Begin Li's Section Area -->
                        <div class="col-lg-12">
                            <div class="li-section-title">
                                <h2>
                                    <span>Exclusive</span>
                                </h2>
                            </div>
                            <div class="row">
                                <div class="product-active owl-carousel">
                                    <?php 
                                        $qry = "SELECT p.*,max(i.original) as maxx,min(i.discount) as minn FROM products p join info i 
                                        on p.id=i.pid WHERE p.sts=1 group by p.id,p.name,p.cat";
                                        $rs = mysqli_query($conn,$qry);
                                        while($data = mysqli_fetch_assoc($rs))
                                        {
                                    ?>                                    
                                    <div class="col-lg-12">
                                        <!-- single-product-wrap start -->                                         
                                        <div class="single-product-wrap">                                           
                                            <div class="product-image">
                                                <a href="productdetails.php?id=<?php echo $data['id'] ?>">
                                                    <img src="products/<?php echo $data['img'] ?>" alt="Li's Product Image">
                                                </a>
                                                <span class="sticker">New</span>
                                            </div>
                                            <div class="product_desc">
                                                <div class="product_desc_info">
                                                    <div class="product-review">
                                                        <h5 class="manufacturer">
                                                            <a href="productdetails.php?id=<?php echo $data['id'] ?>"><?php echo $data['cat'] ?></a>
                                                        </h5>
                                                        <!--<div class="rating-box">
                                                            <ul class="rating">
                                                                <li><i class="fa fa-star-o"></i></li>
                                                                <li><i class="fa fa-star-o"></i></li>
                                                                <li><i class="fa fa-star-o"></i></li>
                                                                <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                                <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                            </ul>
                                                        </div>-->
                                                    </div>
                                                    <h4><a class="product_name" href="productdetails.php?id=<?php echo $data['id'] ?>"><?php echo $data['name'] ?></a></h4>
                                                    <div class="price-box">
                                                        <span class="new-price">₹<?php echo $data['minn'] ?> - ₹<?php echo $data['maxx'] ?></span>
                                                    </div>
                                                </div>
                                                <div class="add-actions">
                                                    <!--<ul class="add-actions-link">
                                                        <li class="add-cart active"><a href="#">Add to cart</a></li>
                                                    </ul>-->
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- single-product-wrap end -->
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!-- Li's Section Area End Here -->
                    </div>
                </div>
            </section>
            <!-- Li's Laptop Product Area End Here -->

<?php
    include "footer.php";
?>