<?php
    include_once "../init.php";
    $getFromU->logout();
    header("Location: 2-sign-up.php"); // Redirect to signup page after logout
    exit();
?>
