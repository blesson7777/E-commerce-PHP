<?php

    include "adminheader.php";
    include "../connection.php";

?>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> View Messages </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">View</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Messages</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Message Details</h4>
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th> # </th>
                          <th> Name </th>
                          <th> E-Mail </th>
                          <th> Subject </th>
                          <th> Message</th>
                          <th> Action</th>
                        </tr>
                      </thead>
                      <?php
                        $r=0;
                        $qry="select * from contact";
                        $rs=mysqli_query($conn,$qry);
                        while($row=mysqli_fetch_array($rs))
                        {
                            $r+=1;

                      ?>
                      <tbody>
                        <tr>
                          <td> <?php echo $r; ?> </td>
                          <td> <?php echo $row['nm'] ?> </td>
                          <td> <?php echo $row['email'] ?> </td>
                          <td><?php echo $row['sub'] ?></td>
                          <td><?php echo $row['msg'] ?></td>
                          <td><a href="delmsg.php?id=<?php echo $row['id'] ?>">Delete</a></td>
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