<?php   
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        include_once("con_db.php");    
        session_start();
        //$jsonData=json_decode(file_get_contents('php://input'));
        $formData = $_POST;
        
        $check_vinculado_procesos_judiciales;
        $check_tiene_politica_anticorrupcion;
        $check_tiene_sanciones_regulatorias;
        $check_tiene_familiar_proveedores;
        $check_tiene_familiar_relacion_gobierno;
        $check_ha_tenido_beneficios_tercero;
        
        $check_acepto_verificacion;
        $check_acepto_PTEE;
        
        $textAreaDescriVinculadoProcesos;
        $textAreaDescriPolitAnticor;
        $textAreaSancionesRegulatorias ;
        $textAreaDescriFamiliarInteres ;
        $textAreaDescriFamiliarRelacionComercial;
        $textAreaDescriFamiliarProveedores ;
        $textAreaDescriFamiliarGobierno ;
        $textAreaDescriBeneficiosTercero ;
        
        $retval = (isset($_REQUEST['vinculado_procesos_judiciales']))       ? $check_vinculado_procesos_judiciales      = 1 : $check_vinculado_procesos_judiciales    = 0 ;
        $retval = (isset($_REQUEST['tiene_politica_anticorrupcion']))       ? $check_tiene_politica_anticorrupcion      = 1 : $check_tiene_politica_anticorrupcion    = 0 ;
        $retval = (isset($_REQUEST['tiene_sanciones_regulatorias']) )       ? $check_tiene_sanciones_regulatorias       = 1 : $check_tiene_sanciones_regulatorias     = 0 ;
        $retval = (isset($_REQUEST['tiene_familiar_interes_economico']))    ? $check_tiene_familiar_interes_economico   = 1 : $check_tiene_familiar_interes_economico = 0 ;
        $retval = (isset($_REQUEST['tiene_familiar_relacion_comercial']))   ? $check_tiene_familiar_relacion_comercial  = 1 : $check_tiene_familiar_relacion_comercial= 0 ;
        $retval = (isset($_REQUEST['tiene_familiar_proveedores'])   )       ? $check_tiene_familiar_proveedores         = 1 : $check_tiene_familiar_proveedores       = 0 ;
        $retval = (isset($_REQUEST['tiene_familiar_relacion_gobierno']))    ? $check_tiene_familiar_relacion_gobierno   = 1 : $check_tiene_familiar_relacion_gobierno = 0 ;
        $retval = (isset($_REQUEST['ha_tenido_beneficios_tercero']))        ? $check_ha_tenido_beneficios_tercero       = 1 : $check_ha_tenido_beneficios_tercero     = 0 ;

        $retval = (isset($_REQUEST['acepto_verificacion']))                 ? $check_acepto_verificacion                = 1 : $check_acepto_verificacion              = 0 ;        
        $retval = (isset($_REQUEST['acepto_PTEE']))                         ? $check_acepto_PTEE                        = 1 : $check_acepto_PTEE                      = 0 ;        
        
        @$retval = (isset($_REQUEST['textAreaDescriVinculadoProcesos']))            ? $textAreaDescriVinculadoProcesos          = htmlspecialchars($_REQUEST["textAreaDescriVinculadoProcesos"])            : $textAreaDescriVinculadoProcesos = null;
        @$retval = (isset($_REQUEST['textAreaDescriPolitAnticor']))                 ? $textAreaDescriPolitAnticor               = htmlspecialchars($_REQUEST['textAreaDescriPolitAnticor'])                 : $textAreaDescriPolitAnticor =null;
        @$retval = (isset($_REQUEST["textAreaSancionesRegulatorias"]))              ? $textAreaSancionesRegulatorias            = htmlspecialchars($_REQUEST['textAreaSancionesRegulatorias'])              : $textAreaSancionesRegulatorias =null;
        @$retval = (isset($_REQUEST["textAreaDescriFamiliarInteres"]))              ? $textAreaDescriFamiliarInteres            = htmlspecialchars($_REQUEST['textAreaDescriFamiliarInteres'])              : $textAreaDescriFamiliarInteres =null;
        @$retval = (isset($_REQUEST["textAreaDescriFamiliarRelacionComercial"]))    ? $textAreaDescriFamiliarRelacionComercial  = htmlspecialchars($_REQUEST['textAreaDescriFamiliarRelacionComercial'])    : $textAreaDescriFamiliarRelacionComercial =null;
        @$retval = (isset($_REQUEST["textAreaDescriFamiliarProveedores"]))          ? $textAreaDescriFamiliarProveedores        = htmlspecialchars($_REQUEST['textAreaDescriFamiliarProveedores'])          : $textAreaDescriFamiliarProveedores =null;
        @$retval = (isset($_REQUEST["textAreaDescriFamiliarGobierno"]))             ? $textAreaDescriFamiliarGobierno           = htmlspecialchars($_REQUEST['textAreaDescriFamiliarGobierno'])             : $textAreaDescriFamiliarGobierno =null;
        @$retval = (isset($_REQUEST["textAreaDescriBeneficiosTercero"]))            ? $textAreaDescriBeneficiosTercero          = htmlspecialchars($_REQUEST['textAreaDescriBeneficiosTercero'])            : $textAreaDescriBeneficiosTercero =null;
        
        $query_update_declaracion_origen_bienes_fondos = 
        "UPDATE SAGFORM 
        set     FORMCOMPLET_9               =   :completado,
                FORMPROCEJUDIC              =   :check_vinculado_procesos_judiciales,
                FORMPROCEJUDICEXPLIC        =   :textAreaDescriVinculadoProcesos,
                FORMPOLITANTICOR            =   :check_tiene_politica_anticorrupcion,
                FORMPOLITANTICOREXPLIC      =   :textAreaDescriPolitAnticor,
                FORMSANCENTIDREGUL          =   :check_tiene_sanciones_regulatorias,
                FORMSANCENTIDREGULEXPLIC    =   :textAreaSancionesRegulatorias,
                FORMINTERECONFAMIL          =   :check_tiene_familiar_interes_economico,
                FORMINTERECONFAMILEXPLIC    =   :textAreaDescriFamiliarInteres,
                FORMRELACOMERFAMIL          =   :check_tiene_familiar_relacion_comercial,
                FORMRELACOMERFAMILEXPLIC    =   :textAreaDescriFamiliarRelacionComercial,
                FORMINTERCOMPROVEED         =   :check_tiene_familiar_proveedores,
                FORMINTERCOMPROVEEDEXPLIC   =   :textAreaDescriFamiliarProveedores,
                FORMRELAGOBIERFAMIL         =   :check_tiene_familiar_relacion_gobierno,
                FORMRELAGOBIERFAMILEXPLIC   =   :textAreaDescriFamiliarGobierno,
                FORMBENEFICTERCER           =   :check_ha_tenido_beneficios_tercero,
                FORMBENEFICTERCEREXPLIC     =   :textAreaDescriBeneficiosTercero,

                FORMDECLARINFOVERIDIC       =   :check_acepto_verificacion,
                FORMACEPTOPTEE              =   :check_acepto_PTEE

        WHERE   CONTRCODIGO                 =   :contraparte_logueada"; 
        
        $stmt_upd_form = $connexion->prepare($query_update_declaracion_origen_bienes_fondos);
            $stmt_upd_form->bindParam(':contraparte_logueada'                   ,   $_SESSION["user_id"]                , PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':completado'                             ,   $_SESSION["seccion_X_completada"], PDO::PARAM_STR);
            $stmt_upd_form->bindParam(':check_vinculado_procesos_judiciales'    ,   $check_vinculado_procesos_judiciales   );
            $stmt_upd_form->bindParam(':textAreaDescriVinculadoProcesos'        ,   $textAreaDescriVinculadoProcesos );
            $stmt_upd_form->bindParam(':check_tiene_politica_anticorrupcion'    ,   $check_tiene_politica_anticorrupcion);
            $stmt_upd_form->bindParam(':textAreaDescriPolitAnticor'             ,   $textAreaDescriPolitAnticor   );
            $stmt_upd_form->bindParam(':check_tiene_sanciones_regulatorias'     ,   $check_tiene_sanciones_regulatorias   );
            $stmt_upd_form->bindParam(':textAreaSancionesRegulatorias'          ,   $textAreaSancionesRegulatorias   );
            $stmt_upd_form->bindParam(':check_tiene_familiar_interes_economico' ,   $check_tiene_familiar_interes_economico   );
            $stmt_upd_form->bindParam(':textAreaDescriFamiliarInteres'          ,   $textAreaDescriFamiliarInteres   );
            $stmt_upd_form->bindParam(':check_tiene_familiar_relacion_comercial',   $check_tiene_familiar_relacion_comercial   );
            $stmt_upd_form->bindParam(':textAreaDescriFamiliarRelacionComercial',   $textAreaDescriFamiliarRelacionComercial   );
            $stmt_upd_form->bindParam(':check_tiene_familiar_proveedores'       ,   $check_tiene_familiar_proveedores   );
            $stmt_upd_form->bindParam(':textAreaDescriFamiliarProveedores'      ,   $textAreaDescriFamiliarProveedores   );            
            $stmt_upd_form->bindParam(':check_tiene_familiar_relacion_gobierno' ,   $check_tiene_familiar_relacion_gobierno   );
            $stmt_upd_form->bindParam(':textAreaDescriFamiliarGobierno'         ,   $textAreaDescriFamiliarGobierno   );
            $stmt_upd_form->bindParam(':check_ha_tenido_beneficios_tercero'     ,   $check_ha_tenido_beneficios_tercero   );
            $stmt_upd_form->bindParam(':textAreaDescriBeneficiosTercero'        ,   $textAreaDescriBeneficiosTercero   );

            $stmt_upd_form->bindParam(':check_acepto_verificacion'              ,   $check_acepto_verificacion   );
            $stmt_upd_form->bindParam(':check_acepto_PTEE'                      ,   $check_acepto_PTEE   );
            
        $stmt_upd_form->execute(); 
        echo json_encode($formData);
        //echo '<br>Usuario1: '.$_SESSION["user_id"];
                        
        foreach ($_POST as $key => $value) {
            unset($_POST[$key]);
        }
    } 

    //session_unset();

    
?>