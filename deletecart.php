<?php
    include "connection.php";

    $cartid = $_GET['cartid'];

    $sql = "delete from cart where cartid='$cartid'";
    mysqli_query($conn,$sql);

    echo "<script>window.location='viewcart.php';</script>";
?>