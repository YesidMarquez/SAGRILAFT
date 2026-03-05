<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");   
        include('funciones.php'); 
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        $fecha = new DateTime();
        
        $tiene_relacion_pep;      ; 
        $codigo_documento_relacion_pep ; //= $_REQUEST['cargar_excel_diligenciado'];
        
        $retval = ( isset($_REQUEST['check_tiene_relacion_pep'])  )? $tiene_relacion_pep = 1 : $tiene_relacion_pep = 0 ;
        
        $ruta_pep= 'SAGRILAFT/FORMATOS_PEP/';
        $extension='.xlsx';
        $nombre_archivo= 'FORMATO_PEP_'.$_SESSION['user_id'].'_'.$fecha->format('dmY_His');
        @ json_encode($_FILES["cargar_excel_diligenciado"]);
        
        @ guardarArchivoFTP($_FILES["cargar_excel_diligenciado"]["tmp_name"], $nombre_archivo,  $extension, $ruta_pep);
        
        $query_update_declaracion_origen_bienes_fondos = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_6       =   :completado,
                FORMTIENERELPEP     =   :rel_pep ,
                FORMCODIGDOCUPEP    =   :codigo_docum_rel_pep
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 
        
        $nombre_archivo = $ruta_pep . $nombre_archivo . $extension ;

        $stmt_upd_form = $connexion->prepare($query_update_declaracion_origen_bienes_fondos);
            $stmt_upd_form->bindParam(':contraparte_logueada' ,   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'           ,   $_SESSION["seccion_VI_completada"] , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':rel_pep'              ,   $tiene_relacion_pep   );
            $stmt_upd_form->bindParam(':codigo_docum_rel_pep' ,   $nombre_archivo);
        $stmt_upd_form->execute();
        echo json_encode($formData);
                        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>