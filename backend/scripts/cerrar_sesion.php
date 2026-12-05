<?php
    session_start();

    sesion_unset();

    session_destroy();

    header('location:../../frontend/login.php');
    exit();

?>