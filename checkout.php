<?php
    include "header.php";
    include "connection.php";

    if(!isset($_SESSION["userlogin"]))
    {
        $redirect_url = $_SERVER['REQUEST_URI'];
        echo "<script>window.location='login.php?redirect=" . urlencode($redirect_url) . "';</script>";
        exit;
    }

    $message = "";
    $showModal = false;

    $pubamt=0;
    $uidd=$_SESSION["userid"];

    if(isset($_SESSION["userlogin"]))
    {
        $uidd=$_SESSION["userid"];
        $q11="select sum(total) as amtt from cart where userid='$uidd' and status=1";
        $r1=mysqli_query($conn,$q11);
        $rw1=mysqli_fetch_array($r1);
        $pubamt=$rw1['amtt'];
    }
    #echo "hhhh".$pubamt;


    if(isset($_POST['order']))
    {

        $dt=date('Y-m-d');
        $orderno="VBYR".rand();
        $userid=$_SESSION["userid"];
        $_SESSION['payorder']=$orderno;

        //--------------

        $qs="insert into orders(orderno,dt,userid,total,status) values('$orderno',
        '$dt','$userid','$pubamt',1)";
        mysqli_query($conn,$qs);

        //---------------
        $qr="update cart set orderno='$orderno' where userid='$userid' and status=1";
        mysqli_query($conn,$qr);
        //--------------

        $message = "Complete your Payment";
        $showModal = true; 

        #echo "<script>alert('Order Placed Successfully.');window.location='payment.php';</script>";
    }
