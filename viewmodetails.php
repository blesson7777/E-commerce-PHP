<?php
    include "header.php";
    include "connection.php";

    $orderno=$_GET['ono'];
    $message = "";
    $showModal = false;

    $sql = "SELECT status FROM orders WHERE orderno='$orderno'";
    $result = mysqli_query($conn, $sql);
    $order = mysqli_fetch_assoc($result);
    $currentStatus = (int)$order['status'];

    $statuses = [
        2 => "Order Placed",
        3 => "Processed",
        4 => "Shipped",
        5 => "Delivered"
    ];

    if ($currentStatus == 100) {
    $statuses = [
        2 => "Order Placed",
        100 => "Cancelled"
    ];
    }
    
    $totalSteps = count($statuses) - 1; // 3 transitions
    $currentIndex = array_search($currentStatus, array_keys($statuses));
    $progressPercent = ($currentIndex / $totalSteps) * 100;

    if(isset($_POST['cancel']))
    {
        $q1="update orders set status=100 where orderno='$orderno'";
        mysqli_query($conn,$q1);
        $message = "Order cancelled.";
        $showModal = true;        
    }

?>
<style>
    .progress-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    margin: 40px auto;
    width: 80%;
    }

    .progress-container::before {
    content: '';
    position: absolute;
    top: 15px; /* aligns with circle center */
    left: 0;
    width: 100%;
    height: 4px;
    background: #ffffffff;  /* default grey line */
    transform: translateY(-50%);
    /*z-index: -1;*/
    }

    .progress-bar {
    position: absolute;
    top: 15px;
    left: 0;
    height: 4px;
    background: green;
    transform: translateY(-50%);
    /*z-index: -1;*/
    transition: width 0.3s ease;
    }

    .step {
    text-align: center;
    width: 25%;
    position: relative;
    z-index: 3;
    }

    .step .circle {
    width: 30px;
    height: 30px;
    background: #ccc;
    border-radius: 50%;
    margin: auto;
    line-height: 30px;
    color: white;
    }

    .step.active .circle {
    background: green;
    }

    .step p {
    margin-top: 10px;
    font-size: 14px;
    }
</style>
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li><a href="myorders.php">My Orders</a></li>
                            <li class="active">View Order Details</li>
                        </ul>
                    </div>
                </div>
            </div>
    <div class="checkout-area pt-60 pb-30">
        <div class="container">
            <div class="row">
            <div class="col-lg-12 col-12">
                            <div class="your-order">
                                <h3>Order Details - Order No : <?php echo $orderno ?></h3>

                                <div class="progress-container">
                                <div class="progress-bar" style="width: <?php echo $progressPercent; ?>%;"></div>

                                <?php foreach ($statuses as $key => $status): ?>
                                    <?php 
                                        // Default colors/icons
                                        $circleColor = "#ccc";
                                        $icon = "";

                                        if ($key <= $currentStatus && $key != 100) {
                                            $circleColor = "green";
                                            $icon = "✔";
                                        }

                                        if ($key == 100) { // Cancel step
                                            $circleColor = "red";
                                            $icon = "✖";
                                        }
                                    ?>
                                    <div class="step">
                                        <div class="circle" style="background: <?php echo $circleColor; ?>">
                                        <?php echo $icon; ?>
                                        </div>
                                        <p><?php echo $status; ?></p>
                                    </div>
                                <?php endforeach; ?>
                                </div> 

                                <div class="your-order-table table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="cart-product-name">Sl No</th>
                                                <th class="cart-product-name">Product Name</th>
                                                <th class="cart-product-name">Quantity</th>
                                                <th class="cart-product-total">Rate</th>
                                                <th class="cart-product-total">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                                $uid=$_SESSION["userid"];
                                                $r=0;
                                                $amtt=0;
                                                $qry="select cart.pid,cart.qty,cart.rate,cart.total,products.name from cart inner join products on 
                                                cart.pid=products.id where cart.orderno='$orderno'";
                                                $rs=mysqli_query($conn,$qry);
                                                while($row=mysqli_fetch_array($rs))
                                                {
                                                    $r+=1;
                                                    $amtt+=$row['rate'];
                                        ?>
                                            <tr class="cart_item">
                                              <td class="cart-product-name"> <?php echo $r ?></td>
                                              <td class="cart-product-name"> <?php echo $row['name'] ?></td>
                                              <td class="cart-product-name"> <?php echo $row['qty'] ?></td>
                                              <td class="cart-product-name"> ₹<?php echo $row['rate'] ?></td>
                                              <td class="cart-product-name"> ₹<?php echo $row['total'] ?></td>
                                            </tr>
                                        <?php
                                                }
                                        ?>                                       
                                        </tbody>
                                        <tfoot> 
                                        <tr class="order-total">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <th>Order Total</th>
                                                <td><strong><span class="amount">₹<?php echo number_format($amtt) ?></span></strong></td>
                                                <br>
                                        </tr> 
                                          
                                       
                                        </tfoot>
                                    </table>
                                    <?php
                                        $q1 = "select * from orders where orderno='$orderno'";
                                        $r1 = mysqli_query($conn,$q1);
                                        $d1 = mysqli_fetch_assoc($r1);
                                        $sts = $d1['status'];
                                        if($sts==2)
                                        {
                                    ?>
                                    <form action="#" method="post">
                                            <div class="col-md-12">
                                                <button class="register-button mt-0" name="cancel" type="submit">Cancel</button>
                                            </div>
                                        </form>  
                                    <?php } ?>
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
    window.location.href = "myorders.php"; // change this to your page
});
    </script>
<?php endif; ?>
<?php
    include "footer.php";
?>