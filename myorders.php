<?php
    include "header.php";
    include "connection.php";

    $uid=$_SESSION["userid"];
?>
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li class="active">My Orders</li>
                        </ul>
                    </div>
                </div>
            </div>
    <div class="checkout-area pt-60 pb-30">
        <div class="container">
            <div class="row">
            <div class="col-lg-12 col-12">
                            <div class="your-order">
                                <h3>My Orders</h3>
                                <div class="your-order-table table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="cart-product-name">Sl No</th>
                                                <th class="cart-product-name">Date</th>
                                                <th class="cart-product-name">Order No</th>
                                                <th class="cart-product-total">Amount</th>
                                                <th class="cart-product-total">Status</th>
                                                <th class="cart-product-total">View</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                                $r=0;
                                                $amt=0;
                                                $qry="select oid,orderno,dt,status from orders where status>1 and userid='$uid'";
                                                $result=mysqli_query($conn,$qry);
                                                while($row=mysqli_fetch_array($result))
                                                {
                                                    $r=$r+1;
                                                    $onn=$row['orderno'];
                                                    #$ouid=$row['uid'];
                                                    $qry2="select sum(total) as amt from cart where cart.orderno='$onn'";
                                                    $result2=mysqli_query($conn,$qry2);
                                                    $row2=mysqli_fetch_array($result2);
                                                    $amt+=$row2['amt'];

                                                    $qry3="select name from register where uid='$uid'";
                                                    $result3=mysqli_query($conn,$qry3);
                                                    $row3=mysqli_fetch_array($result3);
                                        ?>
                                            <tr class="cart_item">
                                                <td class="cart-product-name"> <?php echo $r ?></td>
                                              <td class="cart-product-name"> <?php echo $row['dt'] ?></td>
                                              <td class="cart-product-name"> <?php echo $row['orderno'] ?></td>
                                              <td class="cart-product-name"> ₹<?php echo $row2['amt'] ?></td>
                                              <?php 
                                                    $sts = $row['status'];
                                                    if($sts == 2)
                                                    {
                                              ?>
                                                <td class="cart-product-name">Order Placed.</td>
                                                <?php 
                                                    }
                                                    elseif($sts == 3)
                                                    {
                                              ?>
                                                <td class="cart-product-name">Order Processed.</td>         
                                                <?php 
                                                    }
                                                    elseif($sts == 4)
                                                    {
                                              ?>
                                                <td class="cart-product-name">Order Shipped.</td>   
                                                <?php 
                                                    }
                                                    elseif($sts == 5)
                                                    {
                                              ?>
                                                <td class="cart-product-name">Order Delivered.</td> 
                                                <?php 
                                                    }
                                                    elseif($sts == 100)
                                                    {
                                              ?>
                                                <td class="cart-product-name">Order Cancelled.</td>                                                                                                                                                                                          
                                              <?php } ?>
                                              <?php
                                                if($amt>0)
                                                {
                                              ?>
                                              <td class="cart-product-name"> 
                                                <a href="viewmodetails.php?ono=<?php echo $row['orderno'] ?>">View</a>
                                              </td>
                                                <?php
                                                    }
                                              ?>
                                            </tr>
                                        <?php
                                                }
                                        ?>                                       
                                        </tbody>
                                        <tfoot> 
                                        <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <th>Total Amount</th>
                                                <td><strong><span class="amount">₹<?php echo number_format($amt) ?></span></strong></td>
                                        </tr>  
                                        <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <th>Cancelled Amount</th>
                                                <?php 
                                                    $a1 = "select sum(total) as camt from orders where userid='$uid' and status=100";
                                                    $r1 = mysqli_query($conn,$a1);
                                                    $d1 = mysqli_fetch_assoc($r1);
                                                    $camt = $d1['camt'];
                                                ?>
                                                <td><strong><span class="amount">₹<?php echo number_format($camt) ?></span></strong></td>
                                        </tr> 
                                        <tr class="order-total">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <th>Balance</th>
                                                <td><strong><span class="amount">₹<?php echo number_format($amt - $camt) ?></span></strong></td>
                                        </tr>                                                                                                                      
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
            </div>
        </div>
    </div>

<?php
    include "footer.php";
?>