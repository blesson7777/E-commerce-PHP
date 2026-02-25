<?php
    include "header.php";

    $id = $_GET['id'];

    if(isset($_SESSION["userid"]))
    {
        $userid = $_SESSION["userid"];
    }

    $message = "";
    $showModal = false;

    $q1 = "select * from products where id='$id'";
    $r1 = mysqli_query($conn,$q1);
    $d1 = mysqli_fetch_assoc($r1);

    $q11 = "select max(original) as maxx,min(discount) as minn from info where pid='$id'"; 
    $r11 = mysqli_query($conn,$q11);
    $d11 = mysqli_fetch_assoc($r11);

    if(isset($_POST['cart']))
    {
        if(isset($_SESSION["userid"]))
        {       
            $dt = date('Y-m-d');
            $size = $_POST['size'];
            $qty = $_POST['qty'];
            $rate = $_POST['rate'];
            $total = $qty * $rate;

            $gg = "select id from info where pid='$id' and size='$size'";
            $rse = mysqli_query($conn,$gg);
            $ddd = mysqli_fetch_assoc($rse);
            $infoid = $ddd['id'];

            $stmt = "insert into cart(userid,pid,dt,infoid,qty,rate,total,status) values('$userid',
            '$id','$dt','$infoid','$qty','$rate','$total', 1)";
            mysqli_query($conn,$stmt);

            $message = "Product Added to Cart.";
            $showModal = True;

            #echo "<script>window.location='products.php';</script>";
        }
        else
        {
            $redirect_url = $_SERVER['REQUEST_URI'];
            echo "<script>window.location='login.php?redirect=" . urlencode($redirect_url) . "';</script>";
            exit;
        }
    }

    if(isset($_POST['buy']))
    {
        if(isset($_SESSION["userid"]))
        {       
            $dt = date('Y-m-d');
            $size = $_POST['size'];
            $qty = $_POST['qty'];
            $rate = $_POST['rate'];
            $total = $qty * $rate;

            $gg = "select id from info where pid='$id' and size='$size'";
            $rse = mysqli_query($conn,$gg);
            $ddd = mysqli_fetch_assoc($rse);
            $infoid = $ddd['id'];            

            $stmt = "insert into cart(userid,pid,dt,infoid,qty,rate,total,status) values('$userid',
            '$id','$dt','$infoid','$qty','$rate','$total', 1)";
            mysqli_query($conn,$stmt);
            echo "<script>window.location='checkout.php';</script>";
        }
        else
        {
            $redirect_url = $_SERVER['REQUEST_URI'];
            echo "<script>window.location='login.php?redirect=" . urlencode($redirect_url) . "';</script>";
            exit;
        }
    }
?>

