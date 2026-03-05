<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");   
        include_once("funciones.php");  
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;

        $acepto_obligacion_beneficiario_persona_natural;
        $beneficiario_final_identificado ;
        
        $retval  = (isset($formData['beneficiario_final_identificado'])) ? $beneficiario_final_identificado = 1 : $beneficiario_final_identificado = 0 ;
        $retval  = (isset($formData['acepto_obligacion_beneficiario_persona_natural'])) ? $acepto_obligacion_beneficiario_persona_natural = 1 : $acepto_obligacion_beneficiario_persona_natural = 0 ;
        
        $administra_recursos_publicos =[];
        $ejerce_poder_publico =[];
        $goza_reconocimiento_publico =[];
        $archivos=[];
        @$jsonstring_beneficiarios = json_encode([$formData['tipo_id_beneficiario'] 
                                                , $formData['identificacion_beneficiario'] 
                                                , $formData['nombre_beneficiario'] 
                                                , $formData['administra_recursos_publicos'] 
                                                , $formData['ejerce_poder_publico']
                                                , $formData['goza_reconocimiento_publico']
                                                , $formData['porcentaje']
                                                , $_FILES['archivo_soporte']
                                               ]);
        @$archivos;
        if (isset($_FILES['archivo_soporte'])) {
            $archivos =  @$_FILES['archivo_soporte'];
        }else $archivos = 0;
        $query_update_informacion_beneficiarios = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_3       =   :completado,
                FORMJSONSTRBENEFIC  =   :jsonstring_benefic,
                FORMLOGRIDEBENEFIN  =   :identificado_benefin,
                FORMOKPERSNATBENEFIN=   :ok_persona_nat
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 

        $stmt_upd_form = $connexion->prepare($query_update_informacion_beneficiarios);
            $stmt_upd_form->bindParam(':contraparte_logueada',   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'          ,   $_SESSION["seccion_III_completada"]  , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':jsonstring_benefic'  ,   $jsonstring_beneficiarios)          ;
            $stmt_upd_form->bindParam(':identificado_benefin',   $beneficiario_final_identificado)   ;
            $stmt_upd_form->bindParam(':ok_persona_nat'      ,   $acepto_obligacion_beneficiario_persona_natural)   ;
        $stmt_upd_form->execute(); 
       
        
        if ($archivos == 0) {
            echo $jsonstring_beneficiarios ;
        }else{
            //actualizarBeneficiariosAnteriores(para que inactive los funcionarios anteriores y los últimos agregados sean los únicos activos.)                    
            //insertarBeneficiario(para que permita la inserción de un registro en la tabla de beneficiarios)
            
            //Anulamos los beneficiarios que se hayan ingresado anteriormente con el fin de guardar únicamente lo último que se vay creando:
            actualizarEstadoBeneficiariosAnteriores($_SESSION["user_id"] ,  0);
            
            for ($indice=0 ; $indice < @count(  $formData['identificacion_beneficiario']  ) ; $indice++) { 
            $fecha = new DateTime();
			
			//ADICIÓN POR CAMBIO # 830: SANITIZAR LA IDENTIFICACIÓN DEL CONTACTO PARA QUE NO VIAJEN CARACTERES EXTRAÑOS AL NOMBRE DEL ARCHIVO Y NO SE DAÑE EL GUARDADO:
            $caracteres_validos = "_";
            $caracteres_no_validos = "\/:*¿?\"'<>|";
            $id_sanitizada = str_replace(str_split($caracteres_no_validos),'_',$formData['identificacion_beneficiario'][$indice]);
            $nombre_archivo = 'DOCUMENTO_BENEFICIARIO_'.($indice+1).'_'.$id_sanitizada.'_'.$_SESSION['user_id'].'_'.$fecha->format('dmY_His');
			
            //$nombre_archivo = 'DOCUMENTO_BENEFICIARIO_'.($indice+1).'_'.$formData['identificacion_beneficiario'][$indice].'_'.$_SESSION['user_id'].'_'.$fecha->format('dmY_His');
            $extension='.pdf';
            $ruta_beneficiarios='SAGRILAFT/BENEFICIARIOS/';           
            guardarArchivoFTP($archivos["tmp_name"][$indice], $nombre_archivo,  $extension, $ruta_beneficiarios);
            $nombre_archivo = $ruta_beneficiarios . $nombre_archivo . $extension;
            insertarBeneficiarioFinal( $_SESSION["user_id"] , 1 , $formData['tipo_id_beneficiario'][$indice] , $formData['identificacion_beneficiario'][$indice] , $formData['nombre_beneficiario'][$indice] , $formData['administra_recursos_publicos'][$indice], $formData['ejerce_poder_publico'][$indice], $formData['goza_reconocimiento_publico'][$indice], $formData['porcentaje'][$indice], $nombre_archivo );
            }
            echo $jsonstring_beneficiarios ;
        }
        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>