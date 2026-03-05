<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");    
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        
        //$descripcion_origen         = htmlspecialchars($formData['descripcion_origen'] );
		$descripcion_origen = nl2br(   htmlspecialchars($formData['descripcion_origen']) );
        $descripcion_origen = str_replace(array("\r\n", "\n", "\r"), ' ', $descripcion_origen);

        $certifico_origen_fondos ;
        $retval = (isset($_REQUEST['certifico_origen_fondos'])) ? $certifico_origen_fondos = 1 : $certifico_origen_fondos = 0 ;
        
        
        $query_update_declaracion_origen_bienes_fondos = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_7       =   :completado,
                FORMDESCRIORIFON    =   :descripcion_origen ,
                FORMDECINFOVER      =   :certifico_origen_fondos
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 
        
        $stmt_upd_form = $connexion->prepare($query_update_declaracion_origen_bienes_fondos);
            $stmt_upd_form->bindParam(':contraparte_logueada',   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'          ,   $_SESSION["seccion_VII_completada"] , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':descripcion_origen'  ,   $descripcion_origen   );
            $stmt_upd_form->bindParam(':certifico_origen_fondos' ,   $certifico_origen_fondos );
        $stmt_upd_form->execute(); 
        echo json_encode($formData);
                        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>