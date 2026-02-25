<?php
    include "connection.php";

    $size = $_POST['size'];
    $pid= $_POST['pid'];

    $sql = "select original,discount from info where pid='$pid' and size='$size'";
    $stmt = mysqli_query($conn,$sql);
    $data = mysqli_fetch_assoc($stmt);

    echo $data['original'] . "|". $data['discount'];
?>