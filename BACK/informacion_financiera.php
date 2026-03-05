<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");    
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        
        $activos        = htmlspecialchars($formData['activos'] );
        $pasivos        = htmlspecialchars($formData['pasivos']);
        $patrimonio     = round($activos - $pasivos,8);
        $ingresos       = htmlspecialchars($formData['ingresos']);
        $egresos        = htmlspecialchars($formData['egresos']);
        $otros_ingresos = htmlspecialchars($formData['otros_ingresos']); 
        //$concepto_otros_ingresos  = htmlspecialchars($formData['concepto_otros_ingresos']);
        $concepto_otros_ingresos = nl2br(   htmlspecialchars($formData['concepto_otros_ingresos']) );
        $concepto_otros_ingresos = str_replace(array("\r\n", "\n", "\r"), ' ', $concepto_otros_ingresos);

        $jsonstring_contactos = json_encode( [$formData['activos'] , $formData['pasivos'] , $formData['patrimonio'] , $formData['ingresos'] , $formData['egresos'] , $formData['otros_ingresos'] , $formData['concepto_otros_ingresos'] ]);
        $query_update_informacion_financiera = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_4       =   :completado,
                FORMTOTACTIVOS      =   :activos,
                FORMTOTPASIVOS      =   :pasivos,
                FORMTOTPATRIM       =   :patrimonio,
                FORMINGREMENS       =   :ingresos,
                FORMEGREMENS        =   :egresos,
                FORMOTROSINGRE      =   :otros_ingresos,
                FORMCONCEPOTRINGRE  =   :concepto_otros_ingresos
        WHERE   CONTRCODIGO         =   :contraparte_logueada"; 

        $stmt_upd_form = $connexion->prepare($query_update_informacion_financiera);
            $stmt_upd_form->bindParam(':contraparte_logueada',   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'          ,   $_SESSION["seccion_IV_completada"]  , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':activos'             ,   $activos   );
            $stmt_upd_form->bindParam(':pasivos'             ,   $pasivos );
            $stmt_upd_form->bindParam(':patrimonio'          ,   $patrimonio     );
            $stmt_upd_form->bindParam(':ingresos'            ,   $ingresos );
            $stmt_upd_form->bindParam(':egresos'             ,   $egresos );
            $stmt_upd_form->bindParam(':otros_ingresos'      ,   $otros_ingresos);
            $stmt_upd_form->bindParam(':concepto_otros_ingresos'  ,   $concepto_otros_ingresos     );
        $stmt_upd_form->execute(); 
        echo json_encode($formData);
                        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    }   
    //session_unset();
?>