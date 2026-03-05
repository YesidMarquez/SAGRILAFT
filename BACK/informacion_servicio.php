<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        $check_nacional_internacional;
        $input_ciudad_pais;

        $retval     = (isset($formData['check_nacional_internacional'])) ? $check_nacional_internacional  = 1 : $check_nacional_internacional = 0 ;
        $ciudad     = htmlspecialchars($formData['ciudad'] );
        $retval     = (isset($formData['ciudad_pais_contraparte_internacional']))? $input_ciudad_pais = htmlspecialchars($formData['ciudad_pais_contraparte_internacional']) : $input_ciudad_pais = null; 
        $direccion  = htmlspecialchars($formData['direccion']);
        $correo_rl  = htmlspecialchars($formData['email_representante_legal']);
        $nombre_rl  = htmlspecialchars($formData['representante_legal']);
        $tip_doc_rl = htmlspecialchars($formData['tipo_identificacion_representante_legal']);
        $doc_rl     = htmlspecialchars($formData['documento_identi_representante_legal']); 
        $tel_rl     = htmlspecialchars($formData['telefono_representante_legal']);
        
        
         
        $query_update_informacion_servicio = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_2       =   :completado,
                FORMCONTRINTERNAC   =   :check_nacional_inter,
                FORMCIUDAD          =   :ciudad,
                FORMCIUDPAIS        =   :ciudad_pais_contrapt,
                FORMDIRECC          =   :direccion,
                FORMCORREPLEG       =   :correo_rep_leg,
                FORMNOMREPLEG       =   :nombre_rep_leg,
                FORMTIPDOREPLEG     =   :tip_doc_rep_leg,
                FORMDOCREPLEG       =   :doc_rep_leg,
                FORMTELREPLEG       =   :telef_rep_leg
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 

        $stmt_upd_form = $connexion->prepare($query_update_informacion_servicio);
            $stmt_upd_form->bindParam(':contraparte_logueada',   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'          ,   $_SESSION["seccion_II_completada"]  , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':check_nacional_inter',   $check_nacional_internacional   );
            $stmt_upd_form->bindParam(':ciudad'              ,   $ciudad   );
            $stmt_upd_form->bindParam(':ciudad_pais_contrapt',   $input_ciudad_pais   );
            $stmt_upd_form->bindParam(':direccion'           ,   $direccion );
            $stmt_upd_form->bindParam(':correo_rep_leg'      ,   $correo_rl     );
            $stmt_upd_form->bindParam(':nombre_rep_leg'      ,   $nombre_rl );
            $stmt_upd_form->bindParam(':tip_doc_rep_leg'     ,   $tip_doc_rl );
            $stmt_upd_form->bindParam(':doc_rep_leg'         ,   $doc_rl);
            $stmt_upd_form->bindParam(':telef_rep_leg'       ,   $tel_rl     );
        $stmt_upd_form->execute(); 
        echo json_encode($formData);
        
        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>