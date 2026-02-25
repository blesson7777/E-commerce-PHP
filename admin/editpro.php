<?php
    include "adminheader.php";
    include "../connection.php";

    $pid = $_GET['id'];

    $q1="select * from products where id='$pid'";
    $r1 = mysqli_query($conn,$q1);
    $d1 = mysqli_fetch_assoc($r1);

    if(isset($_POST['save']))
    {
        $name=$_POST['name'];
        $code=$_POST['code'];
        $cat=$_POST['category'];
        $fabric=$_POST['fabric'];
        $garment=$_POST['garment'];
        $des=$_POST['des'];
        //$image=$_POST['image'];

        //----------------
        if($_FILES['file1']['size'] == 0)
        {
            $filename = $_POST['image'];
        }
        else
        {
            $filename = $_FILES['file1']['name'];
            $path = "../products/";
            move_uploaded_file($_FILES['file1']['tmp_name'],$path.$filename);
        }

        //----------------

        $sql="update products set code='$code',name='$name',cat=$cat',fabric='$fabric',garment='$garment',des='$des',img='$filename' where id='$pid'";

        mysqli_query($conn,$sql);
        echo "<script>alert('Product Updated.');</script>";

    }
?>

<div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">Edit Products</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">View</a></li>
                  <li class="breadcrumb-item"><a href="#">Products</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Products</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Product Information</h4>
                    <p class="card-description"></p>
                    <form class="forms-sample" method="post" action="#" enctype="multipart/form-data">
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <label for="exampleInputName1">Product Code</label>
                                <input type="text" class="form-control" id="exampleInputName1" name="code" value="<?php echo $d1['code'] ?>">
                            </div>
                            <div class="col-md-8">
                                <label for="exampleInputEmail3">Product Name</label>
                                <input type="text" class="form-control" id="exampleInputEmail3" name="name" value="<?php echo $d1['name'] ?>">
                            </div>   
                        </div> 
                        <div class="row mb-2">               
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Category</label>
                                <select class="form-control" name="category">
                                    <option value="<?php echo $d1['cat'] ?>"><?php echo $d1['cat'] ?></option>
                                    <option value="Saree">Saree</option>
                                    <option value="Churidar Tops">Churidar Tops</option>
                                    <option value="Crop Tops">Crop Tops</option>
                                    <option value="Blouses">Blouses</option>
                                    <option value="Cord Sets">Cord Sets</option>
                                    <option value="Jeans">Jeans</option>
                                    <option value="Skirts">Skirts</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Fabric</label>
                                <select class="form-control" name="fabric">
                                    <option value="<?php echo $d1['fabric'] ?>"><?php echo $d1['fabric'] ?></option>
                                    <option value="Cotton">Cotton</option>
                                    <option value="Linen">Linen</option>
                                    <option value="Silk">Silk</option>
                                    <option value="Woolen">Woolen</option>
                                    <option value="Polyster">Polyster</option>
                                    <option value="Georgette">Georgette</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Garment Wash</label>
                                <select class="form-control" name="garment">
                                    <option value="<?php echo $d1['garment'] ?>"><?php echo $d1['garment'] ?></option>
                                    <option value="Machine">Machine</option>
                                    <option value="Handwash">Handwash</option>
                                    <option value="Dry Clean">Dry Clean</option>
                                    <option value="All Applicable">All Applicable</option>
                                </select>
                            </div>
                        </div>  
                    <div class="row mb-2"> 
                        <div class="col-md-8">
                            <label for="exampleInputCity1">Description</label>
                            <input type="text" class="form-control" id="exampleInputCity1" name="des" value="<?php echo $d1['des'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="exampleInputCity1">Image</label>
                            <input type="hidden" value="<?php echo $d1['img'] ?>" name="image">
                            <input type="file" class="form-control" id="exampleInputCity1" name="file1" required>
                        </div> 
                    </div>
                                          
                      <button type="submit" class="btn btn-primary mr-2" name="save">Update</button>
                      
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>

<?php
    include "adminfooter.php";
?>
