<?php
    include "header.php";
    include "connection.php";

    if(isset($_POST['btnlogin']))
    {
        $unm=$_POST['txtusername'];
        $upw=$_POST['txtupw'];

        $q="select * from register where email='$unm' and pw='$upw'";
        $rs=mysqli_query($conn,$q);
        $rw=mysqli_fetch_array($rs);
        $count = mysqli_num_rows($rs);

        if($count > 0)
        {
            $_SESSION["userlogin"]=1;
            $_SESSION["userid"]=$rw['uid'];
            $_SESSION["username"]=$rw['name'];

            if(isset($_GET['redirect']) && !empty($_GET['redirect']))
            {
                echo "<script>window.location='" . $_GET['redirect'] . "';</script>";
            }
            else
            {
                echo "<script> window.location='index.php';</script>";
            }
        }
        else
        {
            echo "<script> alert('Invalid User Credentials.');</script>";
        }
    }
?>

<div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li class="active">Login</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Li's Breadcrumb Area End Here -->
            <!-- Begin Login Content Area -->
            <div class="page-section mb-60">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-xs-12 col-lg-6 mb-30">
                            <!-- Login Form s-->
                            <form action="#" method="post">
                                <div class="login-form">
                                    <h4 class="login-title">Login</h4>
                                    <div class="row">
                                        <div class="col-md-12 col-12 mb-20">
                                            <label>Email Address*</label>
                                            <input class="mb-0" type="email" placeholder="Email Address" name="txtusername" required="">
                                        </div>
                                        <div class="col-12 mb-20">
                                            <label>Password</label>
                                            <input class="mb-0" type="password" placeholder="Password" name="txtupw" required="">
                                        </div>

                                        <div class="col-md-12">
                                            <button class="register-button mt-0" name="btnlogin">Login</button>
                                        </div>
                                        <div class="col-md-4 mt-10 mb-20 text-left">
                                            Don't have an account?
                                            <a href="register.php"> Register Now</a>
                                        </div>                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

<?php
    include "footer.php";
?>