<?php
    include "header.php";
    include "connection.php";
    #session_start();

    if(isset($_POST['btnregister']))
    {
        $fnm=$_POST['txtfnm'];
        $lnm=$_POST['txtlnm'];
        $email=$_POST['txtemail'];
        $mob=$_POST['txtmob'];
        $pw=$_POST['txtpw'];
        $cpw=$_POST['txtcpw'];
        $adds=$_POST['txtadds'];
        $town=$_POST['txttown'];
        $street=$_POST['txtstreet'];
        $pin=$_POST['txtpin'];
        $nm=$fnm." ".$lnm;
        //--------------------------------Thumb

        if($pw!=$cpw)
        {
            echo "<script> alert('Password Do Not Match.');window.location='register.php';</script>";
            return;
        }

        //---------------------------Mob Exists

        $m1="select * from register where mob='$mob'";
        $r1=mysqli_query($conn,$m1);
        $chk1=mysqli_fetch_array($r1);
        if($chk1['mob']==$mob)
        {
            echo "<script> alert('Mobile Number Exists.');window.location='register.php';</script>";
            return;
        }
        
        $qry="INSERT INTO `register`(`name`, `mob`,`email`,`pw`,`adds`, `street`,`town`,`pin`,`status`) 
        VALUES ('$nm','$mob','$email','$pw','$adds','$street','$town','$pin',1)";
        mysqli_query($conn,$qry);

        echo "<script> alert('User Registred Successfully.');window.location='login.php';</script>";
    }
?>

<div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li class="active">Register</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Li's Breadcrumb Area End Here -->
            <!-- Begin Login Content Area -->
            <div class="page-section mb-60">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <form action="#" method="post">
                                <div class="login-form">
                                    <h4 class="login-title">Register</h4>
                                    <div class="row">
                                        <div class="col-md-6 col-12 mb-20">
                                            <label>First Name</label>
                                            <input class="mb-0" type="text" placeholder="First Name" name="txtfnm" onkeydown="return /[a-zA-Z backspace]/i.test(event.key)">
                                        </div>
                                        <div class="col-md-6 col-12 mb-20">
                                            <label>Last Name</label>
                                            <input class="mb-0" type="text" placeholder="Last Name" name="txtlnm" onkeydown="return /[a-zA-Z backspace]/i.test(event.key)">
                                        </div>
                                        <div class="col-md-6 col-12 mb-20">
                                            <label>Address</label>
                                            <input class="mb-0" type="text" placeholder="Address" name="txtadds" required>
                                        </div>   
                                        <div class="col-md-6 col-12 mb-20">
                                            <label>Street</label>
                                            <input class="mb-0" type="text" placeholder="Street" name="txtstreet" required>
                                        </div>  
                                        <div class="col-md-4 col-12 mb-20">
                                            <label>Town</label>
                                            <input class="mb-0" type="text" placeholder="Town" name="txttown" required>
                                        </div>   
                                        <div class="col-md-2 col-12 mb-20">
                                            <label>Pin</label>
                                            <input class="mb-0" type="text" placeholder="Pin" name="txtpin" maxlength="6" onkeydown="return /[0-9 backspace]/i.test(event.key)" required>
                                        </div>                                                                                                                                                                                                 
                                        <div class="col-md-6 mb-20">
                                            <label>Email Address*</label>
                                            <input class="mb-0" type="email" placeholder="Email Address" name="txtemail" required="">
                                        </div>
                                        <div class="col-md-4 mb-20">
                                            <label>Mobile No*</label>
                                            <input class="mb-0" type="tel" placeholder="Mobile Number" name="txtmob" maxlength="10" onkeydown="return /[0-9 backspace]/i.test(event.key)" required="">
                                        </div>                                        
                                        <div class="col-md-4 mb-20">
                                            <label>Password</label>
                                            <input class="mb-0" type="password" placeholder="Password" name="txtpw" required="">
                                        </div>
                                        <div class="col-md-4 mb-20">
                                            <label>Confirm Password</label>
                                            <input class="mb-0" type="password" placeholder="Confirm Password" name="txtcpw">
                                        </div>
                                        <div class="col-12">
                                            <button class="register-button mt-0" name="btnregister">Register</button>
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