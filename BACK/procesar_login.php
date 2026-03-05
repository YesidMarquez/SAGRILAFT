<?php
    session_start();
    require_once 'con_db.php';
    include_once("funciones.php");   

    $usuario = $_POST['usuario'];
    $token = $_POST['token'];
    $parametros = devolverParametrosGenerales();
    
    if (isset($usuario) && isset($token) ) {
        
        $sql = "SELECT * FROM SAGCONTRAPT WHERE CONTRCODIGO = :usr and CONTRTKN = :tkn AND CONTRACTIVO = 1";
        $stmt = $connexion->prepare($sql);
        //var_dump($stmt);
        $stmt->bindParam(':usr', $usuario);
        $stmt->bindParam(':tkn', $token);
        $stmt->execute();
            //code...
            while ($result = $stmt->fetch(PDO::FETCH_OBJ) /*while ($result = $stmt->fetch()   && token_es_valido($token, $result['contrtkn']) */ ) {
                $_SESSION['user_id']    = $result->CONTRCODIGO;
                $_SESSION['user_name']  = $result->CONTRDESCRI;
                header('Location: '.$parametros['SAGLOBBY']);
                exit;            
            };
            header('Location: '.$parametros['SAGINDEX']);
    } else {
        header('Location: '.$parametros['SAGINDEX']);
    }
    

   
    
        
    
    
       
    
?>