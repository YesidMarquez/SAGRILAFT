<?php
    header('Content-Type: application/json');
    include_once("../BACK/con_db.php");
    
    $query_ciudades="SELECT SAGCIUCODIGO,SAGCIUDESCRI FROM SAGCIUDAD WHERE SAGCIUACTIVA = 1 ORDER BY SAGCIUDESCRI";
    $resultado_ciudades= $connexion->prepare($query_ciudades);
    $resultado_ciudades->execute(); 
    $respuesta   =[];
    $filas = $resultado_ciudades->fetchAll(PDO::FETCH_ASSOC);
        if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                $respuesta = $filas;  
        }
    //$res=$resultado_ciudades->fetch_all();//MYSQLI_ASSOC
    // Return the data as a JSON object
    echo json_encode($respuesta);   
    //$connexion->close(); 
?>