<?php
    include "adminheader.php";
    include "../connection.php";

    /*$sql="select count(sid) as seller from seller where status=1";
    $rs=mysqli_query($conn,$sql);
    $data=mysqli_fetch_array($rs);

    $sql1="select count(pid) as products from product where status=0";
    $rs1=mysqli_query($conn,$sql1);
    $data1=mysqli_fetch_array($rs1);

    $sql2="select count(userid) as user from register where status=1";
    $rs2=mysqli_query($conn,$sql2);
    $data2=mysqli_fetch_array($rs2);*/
?>

<div class="main-panel">
          <div class="content-wrapper">
            <div class="row" id="proBanner">
            </div>
            <div class="d-xl-flex justify-content-between align-items-start">
              <h2 class="text-dark font-weight-bold mb-2"> Overview dashboard </h2>
              <div class="d-sm-flex justify-content-xl-between align-items-center mb-2">
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="d-sm-flex justify-content-between align-items-center transaparent-tab-border {">
                  <ul class="nav nav-tabs tab-transparent" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link" id="home-tab" data-toggle="tab" href="#" role="tab" aria-selected="true"></a>
                    </li>
                  </ul>
                </div>
             
                <div class="tab-content tab-transparent-content">
                  <div class="tab-pane fade show active" id="business-1" role="tabpanel" aria-labelledby="business-tab">
                    <div class="row">
                      <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body text-center">
                            <h5 class="mb-2 text-dark font-weight-normal">Products</h5>
                            <h2 class="mb-4 text-dark font-weight-bold"><?php #echo $data1['products']; ?> </h2>
                            <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent"></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body text-center">
                            <h5 class="mb-2 text-dark font-weight-normal">Customers</h5>
                            <h2 class="mb-4 text-dark font-weight-bold"><?php #echo $data2['user']; ?></h2>
                            <div class="dashboard-progress dashboard-progress-2 d-flex align-items-center justify-content-center item-parent"></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-3  col-lg-6 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body text-center">
                            <h5 class="mb-2 text-dark font-weight-normal">Sellers</h5>
                            <h2 class="mb-4 text-dark font-weight-bold"><?php #echo $data['seller']; ?></h2>
                            <div class="dashboard-progress dashboard-progress-3 d-flex align-items-center justify-content-center item-parent"></div>
                          </div>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

<?php
    include "adminfooter.php";
?>