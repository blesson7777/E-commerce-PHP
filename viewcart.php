<?php
    include "header.php";
    include "connection.php";

    if(!isset($_SESSION["userlogin"]))
    {
        $redirect_url = $_SERVER['REQUEST_URI'];
        echo "<script>window.location='login.php?redirect=" . urlencode($redirect_url) . "';</script>";
        exit;
    }

?>
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li class="active">Shopping Cart</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="Shopping-cart-area pt-60 pb-60">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <form action="#">
                                <div class="table-content table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="li-product-remove">remove</th>
                                                <th class="li-product-thumbnail">images</th>
                                                <th class="cart-product-name">Product</th>
                                                <th class="li-product-price">Unit Price</th>
                                                <th class="li-product-price">Quantity</th>
                                                <th class="li-product-subtotal">Total</th>
                                                <th class="li-product-remove">edit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                            $uid=$_SESSION["userid"];
                                            $qry="select cart.pid,cart.cartid as cartid,cart.qty,cart.total,cart.rate,products.* from cart inner join products on 
                                            cart.pid=products.id where cart.userid='$userid' and cart.status=1";
                                            $rs=mysqli_query($conn,$qry);
                                            while($row=mysqli_fetch_array($rs))
                                            {
                                            ?>                                           
                                            <tr>
                                                <td class="li-product-remove"><a href="deletecart.php?cartid=<?php echo $row['cartid'] ?>"><i class="fa fa-times"></i></a></td>
                                                <td class="li-product-thumbnail"><a href="#"><img width="150px" height="150px" src="products/<?php echo $row['img'] ?>" alt="Li's Product Image"></a></td>
                                                <td class="li-product-name"><a href="#"><?php echo $row['name'] ?></a>
                                                <br><small><?php echo $row['cat'] ?></small>
                                                </td>
                                                <td class="li-product-price"><span class="amount"><?php echo $row['rate'] ?></span></td>
                                                <td class="li-product-price"><span class="amount"><?php echo $row['qty'] ?></span></td>
                                                <td class="product-subtotal"><span class="amount"><?php echo $row['total'] ?></span></td>
                                                <td class="li-product-remove"><a href="editcart.php?id=<?php echo $row['id'] ?>&cartid=<?php echo $row['cartid'] ?>"><i class="fa fa-edit"></i></a></td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="coupon-all">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-5 ml-auto">
                                        <div class="cart-page-total">
                                            <h2>Cart totals</h2>
                                            <?php
                                                if(isset($_SESSION["userlogin"]))
                                                {
                                                    $uid=$_SESSION["userid"];
                                                    $qq="select sum(total) as ammt from cart where userid='$uid' and status=1";
                                                    $rss=mysqli_query($conn,$qq);
                                                    $rww=mysqli_fetch_array($rss);
                                                    $tt = $rww['ammt'];
                                            ?>
                                            <ul>
                                                <li>Total <span>₹<?php echo number_format($rww['ammt'],2) ?></span></li>
                                            </ul>
                                            <?php if($tt>0) { ?>
                                            <a href="checkout.php">Proceed to checkout</a>
                                            <?php
                                            }}
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
<?php
    include "footer.php";
?>