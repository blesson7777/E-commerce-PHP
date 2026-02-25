<?php

    include "adminheader.php";
    include "../connection.php";

?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> View Shipped Orders </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Orders</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Shipped Orders</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Order Details</h4>
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th> # </th>
                          <th> Date </th>
                          <th> Order No </th>
                          <th> User </th>
                          <th> Amount</th>
                          <th> </th>
                        </tr>
                      </thead>
                      <?php
                        $r=0;
                        $qry="select orders.*,register.name from orders join register on orders.userid=register.uid where orders.status=4";
                        $rs=mysqli_query($conn,$qry);
                        if (mysqli_num_rows($rs) > 0){
                            while($row=mysqli_fetch_array($rs))
                            {
                                $r+=1;

                            ?>
                            <tbody>
                                <tr>
                                <td> <?php echo $r; ?> </td>
                                <td> <?php echo $row['dt'] ?> </td>
                                <td> <?php echo $row['orderno'] ?> </td>
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['total'] ?></td>
                                <td><a href="shipcode.php?orderno=<?php echo $row['orderno'] ?>">Deliver Order</a></td>
                                </tr>
                            <?php }} else {
                            ?>
                                <tr>
                                    <td colspan="6"> No orders found. </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                    </table>
                  </div>
                </div>
              </div>

            </div>
          </div>
<?php
    include "adminfooter.php";
?>