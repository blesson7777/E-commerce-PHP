<?php
    include "../connection.php";

    $orderno = $_GET['orderno'];
    $message = "";
    $showModal = false;

    $qry ="update orders set status=5 where orderno='$orderno'";
    mysqli_query($conn,$qry);
    $message = "Order Delivered.";
    $showModal = true;    
?>
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Message</h5>
      </div>

      <div class="modal-body">
        <?php echo $message; ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="okBtn" data-bs-dismiss="modal">OK</button>
      </div>

    </div>
  </div>
</div>
<script src="assets/js/bootstrap.bundle.min.js"></script>

<?php if ($showModal): ?>
    <script>
    var myModal = new bootstrap.Modal(document.getElementById('alertModal'));
    myModal.show();
    document.getElementById('okBtn').addEventListener('click', function() {
    window.location.href = "shiporders.php"; // change this to your page
});
    </script>
<?php endif; ?>