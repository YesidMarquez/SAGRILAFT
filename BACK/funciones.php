<?php 
    function generarToken($id, $correo, $secretKey) {
        // You can use any string here as a secret key
        return hash('sha256','=' . $id .'*'. $secretKey .'*'. $correo . '=');
        //return  crypt( $id .'*'. $secretKey .'*'. $correo );
    }

    function token_es_valido($usuario, $correo, $token){
        $generar_token_verificacion = generarToken($usuario, $correo, $secretKey);
        return($generar_token_verificacion === $token);         
    }
    
    function devolverTipoDocumento($indice){
        $respuesta;
        switch ($indice) {
            case '0':
                $respuesta='Cédula Ciudadanía';
                break;
            case '1':
                $respuesta='Cédula Extrangería';
                break;
            case '2':
                $respuesta='Registro Civil';
                break;
            case '3':
                $respuesta='Pasaporte';
                break;
            case '4':
                $respuesta='Tarjeta Identidad';
                break;
            case '5':
                $respuesta='Permiso temporal de permanencia';
                break;
            case '6':
                $respuesta='Otro Documento Extranjero (Persona Natural)';
                break;
            default :
                $respuesta='Elija una opción';
                break;
        }
        return $respuesta;
    }

    function devolverTipoContraparte($indice){
        $texto_tipo_contraparte;
        switch ($indice) {
            case '0':
                $texto_tipo_contraparte = 'Cliente';
                break;
            case '1':
                $texto_tipo_contraparte = 'Proveedor/Contratista';
                break;
        }
        return $texto_tipo_contraparte;
    }
    
    function devolverTipoEmpresa($indice){
        $respuesta;
        switch ($indice) {
            case '0':
                $respuesta = 'PRIVADA';
                break;
            case '1':
                $respuesta = 'SIN ÁNIMO DE LUCRO';
                break;
            case '2':
                $respuesta = 'OTRA';
                break;
        }
        return $respuesta;
    }

    function devolverTipoOperacionInternacional($indice){
        $respuesta;
        switch ($indice) {
            case '0':
                $respuesta = 'Ninguna';
                break;
            case '1':
                $respuesta = 'Exportaciones';
                break;
            case '2':
                $respuesta = 'Importaciones';
                break;
            case '3':
                $respuesta = 'Transferencias';
                break;
            case '4':
                $respuesta = 'Inversiones';
                break;
            case '5':
                $respuesta = 'Producto financiero en el exterior';
                break;
            case '6':
                $respuesta = 'Otra';
                break;
        }
        return $respuesta;
    }
    function devolverParametrosGenerales(){
        include('con_db.php');
        $respuesta =[];
        $query_parametros_generales= "SELECT * from SAGPARGEN where SAGPARACTIV = 1 ";
        $stmt_parametros_generales = $connexion->prepare($query_parametros_generales);
        if ($stmt_parametros_generales == false) {
            die("Error al preparar la consulta de parámetros generales");
            return 0;
        }else{ 
            $stmt_parametros_generales->execute();
            $filas = $stmt_parametros_generales->fetch(PDO::FETCH_ASSOC);//
            if (count($filas) > 0) {
                $respuesta = $filas;
            }
        }
        return $respuesta;
    }

    function devolverActividadEconomicaEmpresa($codigo_actividad){
        include('con_db.php');
        $respuesta ="";
        $query_consulta_actividad_economica= "SELECT SAGACTECONDESCRI from SAGACTECON WHERE SAGACTECONACTIVA = 1 AND SAGACTCODDANE = ".$codigo_actividad." ORDER BY SAGACTECONCOD";
        $stmt_actividad_economica= $connexion->prepare($query_consulta_actividad_economica);
        if ($stmt_actividad_economica == false) {
            die("Error al preparar la consulta");
            return -1;
        }else{            
            $stmt_actividad_economica->execute();
            $filas = $stmt_actividad_economica->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas['SAGACTECONDESCRI'];   
            }
        }
        return $respuesta;
    }
    
