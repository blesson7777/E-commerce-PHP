<?php
    session_start();
    $_SESSION["userlogin"] = "";
    $_SESSION["userid"] = "";
    $_SESSION["username"] = "";
    session_unset();
    session_destroy();
    echo "<script>window.location='index.php';</script>";
?>