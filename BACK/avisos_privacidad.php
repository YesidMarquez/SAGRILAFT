<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");    
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        $email_diligenciador = $_REQUEST['email_diligenciador'];
        //$fecha = new DateTime();$fecha = $fecha->format('Y-m-d H:i:s');
		$fecha = date("Y-m-d H:i:s");
        $acepto_avisos_privacidad;
        $retval = (isset($_REQUEST['acepto_avisos_privacidad'])) ? $acepto_avisos_privacidad = 1 : $acepto_avisos_privacidad = 0 ;
        
        $acepto_FPADM;
        $retval = (isset($_REQUEST['acepto_FPADM'])) ? $acepto_FPADM = 1 : $acepto_FPADM = 0 ;

        $finalizacionRenovacion=$_REQUEST['finalizacionRenovacion'] ;
        //print_r($formData);die();
        $query_update_declaracion_origen_bienes_fondos = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_10      =   :completado,	
				FORMFECCIE          =   :fecha_cierre,
                FORMACEPTPOLITPRIV  =   :acepto_avisos_privacidad,
                FORMACEPTFPADM      =   :acepto_FPADM,
                FORMEMAILCOPIARESP  =   :email_diligenciador,
                FORMRENOVA          =   :finalizacionRenovacion
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 
        
        $stmt_upd_form = $connexion->prepare($query_update_declaracion_origen_bienes_fondos);
            $stmt_upd_form->bindParam(":contraparte_logueada"               ,   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(":completado"                         ,   $_SESSION["seccion_IX_completada"], PDO::PARAM_STR);
            $stmt_upd_form->bindParam(":fecha_cierre"                       ,   $fecha );
			$stmt_upd_form->bindParam(":acepto_avisos_privacidad"           ,   $acepto_avisos_privacidad );
            $stmt_upd_form->bindParam(":acepto_FPADM"                       ,   $acepto_FPADM );
            $stmt_upd_form->bindParam(":email_diligenciador"                ,   $email_diligenciador   );
            $stmt_upd_form->bindValue(":finalizacionRenovacion"             ,   $finalizacionRenovacion   );
          // print_r($stmt_upd_form);die();
        $stmt_upd_form->execute(); 
        echo json_encode($formData);
        
        //enviador de correo:
        include_once('../BACK/mailer.php');
        echo notificarClientePorCorreo($_SESSION["user_name"],$_SESSION["user_id"] , $email_diligenciador);

        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>
