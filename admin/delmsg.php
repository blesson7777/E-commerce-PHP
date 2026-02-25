<?php
    include "../connection.php";

    $id = $_GET['id'];

    $qry = "delete from contact where id='$id'";
    mysqli_query($conn,$qry);

    echo "<script>window.location='msgs.php';</script>";
?>