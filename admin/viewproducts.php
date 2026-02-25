<?php

    include "adminheader.php";
    include "../connection.php";

?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> View Products </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">View</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
              </nav>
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
                          <th> Name </th>
                          <th> Category </th>
                          <th> Fabric </th>
                          <th> Wash</th>
                          <th> Image</th>
                          <th> </th>
                        </tr>
                      </thead>
                      <?php
                        $r=0;
                        $qry="select * from products where sts=1";
                        $rs=mysqli_query($conn,$qry);
                        while($row=mysqli_fetch_array($rs))
                        {
                            $r+=1;

                      ?>
                      <tbody>
                        <tr>
                          <td> <?php echo $r; ?> </td>
                          <td> <?php echo $row['name'] ?> </td>
                          <td> <?php echo $row['cat'] ?> </td>
                          <td><?php echo $row['fabric'] ?></td>
                          <td><?php echo $row['garment'] ?></td>
                          <td><img src="../products/<?php echo $row['img'] ?>"></td>
                          <td><a href="editpro.php?id=<?php echo $row['id'] ?>">Edit</a> | <a href="delnot.php?id=<?php echo $row['id'] ?>">Delete</a></td>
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