<?php
    include "adminheader.php";
    include "../connection.php";

    $orderno = $_GET['orderno'];
    $message = "";
    $showModal = false;

    if(isset($_POST['save']))
    {
        $qry ="update orders set status=3 where orderno='$orderno'";
        mysqli_query($conn,$qry);
        $message = "Order Processed.";
        //echo "<script>alert('');</script>";
        $showModal = true;
    }
?>

<div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">Order Details</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Orders</a></li>
                  <li class="breadcrumb-item"><a href="neworders.php">New Orders</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Order Details</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">User Information</h4>
                    <p class="card-description"></p>
                    <form>
                        <?php
                            $q1 = "select register.*,cart.cartid from register join cart on register.uid=cart.userid where cart.orderno='$orderno'";
                            $r1 = mysqli_query($conn,$q1);
                            $d1 = mysqli_fetch_assoc($r1);
                        ?>
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label for="exampleInputEmail3">Customer Name</label>
                                <input type="text" class="form-control" value="<?php echo $d1['name'] ?>" readonly>
                            </div> 
                            <div class="col-md-6">
                                <label for="exampleInputCity1">E-Mail</label>
                                <input type="text" class="form-control" value="<?php echo $d1['email'] ?>" readonly>
                            </div>  
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-8">
                                <label for="exampleInputCity1">Address</label>
                                <input type="text" class="form-control" value="<?php echo $d1['adds'] ?>" readonly>
                            </div>  
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Mobile</label>
                                <input type="text" class="form-control" value="<?php echo $d1['mob'] ?>" readonly>
                            </div>                                                                                   
                        </div> 
                        <div class="row mb-2">               
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Street</label>
                                <input type="text" class="form-control" value="<?php echo $d1['street'] ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Town</label>
                                <input type="text" class="form-control" value="<?php echo $d1['town'] ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Pin</label>
                                <input type="text" class="form-control" value="<?php echo $d1['pin'] ?>" readonly>
                            </div>
                        </div>  
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Product Details</h4>
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th> # </th>
                          <th> Code </th>
                          <th> Name </th>
                          <th> Fit </th>
                          <th> Color</th>
                          <th> Qty</th>
                          <th> Rate</th>
                          <th> Total</th>
                        </tr>
                      </thead>
                      <?php
                        $r=0;
                        $qry="select cart.qty,cart.rate,cart.total,cart.cartid,products.code,products.name,products.cat,
                        info.size,info.fit,info.color from cart join products on cart.pid=products.id join info on cart.infoid=info.id where 
                        cart.orderno='$orderno'";
                        $rs=mysqli_query($conn,$qry);
                        while($row=mysqli_fetch_array($rs))
                        {
                            $r+=1;

                      ?>
                      <tbody>
                        <tr>
                          <td> <?php echo $r; ?> </td>
                          <td> <?php echo $row['code'] ?> </td>
                          <td> <?php echo $row['name'] ?> <br><br>Category :  <?php echo $row['cat'] ?></td>
                          <td><?php echo $row['fit'] ?></td>
                          <td><?php echo $row['color'] ?></td>
                          <td><?php echo $row['qty'] ?></td>
                          <td><?php echo $row['rate'] ?></td>
                          <td><?php echo $row['total'] ?></td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

            </div>  
            
            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form action="#" method="post">
                                <button type="submit" class="btn btn-primary mr-2" name="save">Process Order</button>
                            </form>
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
<script src="assets/js/bootstrap.bundle.min.js"></script>

<?php if ($showModal): ?>
    <script>
    var myModal = new bootstrap.Modal(document.getElementById('alertModal'));
    myModal.show();
    document.getElementById('okBtn').addEventListener('click', function() {
    window.location.href = "neworders.php"; // change this to your page
});
    </script>
<?php endif; ?>
<?php
    include "adminfooter.php";
?>
