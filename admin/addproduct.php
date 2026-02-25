<?php
    include "adminheader.php";
    include "../connection.php";

    $message = "";
    $showModal = false;

    if(isset($_POST['save']))
    {
        $name=$_POST['name'];
        $code=$_POST['code'];
        $cat=$_POST['category'];
        $fabric=$_POST['fabric'];
        $garment=$_POST['garment'];
        $des=$_POST['des'];

        //----------------
        
        $filename = $_FILES['file1']['name'];
        $path = "../products/";
        move_uploaded_file($_FILES['file1']['tmp_name'],$path.$filename);

        //----------------

        $sql="insert into products(code,name,cat,fabric,garment,des,img,sts) values ('$code',
        '$name','$cat','$fabric','$garment','$des','$filename',1)";

        mysqli_query($conn,$sql);
        $message = "Product Added.";
        $showModal = true;        
        echo "<script>alert('Product Added.');</script>";

    }
?>

<div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">Add Products</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Files</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add Products</li>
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
                                <input type="text" class="form-control" id="exampleInputName1" name="code">
                            </div>
                            <div class="col-md-8">
                                <label for="exampleInputEmail3">Product Name</label>
                                <input type="text" class="form-control" id="exampleInputEmail3" name="name">
                            </div>   
                        </div> 
                        <div class="row mb-2">               
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Category</label>
                                <select class="form-control" name="category">
                                    <option value="Saree">Saree</option>
                                    <option value="Kurtis and Tunics Tops">Kurtis and Tunics Tops</option>
                                    <option value="Crop Tops">Crop Tops</option>
                                    <option value="Blouses">Blouses</option>
                                    <option value="Cord Sets">Cord Sets</option>
                                    <option value="Jeans">Jeans</option>
                                    <option value="Skirts">Skirts</option>
                                    <option value="Bottomwear">Bottomwear</option>
                                    <option value="Jacket">Jacket</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Fabric</label>
                                <select class="form-control" name="fabric">
                                    <option value="Cotton">Cotton</option>
                                    <option value="Linen">Linen</option>
                                    <option value="Silk">Silk</option>
                                    <option value="Woolen">Woolen</option>
                                    <option value="Polyster">Polyster</option>
                                    <option value="Georgette">Georgette</option>
                                    <option value="Chiffon">Chiffon</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="exampleInputCity1">Garment Wash</label>
                                <select class="form-control" name="garment">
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
                            <input type="text" class="form-control" id="exampleInputCity1" name="des" required>
                        </div>
                        <div class="col-md-4">
                            <label for="exampleInputCity1">Image</label>
                            <input type="file" class="form-control" id="exampleInputCity1" name="file1" required>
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
