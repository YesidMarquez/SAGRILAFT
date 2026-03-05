<?php
    session_start();

    session_unset();
    
    $connexion->session_unset();
    $connexion->session_destroy();
    $connexion->dba_close();

    //header("Location: http://192.168.200.165/SAGRILAFT/MOCK/index.php");
?>