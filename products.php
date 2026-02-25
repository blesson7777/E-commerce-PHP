<?php
    include "header.php";
    include "connection.php";

    $qry = "SELECT p.*,max(i.original) as maxx,min(i.discount) as minn FROM products p join info i on p.id=i.pid WHERE p.sts=1 group by p.id,p.name,p.cat";

    // If search keyword is entered
    if (!empty($_GET['search'])) {
        $search = mysqli_real_escape_string($conn, $_GET['search']);
        $qry .= " AND (name LIKE '%$search%' OR cat LIKE '%$search%')";
    }

    $qry .= " ORDER BY name ASC"; // optional sorting
    $rs = mysqli_query($conn, $qry);    

?>
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li class="active">Products</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="content-wraper pt-60 pb-60">
                <div class="container">

                <!-- End Filter Form -->                    
                    <div class="row">
                        <div class="col-lg-12">
                            <!--<div class="single-banner shop-page-banner">
                                <a href="#">
                                    <img src="images/bg-banner/2.jpg" alt="Li's Static Banner">
                                </a>
                            </div>
                            
                             shop-top-bar end -->
                            <form id="filterForm" class="mb-4">
                                <div class="row">
                                    <!-- Category Filter -->
                                    <div class="col-md-3 mb-2">
                                        <select name="category" id="category" class="form-control">
                                            <option value="">All Categories</option>
                                            <?php
                                            $catQry = "SELECT DISTINCT cat FROM products WHERE sts=1";
                                            $catRs = mysqli_query($conn, $catQry);
                                            while($catRow = mysqli_fetch_assoc($catRs)){
                                                $selected = (isset($_GET['category']) && $_GET['category']==$catRow['cat']) ? "selected" : "";
                                                echo "<option value='{$catRow['cat']}' $selected>{$catRow['cat']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <!-- Price Filter -->
                                    <div class="col-md-2 mb-2">
                                        <input type="number" name="min_price" id="min_price" placeholder="Min Price" class="form-control" value="<?php echo $_GET['min_price'] ?? '' ?>">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <input type="number" name="max_price" id="max_price" placeholder="Max Price" class="form-control" value="<?php echo $_GET['max_price'] ?? '' ?>">
                                    </div>

                                    <!-- Sort -->
                                    <div class="col-md-3 mb-2">
                                        <select name="sort" id="sort" class="form-control">
                                            <option value="">Sort By</option>
                                            <option value="price_asc" <?php if(isset($_GET['sort']) && $_GET['sort']=='price_asc') echo 'selected'; ?>>Price: Low to High</option>
                                            <option value="price_desc" <?php if(isset($_GET['sort']) && $_GET['sort']=='price_desc') echo 'selected'; ?>>Price: High to Low</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2 mb-2">
                                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                                    </div>
                                </div>
                            </form>   
                            </div>                        
                            <div class="shop-products-wrapper">
                                <div class="tab-content">
                                    <div id="grid-view" class="tab-pane fade active show" role="tabpanel">
                                        <div class="product-area shop-product-area">
                                            <div class="row">
                                                <?php
                                                    // Build query dynamically
                                                    $conditions = ["p.sts=1"];

                                                    if(!empty($_GET['category'])){
                                                        $category = mysqli_real_escape_string($conn, $_GET['category']);
                                                        $conditions[] = "p.cat='$category'";
                                                    }

                                                    if(!empty($_GET['min_price'])){
                                                        $min_price = (float)$_GET['min_price'];
                                                        $conditions[] = "i.discount >= $min_price";
                                                    }

                                                    if(!empty($_GET['max_price'])){
                                                        $max_price = (float)$_GET['max_price'];
                                                        $conditions[] = "i.original <= $max_price";
                                                    }

                                                    $where = implode(" AND ", $conditions);
                                                    //$qry = "SELECT * FROM products WHERE $where";
                                                    $qry = "SELECT p.*, max(i.original) as maxx, min(i.discount) as minn
                                                    FROM products p 
                                                    JOIN info i ON p.id = i.pid 
                                                    WHERE $where group by p.id,p.name,p.cat";

                                                    // Sort
                                                    if(!empty($_GET['sort'])){
                                                        if($_GET['sort'] == 'price_asc') $qry .= " ORDER BY i.discount ASC";;
                                                        if($_GET['sort'] == 'price_desc') $qry .= " ORDER BY i.original DESC";
                                                    }

                                                    $rs = mysqli_query($conn, $qry);
                                                    if(mysqli_num_rows($rs) == 0){
                                                        echo "<div class='col-12'><p>No products found.</p></div>";
                                                    }
                                                    while($row=mysqli_fetch_array($rs))
                                                    {
                                                ?>
                                                <div class="col-lg-3 col-md-4 col-sm-6 mt-40">
                                                    
                                                    <div class="single-product-wrap">
                                                        <div class="product-image">
                                                            <a href="productdetails.php?id=<?php echo $row['id'] ?>">
                                                                <img src="products/<?php echo $row['img'] ?>" alt="Li's Product Image">
                                                            </a>
                                                            
                                                        </div>
                                                        <div class="product_desc">
                                                            <div class="product_desc_info">
                                                                <div class="product-review">
                                                                    <h5 class="manufacturer">
                                                                        <a href="#"><?php echo $row['cat'] ?></a>
                                                                    </h5>
                                                                </div>
                                                                <h4><a class="product_name" href="#"><?php echo $row['name'] ?></a></h4>
                                                                <?php
                                                                    $pd = $row['id'];
                                                                    $q1 = "select max(original) as maxx,min(discount) as minn from info where pid='$pd'"; 
                                                                    $r1 = mysqli_query($conn,$q1);
                                                                    $d1 = mysqli_fetch_assoc($r1);
                                                                ?>
                                                                <div class="price-box">
                                                                    <span class="new-price">₹<?php echo $row['minn'] ?> - ₹<?php echo $row['maxx'] ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="add-actions">
                                                                <ul class="add-actions-link">
                                                                    <li class="add-cart active"><a href="productdetails.php?id=<?php echo $row['id'] ?>">View Details</a></li>                                                                    
                                                                    
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                </div> 
                                                <?php
                                                    }
                                                ?>                                              
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>           
<?php
    include "footer.php";
?>

<!-- jQuery AJAX 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    var currentPage = 1;

    function loadProducts(page = 1){
        currentPage = page;
        var data = {
            category: $('#category').val(),
            min_price: $('#min_price').val(),
            max_price: $('#max_price').val(),
            sort: $('#sort').val(),
            page: page
        };

        $.ajax({
            url: "filter_products.php",
            type: "GET",
            data: data,
            beforeSend: function(){
                $('#productContainer').html('<p>Loading products...</p>');
            },
            success: function(response){
                $('#productContainer').html(response);
            }
        });
    }

    // Initial load
    loadProducts();

    // On filter change
    $('#applyFilter, #category, #min_price, #max_price, #sort').on('change click', function(){
        loadProducts(1);
    });

    // Pagination click
    $(document).on('click', '.pagination a.page-link', function(e){
        e.preventDefault();
        var page = $(this).data('page');
        loadProducts(page);
    });

});

</script>-->
