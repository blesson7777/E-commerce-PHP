<?php
include "connection.php";

if(isset($_GET['term'])){
    $term = mysqli_real_escape_string($conn, $_GET['term']);
    $qry = "SELECT products.id, products.name, products.img, products.cat,max(info.original) as og,min(info.discount) as ds FROM products 
    inner join info on products.id=info.id WHERE products.sts=1 AND products.name LIKE '%$term%' ORDER BY products.name ASC LIMIT 8";
    $rs = mysqli_query($conn, $qry);

    $results = [];
    while($row = mysqli_fetch_assoc($rs)){
        $results[] = $row;
    }
    echo json_encode($results);
}
?>
