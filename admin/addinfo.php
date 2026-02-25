<?php
    include "adminheader.php";
    include "../connection.php";

    $msg = "";

    if(isset($_POST['save']))
    {
        $pid=$_POST['products'];
        $size=$_POST['size'];
        $fit=$_POST['fit'];
        $color=$_POST['color'];
        $original=$_POST['original'];
        $discount=$_POST['discount'];

        $sql="insert into info(pid,size,fit,color,original,discount) values ('$pid',
        '$size','$fit','$color','$original','$discount')";

        mysqli_query($conn,$sql);

        //----------------
        
        $path = "../products/";
        //move_uploaded_file($_FILES['file1']['tmp_name'],$path.$filename);

        foreach($_FILES['file1']['tmp_name'] as $key => $tmp_name)
        {
          $filename = $_FILES['file1']['name'][$key];
          $temp = $_FILES['file1']['tmp_name'][$key];
          $newname = time()."_".$filename;
          move_uploaded_file($_FILES['file1']['tmp_name'][$key],$path.$newname);

          $q1="insert into images(pid,img) values('$pid','$newname')";
          mysqli_query($conn,$q1);
        }

        //----------------
        $msg = "More Information Added.";
        //echo "<script>alert('More Information Added.');</script>";

    }
?>
<style>
  .alert{
    background-color:#4CAF50;
    color:white;
    padding:15px;
    border-radius:5px;
    margin:15px 0;
    opacity:1;
    transition:opacity 1s ease-out;
  }
  .alert.hide{
    opacity:0;
  }
</style>
<div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">Add More Info</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Files</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add More Info</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">More Product Information</h4>
                    <?php if($msg): ?>
                    <div class="alert" id="alertbox"><?php echo $msg; ?></div>
                    <script>
                      setTimeout(() => {
                        document.getElementById('alertbox').style.display='none';
                      },3000);
                    </script>
                    <?php endif; ?>
                    <p class="card-description"></p>
                    <form class="forms-sample" method="post" action="#" enctype="multipart/form-data">
                        <div class="row mb-2">
                            <div class="col-md-7">
                                <label for="exampleInputEmail3">Product Name</label>
                                <select class="form-control" name="products" id="products">
                                  <?php
                                    $s1 = "select id,name from products where sts=1";
                                    $rs1 = mysqli_query($conn,$s1);
                                    while($r1 = mysqli_fetch_array($rs1))
                                    {
                                  ?>
                                    <option value="<?php echo $r1['id'] ?>"><?php echo $r1['name'] ?></option>
                                  <?php } ?>
                                </select>
                            </div> 
                            <div class="col-md-1">
                                <label for="exampleInputCity1">Size</label>
                                <select class="form-control" name="size">
                                    <option value="NA">NA</option>
                                    <option value="XS">XS</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="XXL">XXL</option>
                                    <option value="XXXL">XXXL</option>
                                    <option value="Onesize">Onesize</option>
                                </select>
                            </div>  
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Fit</label>
                                <select class="form-control" name="fit">
                                    <option value="NA">NA</option>
                                    <option value="Regular Fit">Regular Fit</option>
                                    <option value="Slim Fit">Slim Fit</option>
                                    <option value="Mom Fit">Mom Fit</option>
                                    <option value="Tapered Fit">Tapered Fit</option>
                                    <option value="Skinny Fit">Skinny Fit</option>
                                    <option value="Boyfriend Fit">Boyfriend Fit</option>
                                    <option value="Relaxed Fit">Relaxed Fit</option>
                                    <option value="Staright Fit">Staright Fit</option>
                                    <option value="Super Skinny Fit">Super Skinny Fit</option>
                                </select>
                            </div>                                                        
                        </div> 
                        <div class="row mb-2">               
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Color</label>
                                <select class="form-control" name="color">
                                    <option value="Red">Red</option>
                                    <option value="Green">Green</option>
                                    <option value="Blue">Blue</option>
                                    <option value="Black">Black</option>
                                    <option value="White">White</option>
                                    <option value="Maroon">Maroon</option>
                                    <option value="Burgundy">Burgundy</option>
                                    <option value="Brown">Brown</option>
                                    <option value="Light Blue">Light Blue</option>
                                    <option value="Beige">Beige</option>
                                    <option value="Cream">Cream</option>
                                    <option value="Gold">Gold</option>
                                    <option value="Lavender">Lavender</option>
                                    <option value="Teal">Teal</option>
                                    <option value="Khaki">Khaki</option>
                                    <option value="Coral">Coral</option>
                                    <option value="Copper">Copper</option>
                                    <option value="Bronze">Bronze</option>
                                    <option value="Silver">Silver</option>
                                    <option value="Rust">Rust</option>
                                    <option value="Steel">Steel</option>
                                    <option value="Violet">Violet</option>
                                    <option value="Yellow">Yellow</option>
                                    <option value="Rose">Rose</option>
                                    <option value="Pink">Pink</option>
                                    <option value="Purple">Purple</option>
                                    <option value="Off White">Off White</option>
                                    <option value="Multi">Multi</option>
                                    <option value="Lime Green">Lime Green</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Original Price</label>
                                <input type="text" class="form-control" id="exampleInputCity1" name="original" required>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Discount Price</label>
                                <input type="text" class="form-control" id="exampleInputCity1" name="discount" required>
                            </div>
                        </div>  
                    <div class="row mb-2"> 
                        <div class="col-md-4">
                            <label for="exampleInputCity1">More Images (Max 5 Images)</label>
                            <input type="file" class="form-control" id="exampleInputCity1" name="file1[]" multiple required>
                        </div> 
                    </div>
                                          
                      <button type="submit" class="btn btn-primary mr-2" name="save">Submit</button>
                      
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>

<?php
    include "adminfooter.php";
?>
