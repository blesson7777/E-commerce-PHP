<?php
include "connection.php";

// =========================
// Pagination Setup
// =========================
$limit = 8; // products per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// =========================
// Filter Conditions
// =========================
$conditions = ["p.sts = 1"];

if (!empty($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $conditions[] = "p.cat = '$category'";
}

if (!empty($_GET['min_price'])) {
    $min_price = (float)$_GET['min_price'];
    $conditions[] = "i.discount >= $min_price";
}

if (!empty($_GET['max_price'])) {
    $max_price = (float)$_GET['max_price'];
    $conditions[] = "i.discount <= $max_price";
}

$where = implode(" AND ", $conditions);

// =========================
// Base Query (Join product + info)
// =========================
$qry = "SELECT p.*, i.original, i.discount
        FROM products p 
        JOIN info i ON p.id = i.pid 
        WHERE $where";

// Sorting
if (!empty($_GET['sort'])) {
    if ($_GET['sort'] == 'price_asc') {
        $qry .= " ORDER BY i.discount ASC";
    } elseif ($_GET['sort'] == 'price_desc') {
        $qry .= " ORDER BY i.discount DESC";
    }
}

// Pagination limit
$qry .= " LIMIT $offset, $limit";
$rs = mysqli_query($conn, $qry);

// =========================
// Total Count (for pagination links)
// =========================
$countQry = "SELECT COUNT(*) AS total 
             FROM products p 
             JOIN info i ON p.id = i.pid 
             WHERE $where";
$countRes = mysqli_query($conn, $countQry);
$countRow = mysqli_fetch_assoc($countRes);
$totalProducts = $countRow['total'];
$totalPages = ceil($totalProducts / $limit);
?>




        <!-- Product Grid -->
        <div class="row">
            <?php
            if (mysqli_num_rows($rs) > 0) {
                while ($row = mysqli_fetch_assoc($rs)) {
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mt-40">
                        <div class="single-product-wrap">
                            <div class="product-image">
                                <a href="productdetails.php?id=<?php echo $row['id'] ?>">
                                    <img src="products/<?php echo $row['img'] ?>" alt="Product">
                                </a>
                            </div>
                            <div class="product_desc">
                                <div class="product_desc_info">
                                    <h5 class="manufacturer">
                                        <a href="#"><?php echo $row['cat'] ?></a>
                                    </h5>
                                    <h4><a class="product_name"
                                           href="productdetails.php?id=<?php echo $row['id'] ?>"><?php echo $row['name'] ?></a></h4>
                                    <div class="price-box">
                                        <?php if (!empty($row['discount']) && $row['discount'] > 0) { ?>
                                            <span class="new-price">₹<?php echo $row['discount'] ?></span>
                                            <span class="old-price"><del>₹<?php echo $row['original'] ?></del></span>
                                        <?php } else { ?>
                                            <span class="new-price">₹<?php echo $row['original'] ?></span>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="add-actions">
                                    <ul class="add-actions-link">
                                        <li class="add-cart active">
                                            <a href="cartcode1.php?pid=<?php echo $row['id'] ?>&amt=<?php echo (!empty($row['discount']) && $row['discount'] > 0) ? $row['discount'] : $row['original']; ?>">Add to cart</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='col-12'><p>No products found.</p></div>";
            }
            ?>
        </div>

        <!-- Pagination 
        <div class="paginatoin-area">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <p>Showing 1-8 of <?php echo $totalPages ?> item(s)</p>
                </div>
                <div class="col-lg-6 col-md-6">
                    <ul class="pagination-box">
                        <?php if ($page > 1): ?>
                            <li><a class="Previous" href="?<?php echo http_build_query(array_merge($_GET, ["page" => $page - 1])); ?>"><i class="fa fa-chevron-left"></i>Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="<?php if ($i == $page) echo "active"; ?>">
                                <a class="page-link"
                                href="?<?php echo http_build_query(array_merge($_GET, ["page" => $i])); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li><a class="next"
                                                    href="?<?php echo http_build_query(array_merge($_GET, ["page" => $page + 1])); ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>-->
