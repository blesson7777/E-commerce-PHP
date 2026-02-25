<?php
 include "header.php";
 include "connection.php";

 if(isset($_POST['login']))
 {
     $username=$_POST['username'];
     $pw=$_POST['pw'];

     $sql="select * from admin where username='$username' and password='$pw'";
     $data=mysqli_query($conn,$sql);
     $details=mysqli_fetch_array($data);
     $check=mysqli_num_rows($data);
     if($check>0)

     {
         $_SESSION['adminlogin']=1;
         echo "<script>window.location='admin/';</script>";
     }
     else
     {
         echo "<script>alert('Invalid user credentials.');</script>";
     }
 }
?>
<div class="intro-section1" style="background-image: url('images/hero_1.jpg');">
<div class="container">
<div class="row align-items-center justify-content-center">
<div class="col-md-7 mx-auto text-center" data-aos="fade-up">
<h1> Admin Login</h1>
</div>
</div>
</div>
</div>
<div class="site-section">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">
<h2 class="mb-5 text-black"><strong>Admin Login</strong></h2>
<form action="#" method="post">
<div class="row">
<div class="col-md-6 form-group">
<label for="useremail">username</label>
<input type="email" name="username" id="useremail" class="form-control form-control-lg" required>
</div>
<div class="col-md-6 form-group">
<label for="useremail">Password</label>
<input type="password" name="pw" id="useremail" class="form-control form-control-lg" required>
</div>
</div>

<div class="row">
<div class="col-12">
<input type="submit" value="Login" name="login" class="btn btn-primary btn-lg px-5">
</div>
</div>
</div>
</form>
</div>
</div>
</div>
<div class="section-bg style-1" style="background-image: url('images/hero_1.jpg');">
<div class="container">
<div class="row">
<div class="col-lg-7 text-center mx-auto">
<span class="caption text-white">Testimonials</span>
<h2 class=" text-center mb-5 text-white">Happy <strong>Clients</strong></h2>
</div>
</div>
<div class="owl-slide owl-carousel owl-testimonial">
<div class="ftco-testimonial-1">
<div class="ftco-testimonial-vcard d-flex align-items-center mb-4">
<img src="images/person_1.jpg" alt="Image" class="img-fluid mr-3">
<div>
<h3>Allison Holmes</h3>
<span>Designer</span>
</div>
</div>
<div>
<p>&ldquo;Lorem ipsum dolor sit, amet consectetur adipisicing elit. Neque, mollitia. Possimus mollitia nobis libero quidem aut tempore dolore iure maiores, perferendis, provident numquam illum nisi amet necessitatibus. A, provident aperiam!&rdquo;</p>
</div>
</div>
<div class="ftco-testimonial-1">
<div class="ftco-testimonial-vcard d-flex align-items-center mb-4">
<img src="images/person_2.jpg" alt="Image" class="img-fluid mr-3">
<div>
<h3>Allison Holmes</h3>
<span>Designer</span>
</div>
</div>
<div>
<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Neque, mollitia. Possimus mollitia nobis libero quidem aut tempore dolore iure maiores, perferendis, provident numquam illum nisi amet necessitatibus. A, provident aperiam!</p>
</div>
</div>
<div class="ftco-testimonial-1">
<div class="ftco-testimonial-vcard d-flex align-items-center mb-4">
<img src="images/person_4.jpg" alt="Image" class="img-fluid mr-3">
<div>
<h3>Allison Holmes</h3>
<span>Designer</span>
</div>
</div>
<div>
<p>&ldquo;Lorem ipsum dolor sit, amet consectetur adipisicing elit. Neque, mollitia. Possimus mollitia nobis libero quidem aut tempore dolore iure maiores, perferendis, provident numquam illum nisi amet necessitatibus. A, provident aperiam!&rdquo;</p>
</div>
</div>
<div class="ftco-testimonial-1">
<div class="ftco-testimonial-vcard d-flex align-items-center mb-4">
<img src="images/person_3.jpg" alt="Image" class="img-fluid mr-3">
<div>
<h3>Allison Holmes</h3>
<span>Designer</span>
</div>
</div>
<div>
<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Neque, mollitia. Possimus mollitia nobis libero quidem aut tempore dolore iure maiores, perferendis, provident numquam illum nisi amet necessitatibus. A, provident aperiam!</p>
</div>
</div>
</div>
</div>
</div>

<?php
    include "footer.php";
?>