/*_____________________________________________________________________________________*/
    function devolverAutocompletadoFormTotal($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        // Comprobar si el código de la contraparte existe en la tabla 
        $qwery_total_campos= "SELECT * from SAGFORM  WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";        
        $stmt_total_campos= $connexion->prepare($qwery_total_campos);
        if ($stmt_total_campos == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_total_campos->execute();
            $filas = $stmt_total_campos->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    
    function devolverEstadoCompletadoSeccionesForm($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        // Comprobar si el código de la contraparte existe en la tabla 
        $query_consulta_contraparte= "SELECT FORMCOMPLET_1,FORMCOMPLET_2,FORMCOMPLET_3,FORMCOMPLET_4,FORMCOMPLET_5,FORMCOMPLET_6,FORMCOMPLET_7,FORMCOMPLET_8,FORMCOMPLET_9,FORMCOMPLET_10 from SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $query_secciones= $connexion->prepare($query_consulta_contraparte);
        if ($query_secciones == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{
            $query_secciones->execute();            
            $filas = $query_secciones->fetchAll();
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                $obj_form=json_decode(json_encode($filas));                
                for ($i=0; $i < 10 ; $i++) { //Se pone el 10 debido a que son 9 secciones del formulario + la sección del Relacionamiento PEP.
                    $respuesta['FORMCOMPLET_'.($i+1)]=$filas[0]['FORMCOMPLET_'.($i+1)];//Debido a que el campo en la BD lo nombramos FORMCOMPLET_1,2 hasta 10, simplemente rescatamos el texto FORMCOMPLET_ y le concatenamos el número de la sección (i+1 debido a que i empieza en cero).
                }  
            }                            
        }
        return $respuesta;
    }
    
    function devolverAutocompletadoFormSeccion1($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        // Comprobar si el código de la contraparte existe en la tabla 
        $query_consulta_seccion_1= "SELECT FORMFECDIL, FORMNITEMP, FORMNITDV, FORMTIPCONT, FORMRAZSOC, FORMTELCOR, FORMCELCOR, FORMCONTREVFIS, FORMNOMREVFIS, FORMTIPDOCREVFIS, FORMDOCIDREVFIS, FORMTIPEMP, FORMOTROTIPEMP, FORMACTECON, FORMJSONSTRCONTAC 
        from SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_1= $connexion->prepare($query_consulta_seccion_1);
        if ($stmt_seccion_1 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_1->execute();
            $filas = $stmt_seccion_1->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    
    function devolverAutocompletadoFormSeccion2($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_2= "SELECT FORMCONTRINTERNAC, FORMCIUDAD, FORMCIUDPAIS, FORMDIRECC, FORMCORREPLEG, FORMNOMREPLEG, FORMTIPDOREPLEG, FORMDOCREPLEG, FORMTELREPLEG from SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_2= $connexion->prepare($query_consulta_seccion_2);
        if ($stmt_seccion_2 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_2->execute();
            $filas = $stmt_seccion_2->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion3($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        // Comprobar si el código de la contraparte existe en la tabla 
        $query_consulta_seccion_3= "SELECT FORMJSONSTRBENEFIC, FORMLOGRIDEBENEFIN, FORMOKPERSNATBENEFIN from SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_3= $connexion->prepare($query_consulta_seccion_3);
        if ($stmt_seccion_3 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_3->execute();
            $filas = $stmt_seccion_3->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion4($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_4= "SELECT FORMTOTACTIVOS, FORMTOTPASIVOS, FORMTOTPATRIM, FORMINGREMENS, FORMEGREMENS, FORMOTROSINGRE, FORMCONCEPOTRINGRE FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_4= $connexion->prepare($query_consulta_seccion_4);
        if ($stmt_seccion_4 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_4->execute();
            $filas = $stmt_seccion_4->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion5($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_5= "SELECT FORMOPERMONEXT, FORMTIPOPERMONEXT, FORMJSONSTRCUENEXT FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_5= $connexion->prepare($query_consulta_seccion_5);
        if ($stmt_seccion_5 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_5->execute();
            $filas = $stmt_seccion_5->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion6($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_6= "SELECT FORMTIENERELPEP, FORMCODIGDOCUPEP FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_6= $connexion->prepare($query_consulta_seccion_6);
        if ($stmt_seccion_6 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_6->execute();
            $filas = $stmt_seccion_6->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion7($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_7= "SELECT FORMDESCRIORIFON, FORMDECINFOVER FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_7= $connexion->prepare($query_consulta_seccion_7);
        if ($stmt_seccion_7 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_7->execute();
            $filas = $stmt_seccion_7->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion8($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_8= "SELECT FORMCERTIFOPERA, FORMCERTIFIMPLEM, FORMCERTIFREVFPADM FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_8= $connexion->prepare($query_consulta_seccion_8);
        if ($stmt_seccion_8 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_8->execute();
            $filas = $stmt_seccion_8->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion9($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_9= "SELECT FORMACEPTPOLITPRIV, FORMACEPTFPADM, FORMEMAILCOPIARESP 
        FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_9= $connexion->prepare($query_consulta_seccion_9);
        if ($stmt_seccion_9 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_9->execute();
            $filas = $stmt_seccion_9->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
    function devolverAutocompletadoFormSeccion10($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_seccion_10= 
        "SELECT FORMPROCEJUDIC, FORMPROCEJUDICEXPLIC, FORMPOLITANTICOR, FORMPOLITANTICOREXPLIC, FORMSANCENTIDREGUL, FORMSANCENTIDREGULEXPLIC,
        FORMINTERECONFAMIL, FORMINTERECONFAMILEXPLIC, FORMRELACOMERFAMIL, FORMRELACOMERFAMILEXPLIC, FORMINTERCOMPROVEED, FORMINTERCOMPROVEEDEXPLIC,
        FORMRELAGOBIERFAMIL, FORMRELAGOBIERFAMILEXPLIC, FORMBENEFICTERCER, FORMBENEFICTERCEREXPLIC, FORMDECLARINFOVERIDIC, FORMACEPTOPTEE
        FROM SAGFORM WHERE FORMACTIVO = 1 AND CONTRCODIGO = '".$contrcodigo."'";
        $stmt_seccion_10= $connexion->prepare($query_consulta_seccion_10);
        if ($stmt_seccion_10 == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_seccion_10->execute();
            $filas = $stmt_seccion_10->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas;   
            }
        }
        return $respuesta;
    }
//---------------------------------------------------------------------------------------------------------------------------------------    
    function guardarArchivoFTP($archivo_tmp, $nombre_archivo, $extension, $ruta){ /* $archivo, $ruta */
        include('con_db.php');
        include('con_ftp.php');
        
        //echo $fecha->getTimestamp(); getTimestamp()
        //$target_file = $ruta . basename($_FILES["cargar_excel_diligenciado"]["name"]);
        //$file_nombre = $_FILES["cargar_excel_diligenciado"]["name"];
        //$tmp         = $archivo["tmp_name"];//$_FILES["cargar_excel_diligenciado"]
        $nombre_archivo = $nombre_archivo.$extension;
        
        if(is_uploaded_file($archivo_tmp)){
            if(@ftp_chdir($conn_FTP, $ruta )){                
                if(@ftp_put($conn_FTP, $nombre_archivo ,$archivo_tmp,FTP_BINARY))
                echo "Fichero subido correctamente";
                else
                    echo "No ha sido posible subir el fichero";
            }else
                echo "No existe el directorio especificado";
        }else{
            echo 'Por favor cargue un archivo válido.';
        }
        // cerrar la conexión
        ftp_close($conn_FTP);
        /* if(  ftp_put($)  ){ //move_uploaded_file($tmp, $target_file)
            echo "Archivo enviado al servidor FTP exitosamente";
        }else{
            echo "Hubo un error al enviar el archivo al servidor FTP, intentelo nuevamente mas tarde.";
        } */
    }
    function devolverCiudad($ciudadCodigo){
        include('con_db.php');
        $respuesta ="";
        $query_consulta_ciudad= "SELECT SAGCIUDESCRI from SAGCIUDAD WHERE SAGCIUCODIGO = ".intval($ciudadCodigo)." ORDER BY trim(SAGCIUDESCRI) ";
        $stmt_ciudad= $connexion->prepare($query_consulta_ciudad);
        if ($stmt_ciudad == false) {
            die("Error al preparar la consulta");
            return 0;
        }else{            
            $stmt_ciudad->execute();
            $filas = $stmt_ciudad->fetch(PDO::FETCH_ASSOC);
            if (count($filas)>0){// Si se encuentra una o más filas con los datos introducidos, mostram 
                //$obj_form=json_decode(json_encode($filas));            
                    $respuesta = $filas['SAGCIUDESCRI'];   
            }
        }
        return $respuesta;
    }
    function insertarContacto($CONTRCODIGO, $sagcontactiv, $sagcontnom, $sagconttel, $sagcontcor, $sagcontcarg){
        include('con_db.php');
        $respuesta="";
        $query_insert_contacto = "INSERT INTO SAGCONTACT (CONTRCODIGO, SAGCONTACTIV, SAGCONTNOM, SAGCONTTEL, SAGCONTCOR, SAGCONTCARG) 
        values(
            :CONTRCODIGO,
            :contacto_activo,
            :nombre,
            :telefono,
            :correo,
            :cargo        
        )";
        try{
            $stmt_contactos = $connexion->prepare($query_insert_contacto);
                $stmt_contactos->bindParam(':CONTRCODIGO'       ,   $CONTRCODIGO     );
                $stmt_contactos->bindParam(':contacto_activo'   ,   $sagcontactiv    );
                $stmt_contactos->bindParam(':nombre'            ,   $sagcontnom      );
                $stmt_contactos->bindParam(':telefono'          ,   $sagconttel      );
                $stmt_contactos->bindParam(':correo'            ,   $sagcontcor      );
                $stmt_contactos->bindParam(':cargo'             ,   $sagcontcarg     );
            $stmt_contactos->execute();
            $respuesta="Se guardó un contacto exitosamente";
        }
        catch(Exception $e){
            $respuesta = "Ocurrió un error en el servidor al intentar guardar un contacto";
        }  
        return $respuesta; 
    }
    function actualizarEstadoContactosAnteriores($contrcodigo, $bool_activo ){
        include('con_db.php');
        $respuesta="";
        $query_actualizar_contacto = "UPDATE SAGCONTACT 
        set     SAGCONTACTIV = :activo_o_inactivo
        WHERE    CONTRCODIGO = :contraparte_logueada";
        try {
            $stmt_upd_contactos = $connexion->prepare($query_actualizar_contacto);
                $stmt_upd_contactos->bindParam(':contraparte_logueada'      ,   $contrcodigo    );
                $stmt_upd_contactos->bindParam(':activo_o_inactivo'         ,   $bool_activo    );
            $stmt_upd_contactos->execute();
            $respuesta="Se modificó el estado de los contactos exitosamente";
        }
        catch (Exception $e) {
            $respuesta = "Ocurrió un error en el servidor al intentar modificar los contactos";
        }    
    }
    function devolverContactosActivosContraparte($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_contactos="SELECT trim(SAGCONTNOM) as SAGCONTNOM, trim(SAGCONTTEL) as SAGCONTTEL, trim(SAGCONTCOR) as SAGCONTCOR, trim(SAGCONTCARG) as SAGCONTCARG
        from SAGCONTACT WHERE SAGCONTACTIV = 1 AND CONTRCODIGO = ".$contrcodigo;
        $stmt_contactos_activos= $connexion->prepare($query_consulta_contactos);
        if ($stmt_contactos_activos == false) {
            die("Error al preparar la consulta");
        } else {
            $stmt_contactos_activos->execute();
            while ($fila=$stmt_contactos_activos->fetch(PDO::FETCH_ASSOC)) {
                array_push($respuesta,$fila);            
            }
        }
        return $respuesta;
    }    
    
    function insertarBeneficiarioFinal($CONTRCODIGO, $sagbeneactivo, $SAGBENETIPID, $SAGBENENUMIDE, $SAGBENENOMBRE, $SAGBENEADMRECPUB, $SAGBENEEJEPODPUB, $SAGBENEGOZRECPUB, $SAGBENEPORCEPART, $SAGRUTADOCUBENE){
        include('con_db.php');
        $respuesta="";
        $query_insert_beneficiario = "INSERT INTO SAGBENEFIN (CONTRCODIGO, SAGBENEACTIVO, SAGBENETIPID, SAGBENENUMIDE, SAGBENENOMBRE, SAGBENEADMRECPUB, SAGBENEEJEPODPUB, SAGBENEGOZRECPUB, SAGBENEPORCEPART, SAGRUTADOCUBENE) 
        values(
            :CONTRCODIGO,
            :beneficiario_activo,
            :tipo_id,
            :numero_id,
            :nombre_benefin,
            :admin_rec_pub,
            :eje_pod_pub,
            :goz_rec_pub,
            :porcen_parti,
            :ruta_documento     
        )";
        try{
            $stmt_beneficiarios = $connexion->prepare($query_insert_beneficiario);
                $stmt_beneficiarios->bindParam(':CONTRCODIGO'           ,   $CONTRCODIGO     );
                $stmt_beneficiarios->bindParam(':beneficiario_activo'   ,   $sagbeneactivo   );
                $stmt_beneficiarios->bindParam(':tipo_id'               ,   $SAGBENETIPID      );
                $stmt_beneficiarios->bindParam(':numero_id'             ,   $SAGBENENUMIDE      );
                $stmt_beneficiarios->bindParam(':nombre_benefin'        ,   $SAGBENENOMBRE   );
                $stmt_beneficiarios->bindParam(':admin_rec_pub'         ,   $SAGBENEADMRECPUB  );
                $stmt_beneficiarios->bindParam(':eje_pod_pub'           ,   $SAGBENEEJEPODPUB  );
                $stmt_beneficiarios->bindParam(':goz_rec_pub'           ,   $SAGBENEGOZRECPUB  );
                $stmt_beneficiarios->bindParam(':porcen_parti'          ,   $SAGBENEPORCEPART  );
                $stmt_beneficiarios->bindParam(':ruta_documento'        ,   $SAGRUTADOCUBENE  );
            $stmt_beneficiarios->execute();
            $respuesta="Se guardó un beneficiario exitosamente";
        }
        catch(Exception $e){
            $respuesta = "Ocurrió un error en el servidor al intentar guardar un beneficiario. Código de error: ".$e;
        }   
        return $respuesta;
    }
    function actualizarEstadoBeneficiariosAnteriores($contrcodigo, $bool_activo ){
        include('con_db.php');
        $respuesta="";
        $query_actualizar_beneficiario = "UPDATE SAGBENEFIN 
        set        SAGBENEACTIVO = :activo_o_inactivo
        WHERE        CONTRCODIGO = :contraparte_logueada";
        try {
            $stmt_upd_beneficiario = $connexion->prepare($query_actualizar_beneficiario);
                $stmt_upd_beneficiario->bindParam(':contraparte_logueada'      ,   $contrcodigo    );
                $stmt_upd_beneficiario->bindParam(':activo_o_inactivo'         ,   $bool_activo    );
            $stmt_upd_beneficiario->execute();
            $respuesta="Se modificó el estado de los beneficiarios exitosamente";
        }
        catch (Exception $e) {
            $respuesta = "Ocurrió un error en el servidor al intentar modificar los beneficiarios";
        }    
    }
    function devolverBeneficiariosActivosContraparte($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_beneficiarios="SELECT trim(SAGBENETIPID) as SAGBENETIPID, trim(SAGBENENUMIDE) as SAGBENENUMIDE
        , trim(SAGBENENOMBRE) as SAGBENENOMBRE, SAGBENEADMRECPUB, SAGBENEEJEPODPUB, SAGBENEGOZRECPUB
        , SAGBENEPORCEPART
        from SAGBENEFIN WHERE SAGBENEACTIVO = 1 AND CONTRCODIGO = ".$contrcodigo;
        $stmt_beneficiarios_activos= $connexion->prepare($query_consulta_beneficiarios);
        if ($stmt_beneficiarios_activos == false) {
            die("Error al preparar la consulta");
        } else {
            $stmt_beneficiarios_activos->execute();
            while ($fila=$stmt_beneficiarios_activos->fetch(PDO::FETCH_ASSOC)) {
                array_push($respuesta,$fila);            
            }
        }
        return $respuesta;
    }
    
    function insertarOperacionInternacional($CONTRCODIGO, $SAGOPERACTIV, $SAGOPETIPPROD, $SAGOPEIDPROD, $SAGOPEENTIDAD
        , $SAGOPEMONTO, $SAGOPEMONEDA, $SAGOPEPAIS, $SAGOPECIUDAD){
        include('con_db.php');
        $respuesta="";
        $query_insert_beneficiario = "INSERT INTO SAGOPERINTER (CONTRCODIGO, SAGOPERACTIV, SAGOPETIPPROD, SAGOPEIDPROD, SAGOPEENTIDAD
        , SAGOPEMONTO, SAGOPEMONEDA, SAGOPEPAIS, SAGOPECIUDAD) 
        values(
            :CONTRCODIGO,
            :operacion_activa,
            :tipo_producto,
            :numero_id_produc,
            :entidad,
            :monto_produc,
            :moneda_produc,
            :pais_oper_inter,
            :ciudad_oper_inter
        )";
        try{
            $stmt_beneficiarios = $connexion->prepare($query_insert_beneficiario);
                $stmt_beneficiarios->bindParam(':CONTRCODIGO'           ,   $CONTRCODIGO     );
                $stmt_beneficiarios->bindParam(':operacion_activa'      ,   $SAGOPERACTIV   );
                $stmt_beneficiarios->bindParam(':tipo_producto'         ,   $SAGOPETIPPROD      );
                $stmt_beneficiarios->bindParam(':numero_id_produc'      ,   $SAGOPEIDPROD      );
                $stmt_beneficiarios->bindParam(':entidad'               ,   $SAGOPEENTIDAD   );
                $stmt_beneficiarios->bindParam(':monto_produc'          ,   $SAGOPEMONTO  );
                $stmt_beneficiarios->bindParam(':moneda_produc'         ,   $SAGOPEMONEDA  );
                $stmt_beneficiarios->bindParam(':pais_oper_inter'       ,   $SAGOPEPAIS  );
                $stmt_beneficiarios->bindParam(':ciudad_oper_inter'     ,   $SAGOPECIUDAD  );
            $stmt_beneficiarios->execute();
            $respuesta="Se guardó una operación internacional exitosamente";
        }
        catch(Exception $e){
            $respuesta = "Ocurrió un error en el servidor al intentar guardar una operación internacional. Código de error: ".$e;
        }   
        return $respuesta;
    }
    function actualizarEstadoOperacionesInternacionalesAnteriores($contrcodigo, $bool_activa ){
        include('con_db.php');
        $respuesta="";
        $query_actualizar_operacion_internacional = "UPDATE SAGOPERINTER 
        set        SAGOPERACTIV  = :activa_o_inactiva
        WHERE        CONTRCODIGO = :contraparte_logueada";
        try {
            $stmt_upd_oper_inter = $connexion->prepare($query_actualizar_operacion_internacional);
                $stmt_upd_oper_inter->bindParam(':contraparte_logueada'      ,   $contrcodigo    );
                $stmt_upd_oper_inter->bindParam(':activa_o_inactiva'         ,   $bool_activa    );
            $stmt_upd_oper_inter->execute();
            $respuesta="Se modificó el estado de las operaciones internacionales exitosamente";
        }
        catch (Exception $e) {
            $respuesta = "Ocurrió un error en el servidor al intentar modificar las operaciones internacionales";
        }    
    }
    function devolverOperacionesInternacionalesActivasContraparte($contrcodigo){
        include('con_db.php');
        $respuesta =[];
        $query_consulta_operaciones_internacionales="SELECT trim(SAGOPETIPPROD) as SAGOPETIPPROD, trim(SAGOPEIDPROD) as SAGOPEIDPROD
        , trim(SAGOPEENTIDAD) as SAGOPEENTIDAD, SAGOPEMONTO, SAGOPEMONEDA, SAGOPEPAIS , SAGOPECIUDAD
        from SAGOPERINTER WHERE SAGOPERACTIV = 1 AND CONTRCODIGO = ".$contrcodigo;
        $stmt_operaciones_internacionales_activas= $connexion->prepare($query_consulta_operaciones_internacionales);
        if ($stmt_operaciones_internacionales_activas == false) {
            die("Error al preparar la consulta");
        } else {
            $stmt_operaciones_internacionales_activas->execute();
            while ($fila=$stmt_operaciones_internacionales_activas->fetch(PDO::FETCH_ASSOC)) {
                array_push($respuesta,$fila);            
            }
        }
        return $respuesta;
    }
    

    //EOF
?>