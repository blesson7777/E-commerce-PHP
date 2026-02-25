<?php
    session_start();
    $_SESSION['adminlogin'] = "";
    session_unset();
    session_destroy();
    echo "<script>window.location='../';</script>";
?>