<div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li class="active">Product Details</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Li's Breadcrumb Area End Here -->
            <!-- content-wraper start -->
            <div class="content-wraper">
                <div class="container">
                    <div class="row single-product-area">
                        <div class="col-lg-5 col-md-6">
                           <!-- Product Details Left -->
                            <div class="product-details-left">
                                <div class="product-details-images slider-navigation-1">
                                    <?php 
                                        $q2 = "select * from images where pid='$id'";
                                        $r2 = mysqli_query($conn,$q2);
                                        while($d2 = mysqli_fetch_assoc($r2))
                                        {
                                    ?>
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="products/<?php echo $d2['img'] ?>" data-gall="myGallery">
                                            <img src="products/<?php echo $d2['img'] ?>" alt="product image">
                                        </a>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="product-details-thumbs slider-thumbs-1"> 
                                    <?php 
                                        $q3 = "select * from images where pid='$id'";
                                        $r3 = mysqli_query($conn,$q3);
                                        while($d3 = mysqli_fetch_assoc($r3))
                                        {
                                    ?>                                       
                                    <div class="sm-image"><img src="products/<?php echo $d3['img'] ?>" alt="product image thumb"></div>
                                    <?php } ?>
                                </div>
                            </div>
                            <!--// Product Details Left -->
                        </div>

                        <div class="col-lg-7 col-md-6">
                            <div class="product-details-view-content pt-60">
                                <div class="product-info">
                                    <h2><?php echo $d1['name'] ?></h2>
                                    <span class="product-details-ref"><?php echo $d1['cat'] ?></span>
                                    <!--<div class="rating-box pt-20">
                                        <ul class="rating rating-with-review-item">
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li class="no-star"><i class="fa fa-star-o"></i></li>
                                            <li class="no-star"><i class="fa fa-star-o"></i></li>
                                            <li class="review-item"><a href="#">Read Review</a></li>
                                            <li class="review-item"><a href="#">Write Review</a></li>
                                        </ul>
                                    </div>-->
                                    <div class="price-box pt-20">
                                        <span class="new-price new-price-2" id="newp">₹<?php echo $d11['minn'] ?></span>
                                        <del><span class="old-price new-price-2" id="oldp"> ₹<?php echo $d11['maxx'] ?></span></del>
                                    </div>
                                    <div class="product-desc">
                                        <p>
                                            <span><?php echo $d1['des'] ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-xs-12 col-lg-6 mb-30">
                                            <form action="#" method="post">
                                                <div class="login-form">
                                                    <div class="row">
                                                        <div class="col-md-12 col-12 mb-20">
                                                            <label>Color</label>
                                                            <input type="hidden" name="pid" id="pid" value="<?php echo $id ?>">
                                                            <select class="mb-0" name="color">
                                                            <?php 
                                                                $q4 = "select distinct color from info where pid='$id'";
                                                                $r4 = mysqli_query($conn,$q4);
                                                                while($d4 = mysqli_fetch_assoc($r4))
                                                                {
                                                            ?>    
                                                            <option value="<?php echo $d4['color'] ?>"><?php echo $d4['color'] ?></option>
                                                            <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12 col-12 mb-20">
                                                            <label>Size</label>
                                                            <select class="mb-0" name="size" id="size" >
                                                            <?php 
                                                                $q5 = "select * from info where pid='$id'";
                                                                $r5 = mysqli_query($conn,$q5);
                                                                while($d5 = mysqli_fetch_assoc($r5))
                                                                {
                                                            ?>    
                                                            <option value="<?php echo $d5['size'] ?>"><?php echo $d5['size'] ?></option>
                                                            <?php } ?>
                                                            </select>
                                                        </div> 
                                                        <div class="col-md-12 col-12 mb-20">
                                                            <label>Fit</label>
                                                            <select class="mb-0" name="fit">
                                                            <?php 
                                                                $q6 = "select * from info where pid='$id'";
                                                                $r6 = mysqli_query($conn,$q6);
                                                                while($d6 = mysqli_fetch_assoc($r6))
                                                                {
                                                            ?>    
                                                            <option value="<?php echo $d6['fit'] ?>"><?php echo $d6['fit'] ?></option>
                                                            <?php } ?>
                                                            </select>
                                                        </div>  
                                                        <div class="col-md-12 col-12 mb-20">
                                                            <label>Quantity</label>
                                                            <input type="number" class="mb-0" name="qty" min="1" max="5" required>
                                                            <input type="hidden" class="mb-0" name="rate" id="rate" value="<?php echo $d11['minn'] ?>">
                                                        </div>       
                                                        <div class="col-6">
                                                            <button class="register-button mt-0" name="cart">Add to Cart</button>
                                                        </div> 
                                                        <div class="col-6">
                                                            <button class="register-button mt-0" name="buy">Buy Now</button>
                                                        </div>        
                                                                                                        
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
            <!-- content-wraper end -->
            <!-- Begin Product Area -->
            <div class="product-area pt-35">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="li-product-tab">
                                <ul class="nav li-product-menu">
                                   <li><a class="active" data-toggle="tab" href="#description"><span>Description</span></a></li>
                                   <li><a data-toggle="tab" href="#product-details"><span>Product Details</span></a></li>
                                   <li><a data-toggle="tab" href="#reviews"><span>Reviews</span></a></li>
                                </ul>               
                            </div>
                            <!-- Begin Li's Tab Menu Content Area -->
                        </div>
                    </div>
                    <div class="tab-content">
                        <div id="description" class="tab-pane active show" role="tabpanel">
                            <div class="product-description">
                                <span><?php echo $d1['des'] ?></span>
                            </div>
                        </div>
                        <div id="product-details" class="tab-pane" role="tabpanel">
                            <div class="product-details-manufacturer">
                                <a href="#">
                                    <img src="products/<?php echo $d1['img'] ?>" alt="Product Manufacturer Image" width="100px" height="100px">
                                </a>
                                <?php
                                    $colors = [];
                                    $sql = "select size from info where pid='$id'";
                                    $rss = mysqli_query($conn,$sql);

                                    $sql1 = "select distinct color from info where pid='$id'";
                                    $rss1 = mysqli_query($conn,$sql1);
                                    
                                ?>
                                <p><span>Category : </span> <?php echo $d1['cat'] ?></p>
                                <p><span>Fabric : </span> <?php echo $d1['fabric'] ?></p>
                                <p><span>Wash : </span> <?php echo $d1['garment'] ?></p>
                                <p><span>Available Colors : </span> <?php while($cl = mysqli_fetch_assoc($rss1)) { echo $cl['color']." ";} ?></p>
                                <p><span>Available Sizes : </span> <?php while($c2 = mysqli_fetch_assoc($rss)) { echo $c2['size']." ";} ?></p>
                            </div>
                        </div>
                        <div id="reviews" class="tab-pane" role="tabpanel">
                            <div class="product-reviews">
                                <div class="product-details-comment-block">
                                    <div class="comment-review">
                                        <span>Grade</span>
                                        <ul class="rating">
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li class="no-star"><i class="fa fa-star-o"></i></li>
                                            <li class="no-star"><i class="fa fa-star-o"></i></li>
                                        </ul>
                                    </div>
                                    <div class="comment-author-infos pt-25">
                                        <span>HTML 5</span>
                                        <em>01-12-18</em>
                                    </div>
                                    <div class="comment-details">
                                        <h4 class="title-block">Demo</h4>
                                        <p>Plaza</p>
                                    </div>
                                    <div class="review-btn">
                                        <a class="review-links" href="#" data-toggle="modal" data-target="#mymodal">Write Your Review!</a>
                                    </div>
                                    <!-- Begin Quick View | Modal Area -->
                                    <div class="modal fade modal-wrapper" id="mymodal" >
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-body">
                                                    <h3 class="review-page-title">Write Your Review</h3>
                                                    <div class="modal-inner-area row">
                                                        <div class="col-lg-6">
                                                           <div class="li-review-product">
                                                               <img src="images/product/large-size/3.jpg" alt="Li's Product">
                                                               <div class="li-review-product-desc">
                                                                   <p class="li-product-name">Today is a good day Framed poster</p>
                                                                   <p>
                                                                       <span>Beach Camera Exclusive Bundle - Includes Two Samsung Radiant 360 R3 Wi-Fi Bluetooth Speakers. Fill The Entire Room With Exquisite Sound via Ring Radiator Technology. Stream And Control R3 Speakers Wirelessly With Your Smartphone. Sophisticated, Modern Design </span>
                                                                   </p>
                                                               </div>
                                                           </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="li-review-content">
                                                                <!-- Begin Feedback Area -->
                                                                <div class="feedback-area">
                                                                    <div class="feedback">
                                                                        <h3 class="feedback-title">Our Feedback</h3>
                                                                        <form action="#">
                                                                            <p class="your-opinion">
                                                                                <label>Your Rating</label>
                                                                                <span>
                                                                                    <select class="star-rating">
                                                                                      <option value="1">1</option>
                                                                                      <option value="2">2</option>
                                                                                      <option value="3">3</option>
                                                                                      <option value="4">4</option>
                                                                                      <option value="5">5</option>
                                                                                    </select>
                                                                                </span>
                                                                            </p>
                                                                            <p class="feedback-form">
                                                                                <label for="feedback">Your Review</label>
                                                                                <textarea id="feedback" name="comment" cols="45" rows="8" aria-required="true"></textarea>
                                                                            </p>
                                                                            <div class="feedback-input">
                                                                                <p class="feedback-form-author">
                                                                                    <label for="author">Name<span class="required">*</span>
                                                                                    </label>
                                                                                    <input id="author" name="author" value="" size="30" aria-required="true" type="text">
                                                                                </p>
                                                                                <p class="feedback-form-author feedback-form-email">
                                                                                    <label for="email">Email<span class="required">*</span>
                                                                                    </label>
                                                                                    <input id="email" name="email" value="" size="30" aria-required="true" type="text">
                                                                                    <span class="required"><sub>*</sub> Required fields</span>
                                                                                </p>
                                                                                <div class="feedback-btn pb-15">
                                                                                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">Close</a>
                                                                                    <a href="#">Submit</a>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                                <!-- Feedback Area End Here -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>   
                                    <!-- Quick View | Modal Area End Here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Message</h5>
      </div>

      <div class="modal-body">
        <?php echo $message; ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="okBtn" data-bs-dismiss="modal">OK</button>
      </div>

    </div>
  </div>
</div>
<script src="admin/assets/js/bootstrap.bundle.min.js"></script>

<?php if ($showModal): ?>
    <script>
    var myModal = new bootstrap.Modal(document.getElementById('alertModal'));
    myModal.show();
    document.getElementById('okBtn').addEventListener('click', function() {
    window.location.href = "products.php"; // change this to your page
});
    </script>
<?php endif; ?>

<script>
    document.getElementById('size').addEventListener('change',update);

    function update(){
        let size = document.getElementById('size').value;
        let pid = document.getElementById('pid').value;
        if(size){
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "getprice.php", true);
            xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
            xhr.onload = function(){
                if(this.status == 200){
                    let response = this.responseText.split("|");
                    let newp = response[0];
                    let oldp = response[1];
                    document.getElementById('oldp').innerHTML = "₹" + newp;
                    document.getElementById('newp').innerHTML = "₹" + oldp;
                    document.getElementById('rate').value = oldp;
                }
            };
            xhr.send("size="+ size +"&pid="+ pid);
        }
    }
</script>
<?php
    include "footer.php";
?>