?>
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li class="active">Checkout</li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php
                if($pubamt==0.00)
                {
            ?>
            <div class="about-us-wrapper pt-60 pb-40">
                <div class="container">
                    <div class="row">
                        <!-- About Text Start -->
                        <div class="col-lg-6 order-last order-lg-first">
                            <div class="about-text-wrap">
                                <h2><span>Cart Empty! Go Shop Now </span></h2>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            ?>
            <div class="checkout-area pt-60 pb-30">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <?php
                                if(!isset($_SESSION["userlogin"]))
                                {
                            ?>
                            <div class="coupon-accordion">
                                <!--Accordion Start-->
                                <h3>Returning customer? <span id="showlogin">Click here to login</span></h3>
                                <div id="checkout-login" class="coupon-content">
                                    <div class="coupon-info">
                                        <p class="coupon-text"></p>
                                        <form action="#" method="post">
                                            <p class="form-row-first">
                                                <label>Username or email <span class="required">*</span></label>
                                                <input type="email" name="txtusername" required="">
                                            </p>
                                            <p class="form-row-last">
                                                <label>Password  <span class="required">*</span></label>
                                                <input type="password" name="txtpw" required="">
                                            </p>
                                            <p class="form-row">
                                                <input value="Login" type="submit" name="login">
                                            </p>
                                            <p class="lost-password"><a href="#">Lost your password?</a></p>
                                        </form>
                                    </div>
                                </div>
                                <!--Accordion End-->
                                <!--Accordion Start-->
                                <!--Accordion End-->
                            </div>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <form action="#" method="post">
                                <div class="checkbox-form">
                                    <?php
                                        if(isset($_SESSION["userlogin"]))
                                        {
                                            $idd=$_SESSION["userid"];
                                            $sunm=$_SESSION["username"];
                                            $sql="select name,email,mob,adds,street,town,pin from register where uid='$idd'";
                                            $ex=mysqli_query($conn,$sql);
                                            $data=mysqli_fetch_array($ex);
                                            $dfnm=explode(" ",$sunm);
                                            $ufirst=$dfnm[0];
                                            $dlast=array_pop($dfnm);
                                    ?>
                                    <h3>Billing Details</h3>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>First Name <span class="required">*</span></label>
                                                <input placeholder="" type="text" name="txtfirst" value="<?php echo $ufirst ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Last Name <span class="required">*</span></label>
                                                <input placeholder="" type="text" name="txtlast" value="<?php echo $dlast ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <label>Address <span class="required">*</span></label>
                                                <input value="<?php echo $data['adds'] ?>" type="text" name="txtadds" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <input value="<?php echo $data['street'] ?>" type="text" name="txtstreet" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <label>Town / City <span class="required">*</span></label>
                                                <input type="text" value="<?php echo $data['town'] ?>" name="txttown" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Postcode / Zip <span class="required">*</span></label>
                                                <input value="<?php echo $data['pin'] ?>" type="text" name="txtpin" maxlength="6" onkeydown="return /[0-9]/i.test(event.key)" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Email Address <span class="required">*</span></label>
                                                <input placeholder="" type="email" value="<?php echo $data['email'] ?>" name="txtemail" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Phone  <span class="required">*</span></label>
                                                <input type="text" value="<?php echo $data['mob'] ?>" name="txtph" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        }
                                    ?>

                                </div>
                            </form>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="your-order">
                                <h3>Your order</h3>
                                <div class="your-order-table table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="cart-product-name">Product</th>
                                                <th class="cart-product-total">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                            if(isset($_SESSION["userlogin"]))
                                            {
                                                $uid=$_SESSION["userid"];
                                                $qry="select cart.pid,cart.qty,cart.rate,products.name from cart inner join products on 
                                                cart.pid=products.id where cart.userid='$uid' and cart.status=1";
                                                $rs=mysqli_query($conn,$qry);
                                                while($row=mysqli_fetch_array($rs))
                                                {
                                        ?>
                                            <tr class="cart_item">
                                              <td class="cart-product-name"> <?php echo $row['name'] ?><strong class="product-quantity"> × <?php echo $row['qty'] ?></strong></td>
                                              <td class="cart-product-total"><span class="amount">₹<?php echo $row['rate'] ?></span></td>  
                                            </tr>
                                        <?php
                                                }
                                            }
                                            else
                                            {
                                                $qry="select cart.pid,cart.qty,cart.total,products.name from cart inner join products on 
                                                cart.pid=products.id where cart.userid=0 and cart.status=1";
                                                $rs=mysqli_query($conn,$qry);
                                                while($row=mysqli_fetch_array($rs))
                                                {                                                
                                        ?>
                                             <tr class="cart_item">
                                              <td class="cart-product-name"> <?php echo $row['name'] ?><strong class="product-quantity"> × <?php echo $row['qty'] ?></strong></td>
                                              <td class="cart-product-total"><span class="amount">₹<?php echo $row['total'] ?></span></td>  
                                            </tr>
                                        <?php
                                                }
                                            }
                                        ?>                                       
                                        </tbody>
                                        <tfoot>
                                        <?php
                                            if(isset($_SESSION["userlogin"]))
                                            {
                                                $uid1=$_SESSION["userid"];
                                                $q1="select sum(total) as amtt from cart where userid='$uid1' and status=1";
                                                $rr=mysqli_query($conn,$q1);
                                                $rww=mysqli_fetch_array($rr);
                                        ?>
                                            <tr class="cart-subtotal">
                                                <th>Cart Subtotal</th>
                                                <td><span class="amount">₹<?php echo number_format($rww['amtt']) ?></span></td>
                                            </tr>
                                            <tr class="order-total">
                                                <th>Order Total</th>
                                                <td><strong><span class="amount">₹<?php echo number_format($rww['amtt']) ?></span></strong></td>
                                            </tr>
                                        <?php
                                            }
                                            else
                                            {
                                                $q1="select sum(amt) as amtt from cart where userid=0 and status=1";
                                                $rr=mysqli_query($conn,$q1);
                                                $rww=mysqli_fetch_array($rr);   
                                                $pubamt=$rww['amtt'];                                             
                                        ?>
                                            <tr class="cart-subtotal">
                                                <th>Cart Subtotal</th>
                                                <td><span class="amount">₹<?php echo number_format($rww['amtt']) ?></span></td>
                                            </tr>
                                            <tr class="order-total">
                                                <th>Order Total</th>
                                                <td><strong><span class="amount">₹<?php echo number_format($rww['amtt']) ?></span></strong></td>
                                            </tr>
                                        <?php
                                            }
                                        ?>                                        
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <div class="payment-method">
                                    <div class="payment-accordion">
                                        
                                        <div class="order-button-payment">
                                            <form action="#" method="post">
                                                <?php 
                                                    if(isset($_SESSION["userlogin"]))
                                                    {
                                                        $uid=$_SESSION["userid"];
                                                        $qq="select sum(total) as ammt from cart where userid='$uid' and status=1";
                                                        $rss=mysqli_query($conn,$qq);
                                                        $rww=mysqli_fetch_array($rss);
                                                        $tt = $rww['ammt'];
                                                        if($tt > 0)
                                                        {
                                                ?>
                                                <input value="Place order" type="submit" name="order">
                                                <?php }} ?>
                                            </form>
                                        </div>
                                        
                                    </div>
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
    window.location.href = "payment.php"; // change this to your page
});
    </script>
<?php endif; ?>

<?php
    include "footer.php";
?>