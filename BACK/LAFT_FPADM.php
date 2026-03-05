<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");    
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        
        $certifico_operaciones;
        $retval = (isset($_REQUEST['certifico_operaciones'])) ? $certifico_operaciones = 1 : $certifico_operaciones = 0 ;
        
        $certifico_implementacion_sistema;
        $retval = (isset($_REQUEST['certifico_implementacion_sistema'])) ? $certifico_implementacion_sistema = 1 : $certifico_implementacion_sistema = 0 ;
        
        $certifico_revision_FPADM;
        $retval = (isset($_REQUEST['certifico_revision_FPADM'])) ? $certifico_revision_FPADM = 1 : $certifico_revision_FPADM = 0 ;
        
        $query_update_declaracion_origen_bienes_fondos = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_8       =   :completado,
                FORMCERTIFOPERA     =   :certifico_operaciones ,
                FORMCERTIFIMPLEM    =   :certifico_implementacion_sistema,
                FORMCERTIFREVFPADM  =   :certifico_revision_FPADM
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 
        
        $stmt_upd_form = $connexion->prepare($query_update_declaracion_origen_bienes_fondos);
            $stmt_upd_form->bindParam(':contraparte_logueada'               ,   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'                         ,   $_SESSION["seccion_VIII_completada"], PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':certifico_operaciones'              ,   $certifico_operaciones   );
            $stmt_upd_form->bindParam(':certifico_implementacion_sistema'   ,   $certifico_implementacion_sistema );
            $stmt_upd_form->bindParam(':certifico_revision_FPADM'           ,   $certifico_revision_FPADM);
        $stmt_upd_form->execute(); 
        echo json_encode($formData);
                        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>