<?php
    
     // Creamos la conexión a MySQL de Producción:
     //
  /*    $servidor   = "localhost";
     $usr        = "root";
     $pass       = "d14m4nt3n3gr0123*";
     $database   = "sagrilaft";  */
     $servidor   = "192.168.200.10";
    $usr        = "yesid";
    $pass       = "Media.2025";
    $database   = "sagrilaft"; 
    
     
   /*  $conn = mysqli_connect($servidor, $usr, $pass, $database);
    
    if (!$conn) {
    die("Falló la conexión! Error #: " . mysqli_connect_error());
    }
    echo "Base de datos Conectada!!"; */

    try {
        $connexion = new PDO("mysql:host=$servidor;dbname=$database;charset=UTF8", $usr, $pass);$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Objeto PDO de la conexión MySQL para versiones viejas
        //$connexion= new mysqli($servidor, $usr, $pass , $database); mysqli_set_charset( $connexion, "utf8");
    } catch(PDOException $e) {
        echo "Falló la conexión! Error #:" . $e->getMessage();
    }
?>