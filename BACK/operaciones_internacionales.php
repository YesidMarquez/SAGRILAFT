<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");  
        include_once("funciones.php");   
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        
        $realiza_operaciones_moneda_extranjera          ;
        $retVal = (isset($formData['realiza_operaciones_moneda_extranjera'])) ? $realiza_operaciones_moneda_extranjera = 1 : $realiza_operaciones_moneda_extranjera = 0 ;
        
        $operacion_moneda_extranjera = $formData['tipo_operacion_moneda_extranjera'];

        @$jsonstring_cuentas_ext= json_encode( [  $formData['tipo_producto']
                                                , $formData['identificacion_producto']
                                                , $formData['entidad_producto']
                                                , $formData['monto_producto']
                                                , $formData['moneda']
                                                , $formData['pais']
                                                , $formData['ciudad_producto']
                                              ] );
        
        $query_update_operaciones_internacionales = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_5       =   :completado,
                FORMOPERMONEXT      =   :oper_mon_ext ,
                FORMTIPOPERMONEXT   =   :tipo_oper_mon_ext ,
                FORMJSONSTRCUENEXT  =   :jsonstring_oper_int
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 
        
        $stmt_upd_form = $connexion->prepare($query_update_operaciones_internacionales);
            $stmt_upd_form->bindParam(':contraparte_logueada',   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'          ,   $_SESSION["seccion_V_completada"] , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':oper_mon_ext'        ,   $realiza_operaciones_moneda_extranjera  );
            $stmt_upd_form->bindParam(':tipo_oper_mon_ext'   ,   $operacion_moneda_extranjera );
            $stmt_upd_form->bindParam(':jsonstring_oper_int' ,   $jsonstring_cuentas_ext );
        $stmt_upd_form->execute(); 
        //echo json_encode($formData);
        echo $realiza_operaciones_moneda_extranjera.', '.$operacion_moneda_extranjera.', '.$jsonstring_cuentas_ext;  
        
        actualizarEstadoOperacionesInternacionalesAnteriores($_SESSION["user_id"] ,  0);
        for ($indice=0 ; $indice < @count($formData['tipo_producto']) ; $indice++) { 
            insertarOperacionInternacional(     $_SESSION["user_id"] , 1 
                                              , utf8_decode($formData['tipo_producto'][$indice] )
                                              , utf8_decode($formData['identificacion_producto'][$indice] )
                                              , utf8_decode($formData['entidad_producto'][$indice]) 
                                              , $formData['monto_producto'][$indice] 
                                              , utf8_decode($formData['moneda'][$indice] )
                                              , utf8_decode($formData['pais'][$indice] )
                                              , utf8_decode($formData['ciudad_producto'][$indice] )
                                          );
        }
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>