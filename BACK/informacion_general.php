<?php
    
    //El siguiente código comentado se usó para realizar pruebas de guardado del form en un archivo JSON. 
    //Como el almacenamiento ahora se realizará por base de datos, se comenta el código.
    // Get the JSON data from the request body
   /*  $jsonData = json_decode(file_get_contents('php://input'), true);
    $jsonFile = 'llave+seccion_I.json';
    
    // Append the new data to the existing JSON file
    $existingData = json_decode(file_get_contents($jsonFile ), true);
    if (!is_array($existingData)) {
        $existingData = [];
    }
    $existingData[] = $jsonData;
        
    // Save the updated data to the JSON file
    //file_put_contents($jsonFile , json_encode($existingData));
    file_put_contents($jsonFile , json_encode($jsonData ));  */ 
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");
        include_once("funciones.php");
        session_start();
        
        $formData = $_POST;
        $fecha = new DateTime();
        $fecha_diligenciamiento = $fecha->format('Y-m-d');
        $nit                    = htmlspecialchars($_REQUEST["nit"]);
        $dv                     = htmlspecialchars($_REQUEST["dv"]);
        $tipo_contraparte       = htmlspecialchars($_REQUEST["tipo_contraparte"]);
        $razon_social           = htmlspecialchars($_REQUEST["razon_social"]); 
        $telefono               = htmlspecialchars($_REQUEST["telefono_corp"]);
        $celular                = htmlspecialchars($_REQUEST["celular_corp"]);
        $revisor_fiscal         ;
        $retVal = (isset($_REQUEST['revisor_fiscal'])) ? $revisor_fiscal = 1 : $revisor_fiscal = 0 ;
        $tipo_empresa           = htmlspecialchars($_REQUEST["tipo_empresa"]);
        $otro_tipo_empresa      = htmlspecialchars($_REQUEST["otro_tipo_empresa"]);
        $actividad_economica    = htmlspecialchars($_REQUEST["actividad_economica"]);
        
        $jsonstring_contactos;
        if (  isset($formData['nombres']) && isset($formData['telefonos']) && isset($formData['correos']) && isset($formData['cargos'])  ) {
            @$jsonstring_contactos = json_encode( [$formData['nombres'] , $formData['telefonos'] , $formData['correos'] , $formData['cargos'] ]);
        }else{
            $jsonstring_contactos= '';
        }
        
        
        $nombre_revisor_fiscal ;
        $tipo_id_revisor_fiscal;
        $documento_revisor_fiscal;
        
        @$retval = (isset($_REQUEST['nombre_revisor_fiscal']))   ? $nombre_revisor_fiscal    = htmlspecialchars($_REQUEST["nombre_revisor_fiscal"])      : $nombre_revisor_fiscal =null;
        @$retval = (isset($_REQUEST['tipo_id_revisor_fiscal']))  ? $tipo_id_revisor_fiscal   = htmlspecialchars($_REQUEST['tipo_id_revisor_fiscal'])     : $tipo_id_revisor_fiscal =null;
        @$retval = (isset($_REQUEST["documento_revisor_fiscal"]))? $documento_revisor_fiscal = htmlspecialchars($_REQUEST['documento_revisor_fiscal'])   : $documento_revisor_fiscal =null;
        
        $query_update_informacion_general = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_1   = :completado,
                FORMFECDIL      = :fecha_dil,
                FORMNITEMP      = :nit,
                FORMNITDV       = :dv,
                FORMTIPCONT     = :tipo_contraparte,
                FORMRAZSOC      = :razon_social,
                FORMTELCOR      = :telefono,
                FORMCELCOR      = :celular, 
                FORMCONTREVFIS  = :revisor_fiscal,  
                FORMNOMREVFIS   = :nombre_rev_fis,
                FORMTIPDOCREVFIS= :tip_doc_rev_fis,
                FORMDOCIDREVFIS = :numero_id_rev_fis,
                FORMTIPEMP      = :tipo_empresa,
                FORMOTROTIPEMP  = :otr_tip_emp,
                FORMACTECON     = :actividad_economica,
                FORMJSONSTRCONTAC   =   :jsonstring_contactos
        WHERE   CONTRCODIGO     = :contraparte_logueada"; 
        
        $stmt_upd_form = $connexion->prepare($query_update_informacion_general);
            $stmt_upd_form->bindParam(':contraparte_logueada',   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'          ,   $_SESSION["seccion_I_completada"]   , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':fecha_dil'           ,   $fecha_diligenciamiento             );
            $stmt_upd_form->bindParam(':nit'                 ,   $nit                                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':dv'                  ,   $dv                                 );
            $stmt_upd_form->bindParam(':tipo_contraparte'    ,   $tipo_contraparte                   , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':razon_social'        ,   $razon_social                       , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':telefono'            ,   $telefono                           , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':celular'             ,   $celular                            , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':revisor_fiscal'      ,   $revisor_fiscal                     , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':nombre_rev_fis'      ,   $nombre_revisor_fiscal              );
            $stmt_upd_form->bindParam(':tip_doc_rev_fis'     ,   $tipo_id_revisor_fiscal             , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':numero_id_rev_fis'   ,   $documento_revisor_fiscal           );
            $stmt_upd_form->bindParam(':tipo_empresa'        ,   $tipo_empresa                       , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':otr_tip_emp'         ,   $otro_tipo_empresa                  );
            $stmt_upd_form->bindParam(':actividad_economica' ,   $actividad_economica                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':jsonstring_contactos',   $jsonstring_contactos);
        $stmt_upd_form->execute(); 
    
        echo '\\n'."DILIGENCIADO : {".$_SESSION['seccion_I_completada'].'}';
        echo '\\n'.$_SESSION['user_id'] ;       
        echo '\\n'.$fecha_diligenciamiento;
         echo '\\n'.$nit;
          echo '\\n'.$dv;
           echo '\\n'.$tipo_contraparte;
            echo '\\n'.$razon_social;
             echo '\\n'.$telefono;
              echo '\\n'.$celular;
               echo '\\n'.$revisor_fiscal;
                echo '\\n'.$tipo_empresa;
                echo '\\n'.$otro_tipo_empresa;
                echo '\\n'.$actividad_economica;
                echo '\\n  '.$nombre_revisor_fiscal;
                echo '\\n  '.$tipo_id_revisor_fiscal;
                echo '\\n  '.$documento_revisor_fiscal;
        
        //Anulamos los contactos que se hayan ingresado anteriormente con el fin de guardar únicamente lo último que se vay creando:
        actualizarEstadoContactosAnteriores($_SESSION["user_id"] ,  0);
        try {
            for ($indice=0 ; $indice < @count($formData['nombres']) ; $indice++) { 
                insertarContacto( $_SESSION["user_id"] , 1 , $formData['nombres'][$indice] , $formData['telefonos'][$indice] , $formData['correos'][$indice] , $formData['cargos'][$indice] );
            }
        } catch (\Throwable $th) {
            echo 'No se ingresó ningún contacto';
        }
        
                 
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }  
    } 
    
    //session_unset();
?>