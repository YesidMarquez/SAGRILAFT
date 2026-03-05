<?php

session_start();
header('Content-Type: text/html; charset=utf-8');
if (!isset($_SESSION['redirect_count'])) {
    $_SESSION['redirect_count'] = 0;
}
if ($_SESSION['redirect_count'] < 20) {
    $_SESSION['redirect_count']++;
} else {
    echo "Demasiados intentos de redirección!!!";
}
include("BACK/funciones.php");
$parametros = devolverParametrosGenerales();
if (isset($_SESSION['user_name']) && isset($_SESSION['user_id'])) {

    ini_set("default_charset", "UTF-8");
    mb_internal_encoding("UTF-8");       //Las anteriores 2 líneas se encargan de forzar a PHP a renderizar el texto de toda la página Lobby.php en encode UTF-8, o de lo contrario saldrán caracteres extraños en los acentos, tílder y la Ñ.



    $array_secciones = devolverEstadoCompletadoSeccionesForm($_SESSION['user_id']);

    $array_seccion_1    = devolverAutocompletadoFormSeccion1($_SESSION['user_id']);
    //print_r($array_seccion_1 );die();//obtengo todos los campos de la sección 1 en un array asociativo.     
    $array_seccion_2    = devolverAutocompletadoFormSeccion2($_SESSION['user_id']);
    $array_seccion_3    = devolverAutocompletadoFormSeccion3($_SESSION['user_id']);
    $array_seccion_4    = devolverAutocompletadoFormSeccion4($_SESSION['user_id']);
    $array_seccion_5    = devolverAutocompletadoFormSeccion5($_SESSION['user_id']);
    $array_seccion_6    = devolverAutocompletadoFormSeccion6($_SESSION['user_id']);
    $array_seccion_7    = devolverAutocompletadoFormSeccion7($_SESSION['user_id']);
    $array_seccion_8    = devolverAutocompletadoFormSeccion8($_SESSION['user_id']);
    $array_seccion_9    = devolverAutocompletadoFormSeccion9($_SESSION['user_id']);
    $array_seccion_10   = devolverAutocompletadoFormSeccion10($_SESSION['user_id']);


    $_SESSION['TOTAL_RESPUESTAS'] = devolverAutocompletadoFormTotal($_SESSION['user_id']);


?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Importando CSS y JS de MDB (Material Design Bootstrap) -->
        <link href="CSS/mdb.min.css" rel="stylesheet">
        <script src="JS/mdb.min.js"></script>
        <!-- Importando CSS y JS de DataTables, PDFMake, GZIP y BOOTSTRAP 5 -->
        <link href="RESOURCES/DataTables/datatables.min.css" rel="stylesheet">
        <script src="RESOURCES/DataTables/datatables.min.js"></script>
        <!-- Importando CSS  de Font Awesome 5-->
        <link href="CSS/all.min.css" rel="stylesheet">
        <!-- CSS personalizado para el sitio -->
        <link href="CSS/estilos_propios.css" rel="stylesheet">
        <link rel="icon" href="favicon.ico" type="image/x-icon" sizes="32x16">
        <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
        <title>Sistema SAGRILAFT MC</title>
        <style>
            .footer {

                color: white;
                padding: 2rem 0 1rem;
                margin-top: auto;
            }

            .footer-copyright {
                border-top: 1px solid rgba(175, 101, 101, 0.1);
                padding-top: 1rem;
                font-size: 0.9rem;
                color: rgba(12, 12, 12, 0.7);
            }

            .footer-copyright a {
                color: rgba(15, 15, 15, 0.9);
                text-decoration: none;

            }

            .footer-copyright a:hover {
                color: black;
                text-decoration: underline;
                font-size: 1rem;
            }
        </style>
    </head>
    <script type="text/javascript">
        function crearElementosRevisorFiscal() {

            var input_group_revisor_fiscal = document.getElementById('input_group_revisor_fiscal');
            var form_group_1 = document.createElement('div');
            form_group_1.id = "form_group_rev_fis_1";
            form_group_1.className += 'form-group p-2 col-4';

            var label_rfc = document.createElement('label');
            label_rfc.setAttribute("for", "nombre_revisor_fiscal");
            label_rfc.className += "form-label";
            label_rfc.innerHTML = "Nombre Revisor Fiscal";
            form_group_1.appendChild(label_rfc);
            var input_rfc = document.createElement('input');
            input_rfc.type = "text";
            input_rfc.id = "nombre_revisor_fiscal";
            input_rfc.name = "nombre_revisor_fiscal";
            input_rfc.placeholder = "Ingrese el nombre del revisor fiscal";
            input_rfc.className += "form-control";
            input_rfc.required = true;
            form_group_1.appendChild(input_rfc);
            input_group_revisor_fiscal.appendChild(form_group_1);

            var form_group_2 = document.createElement('div');
            form_group_2.id = "form_group_rev_fis_2";
            form_group_2.className += 'form-group p-2 col-3';

            //creamos el label y el select para el tipo de identificación del revisor fiscal
            var label_rfc = document.createElement('label');
            label_rfc.setAttribute("for", "tipo_id_revisor_fiscal");
            label_rfc.className += "form-label";
            label_rfc.innerHTML = "Tipo de Documento Revisor Fiscal";
            form_group_2.appendChild(label_rfc);
            var sel_tip_identi = document.createElement("select");
            sel_tip_identi.className += ' form-control  select-input';
            sel_tip_identi.id = 'tipo_id_revisor_fiscal';
            sel_tip_identi.name = 'tipo_id_revisor_fiscal';
            sel_tip_identi.placeholder = 'tipo de indentificación';
            sel_tip_identi.setAttribute("role", "listbox");
            sel_tip_identi.setAttribute("required", "true");

            var option1 = document.createElement("option");
            var option2 = document.createElement("option");
            var option3 = document.createElement("option");
            var option4 = document.createElement("option");
            var option5 = document.createElement("option");
            var option6 = document.createElement("option");
            var option7 = document.createElement("option");

            option1.value = "0";
            option1.innerHTML = "Cédula Ciudadanía";
            option2.value = "1";
            option2.innerHTML = "Cédula Extranjera";
            option3.value = "2";
            option3.innerHTML = "Registro Civil";
            option4.value = "3";
            option4.innerHTML = "Pasaporte";
            option5.value = "4";
            option5.innerHTML = "Tarjeta Identidad";
            option6.value = "5";
            option6.innerHTML = "Permiso temporal de permanencia";
            option7.value = "6";
            option7.innerHTML = "Otro Documento Extranjero (Persona Natural)";
            sel_tip_identi.appendChild(option1);
            sel_tip_identi.appendChild(option2);
            sel_tip_identi.appendChild(option3);
            sel_tip_identi.appendChild(option4);
            sel_tip_identi.appendChild(option5);
            sel_tip_identi.appendChild(option6);
            sel_tip_identi.appendChild(option7);
            form_group_2.appendChild(sel_tip_identi);
            input_group_revisor_fiscal.appendChild(form_group_2);

            var form_group_3 = document.createElement('div');
            form_group_3.id = "form_group_rev_fis_3";
            form_group_3.className += 'form-group p-2 col-3';

            var label_rfc = document.createElement('label');
            label_rfc.setAttribute("for", "documento_revisor_fiscal");
            label_rfc.className += "form-label";
            label_rfc.innerHTML = "Número Documento Revisor Fiscal";
            form_group_3.appendChild(label_rfc);
            input_rfc = document.createElement('input');
            input_rfc.type = "text";
            input_rfc.id = "documento_revisor_fiscal";
            input_rfc.name = "documento_revisor_fiscal";
            input_rfc.placeholder = "Ingrese el número del documento del revisor fiscal";
            input_rfc.className += "form-control";
            input_rfc.required = true;
            form_group_3.appendChild(input_rfc);
            input_group_revisor_fiscal.appendChild(form_group_3);
        }

        function eliminarElementosRevisorFiscal() {
            var input_group_revisor_fiscal = document.getElementById('input_group_revisor_fiscal');
            input_group_revisor_fiscal.removeChild(document.getElementById('form_group_rev_fis_1'));
            input_group_revisor_fiscal.removeChild(document.getElementById('form_group_rev_fis_2'));
            input_group_revisor_fiscal.removeChild(document.getElementById('form_group_rev_fis_3'));
        }

        function ocultarSelectCiudades() {
            var form_group_ciudad_pais = document.getElementById('form_group_ciudad_pais');
            var form_group_ciudades = document.getElementById('form_group_ciudades');
            form_group_ciudad_pais.removeAttribute('hidden');
            form_group_ciudad_pais.style.visibility = "visible";
            form_group_ciudades.style.visibility = "hidden";
        }

        function mostrarSelectCiudades() {
            var form_group_ciudad_pais = document.getElementById('form_group_ciudad_pais');
            var form_group_ciudades = document.getElementById('form_group_ciudades');
            form_group_ciudad_pais.style.visibility = "hidden";
            form_group_ciudades.style.visibility = "visible";
        }

        function mostrarTabRelacionamientoPEP() {
            var tab_relacionamiento_pep = document.getElementById('v-pills-link6-tab');
            tab_relacionamiento_pep.removeAttribute('hidden');
            tab_relacionamiento_pep.visibility = "visible";
        }

        function ocultarTabRelacionamientoPEP() {
            var tab_relacionamiento_pep = document.getElementById('v-pills-link6-tab');
            tab_relacionamiento_pep.setAttribute('hidden', 'true');
            tab_relacionamiento_pep.visibility = 'hidden';
        }

        function mostrarTabPTEE() {
            var tab_PTEE = document.getElementById('v-pills-link10-tab');
            tab_PTEE.removeAttribute('hidden');
            tab_PTEE.visibility = "visible";
        }

        function ocultarTabPTEE() {
            var tab_PTEE = document.getElementById('v-pills-link10-tab');
            tab_PTEE.setAttribute('hidden', 'true');
            tab_PTEE.visibility = "hidden";
        }

        function mostrarTabPoliticas() {
            var tab_politicas = document.getElementById('v-pills-link9-tab');
            tab_politicas.removeAttribute('hidden');
            tab_politicas.visibility = "visible";
        }

        function ocultarTabPoliticas() {
            var tab_Politicas = document.getElementById('v-pills-link9-tab');
            tab_Politicas.setAttribute('hidden', 'true');
            tab_Politicas.visibility = "hidden";
        }

        function mostrar_cargando() {
            var boton_guardar_X = document.getElementById("guardar_X");
            boton_guardar_X.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;&nbsp; Procesando...';
            boton_guardar_X.disabled = true;
        }

        function ocultar_cargando() {
            var boton_guardar_X = document.getElementById("guardar_X");
            boton_guardar_X.disabled = false;
            //boton_guardar_X.innerHTML = '<strong>Crear Token Seguro</strong>';
        }
        /* function verificarSeccionesCompletadas(){
             var seccion_1_verde  = window.getComputedStyle( document.getElementById('v-pills-link1-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_2_verde  = window.getComputedStyle( document.getElementById('v-pills-link2-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_3_verde  = window.getComputedStyle( document.getElementById('v-pills-link3-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_4_verde  = window.getComputedStyle( document.getElementById('v-pills-link4-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_5_verde  = window.getComputedStyle( document.getElementById('v-pills-link5-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_6_verde  = window.getComputedStyle( document.getElementById('v-pills-link6-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_7_verde  = window.getComputedStyle( document.getElementById('v-pills-link7-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_8_verde  = window.getComputedStyle( document.getElementById('v-pills-link8-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_9_verde  = window.getComputedStyle( document.getElementById('v-pills-link9-tab') ).backgroundColor == 'rgb(19, 156, 73)' ;
             var seccion_10_verde = window.getComputedStyle( document.getElementById('v-pills-link10-tab')).backgroundColor == 'rgb(19, 156, 73)' ;
             
             var seccion_6_oculta = document.getElementById('v-pills-link6-tab').hidden;
             var seccion_10_oculta=document.getElementById('v-pills-link10-tab').hidden;
             console.log(seccion_1_verde,seccion_2_verde,seccion_3_verde,seccion_4_verde,seccion_5_verde,seccion_6_verde,seccion_7_verde,seccion_8_verde,seccion_9_verde,seccion_10_verde);
             
             if(seccion_1_verde&&seccion_2_verde&&seccion_3_verde&&seccion_4_verde&&seccion_5_verde&&seccion_7_verde&&seccion_8_verde
                && (( seccion_6_verde||seccion_10_verde) || (seccion_6_oculta||seccion_10_oculta) ) ){
                 //dibujar con javascript una ventana modal  de que todo esta completo:
                 mostrarTabPoliticas();  
                 console.log("Se ve el tab de politicas. Seccion 6:"+ seccion_6_verde +', '+  seccion_6_oculta + " Sección 10 PTEE: "+seccion_10_verde+','+seccion_10_oculta );
                
             }else{
                 ocultarTabPoliticas();
                 console.log("NO Se ve el tab de politicas. Seccion 6:"+ seccion_6_verde +', '+  seccion_6_oculta + " Sección 10 PTEE: "+seccion_10_verde+','+seccion_10_oculta );
             }        
         } */
    </script>

    <body>
        <header>
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg bg-body fixed-top py-0 px-0">
                <div class="container-fluid p-0">
                    <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarExample01"
                        aria-controls="navbarExample01" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarExample01">
                        <div class="me-auto" style="{display: flex;align-items: center;}">
                            <img src="IMG/logo-mc.png" width="100%" height="65px" alt="Logo Empresa MC"
                                style=" background-color: #004b96; ">
                        </div>
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item px-4">
                                <label class="nav-link px-2"><?php echo 'Bienvenid@  &nbsp; ' . utf8_encode($_SESSION['user_name']); ?></label>
                            </li>
                            <li class="nav-item active px-4">
                                <a class="nav-link" type="button" aria-current="page" id="cerrar_sesion"
                                    style="{ width: 100%; heigth: 100%; background-color: #a0b1bc; }">
                                    <strong>Cerrar Sesión</strong>
                                </a>
                            </li>
                            <script>
                                var boton_cerar_sesion = document.getElementById("cerrar_sesion");
                                // Clic en el Botón cerrar sesión
                                boton_cerar_sesion.addEventListener('click', function(e) {
                                    var pagina_index = '<?php echo $parametros["SAGINDEX"]; ?>';
                                    $.ajax({
                                        url: 'BACK/kill_session.php',
                                        method: 'post',
                                        success: function() {
                                            window.location.href =
                                                pagina_index;
                                        }
                                    });
                                });
                            </script>
                        </ul>
                    </div>
                </div>
            </nav>
            <!-- Navbar -->
            <!-- Jumbotron -->
            <div class="p-2 bg-body-tertiary">
                <div class="row  py-5">
                    <div class="card">
                        <div class=" card-body-justify">
                            <div class="container-fluid ">
                                <br>
                                <h4 class="card-title">Formulario de Conocimiento de las Contrapartes - Media Commerce
                                    Partners S.A.S</h4><br>
                                <p class="card-text px-2" style="text-align: justify;">
                                    Nos complace darle la bienvenida. Como contraparte de nuestro proceso de debida diligencia para el cumplimiento de los programas SAGRILAFT y PTEE.
                                    Este formulario es una herramienta esencial que nos permite conocer mejor a nuestras contrapartes y asegurar que nuestras relaciones comerciales se basen en la confianza mutua, respeto y cumplimiento de las normas legales y éticas.
                                    Agradecemos de antemano su cooperación y comprensión. Si tiene alguna pregunta o necesita ayuda para completar el formulario, no dude en ponerse en contacto con nosotros.</br>
                                    <strong>Oficial de cumplimiento: oficialsagrilaftptee@mc.net.co</strong>
                                </p>

                                <p class="card-text px-2 ">Gracias a su apoyo y compromiso podemos construir
                                    relaciones basadas en la confianza y soportadas en conductas empresariales responsables.
                                </p>



                            </div>
                        </div>
                        <div class="container-fluid">
                            <br>
                            <a type="button" class="btn btn-sm btn-primary p-2 col-5 " target="new"
                                href="https://www.supersociedades.gov.co/documents/107391/161229/Circular-Externa-100-000008-de-11-de-junio-de-2021.pdf/ffd6193a-7cba-ad71-411c-8e542e38265c?t=1675960345931">Conoce
                                más acerca de la circular SAGRILAFT</a>
                            <a type="button" class="btn btn-sm btn-primary p-2 col-5  " target="new"
                                href="https://www.supersociedades.gov.co/documents/107391/161157/Circular_100-000011_de_9_de_agosto_de_2021.pdf/ce288d24-7b40-6bed-673f-b7bf9e6d7d6a?t=1668547644405">
                                Conoce más acerca de la circular de PTEE </a>
                            <br> <br>
                        </div>
                    </div>
                </div> <!-- Fin DIV class row -->
            </div>
            <!-- Jumbotron -->
        </header>
        <div class="row px-2">
            <div class="col-2">
                <!-- Tab navs -->
                <div class="nav flex-column nav-pills text-center" id="v-pills-tab" role="tablist"
                    aria-orientation="vertical">
                    <a class="nav-link active" id="v-pills-link1-tab" data-mdb-toggle="pill" href="#v-pills-link1"
                        role="tab" aria-controls="v-pills-link1" aria-selected="true"><strong> <br> INFORMACIÓN
                            GENERAL I</strong></a>
                    <a class="nav-link" id="v-pills-link2-tab" data-mdb-toggle="pill" href="#v-pills-link2" role="tab"
                        aria-controls="v-pills-link2" aria-selected="false"><strong> <br>INFORMACIÓN
                            GENERAL II</strong></a>
                    <a class="nav-link" id="v-pills-link3-tab" data-mdb-toggle="pill" href="#v-pills-link3" role="tab"
                        aria-controls="v-pills-link3" aria-selected="false"><strong> <br>INFOMACIÓN DE BENEFICIARIOS
                            FINALES</strong></a>
                    <a class="nav-link" id="v-pills-link4-tab" data-mdb-toggle="pill" href="#v-pills-link4" role="tab"
                        aria-controls="v-pills-link4" aria-selected="false"><strong> <br> INFORMACIÓN
                            FINANCIERA</strong></a>
                    <a class="nav-link" id="v-pills-link5-tab" data-mdb-toggle="pill" href="#v-pills-link5" role="tab"
                        aria-controls="v-pills-link5" aria-selected="false"><strong> <br>ACTIVIDADES EN OPERACIONES
                            INTERNACIONALES</strong></a>
                    <a class="nav-link" id="v-pills-link6-tab" data-mdb-toggle="pill" href="#v-pills-link6" role="tab"
                        aria-controls="v-pills-link6" aria-selected="false" hidden><strong> <br>RELACIONAMIENTO CON PERSONAS
                            EXPUESTAS POLÍTICAMENTE (PEP)</strong></a><!-- Sección #6 Oculta por defecto. Dependiente de un campo para su visibilidad -->
                    <a class="nav-link" id="v-pills-link7-tab" data-mdb-toggle="pill" href="#v-pills-link7" role="tab"
                        aria-controls="v-pills-link7" aria-selected="false"><strong> <br>DECLARACIÓN DE ORIGEN DE BIENES
                            Y/O FONDOS</strong></a>
                    <a class="nav-link" id="v-pills-link8-tab" data-mdb-toggle="pill" href="#v-pills-link8" role="tab"
                        aria-controls="v-pills-link8" aria-selected="false"><strong> <br> GESTIÓN INTERNA DE LOS RIESGOS
                            LAFT/FPADM</strong></a>
                    <a class="nav-link" id="v-pills-link10-tab" data-mdb-toggle="pill" href="#v-pills-link10" role="tab"
                        aria-controls="v-pills-link10" aria-selected="false" hidden><strong> <br>PTEE</strong>
                    </a><!-- Sección #10 Oculta por defecto. Dependiente de un campo para su visibilidad -->
                    <a class="nav-link" id="v-pills-link9-tab" data-mdb-toggle="pill" href="#v-pills-link9" role="tab"
                        aria-controls="v-pills-link9" aria-selected="false"><strong> <br>AVISOS DE PRIVACIDAD</strong></a>

                </div>
                <!-- Tab navs -->
            </div>
            <div class="col-10">
                <!-- Tab content -->
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade active show" id="v-pills-link1" role="tabpanel"
                        aria-labelledby="v-pills-link1-tab">
                        <!-- Tab pannel 1-->
                        <form id="informacion_general">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <br>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label" for="nit">NIT de la empresa</label>
                                        <input type="number" id="nit" class="form-control" name="nit" inputMode="numeric"
                                            pattern="[0-9]*" min="0" max="9999999999" required />
                                    </div>
                                    <div class="form-group p-2 col-2">
                                        <label class="form-label" for="dv">Dígito de verificación</label>
                                        <input type="number" id="dv" name="dv" class="form-control" inputMode="numeric"
                                            pattern="[0-9]*" min="0" max="99" required />
                                    </div>
                                    <!-- <div class="form-group p-2 col-3">
                                    <label class="form-label" for="fecha_diligenciamiento" hidden>Fecha
                                        diligenciamiento</label>
                                    <input type="date" id="fecha_diligenciamiento" name="fecha_diligenciamiento"
                                        class="form-control" hidden/>
                                </div> -->
                                </div>
                                <br>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <label class="form-label" for="razon_social">Nombre / Razón Social</label>
                                        <input type="text" name="razon_social" id="razon_social"
                                            placeholder="Razón social de su empresa" class="form-control" maxlength="255"
                                            required>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label select-labe" for="tipo_contraparte">Tipo de Contraparte</label>
                                        <select name="tipo_contraparte" id="tipo_contraparte" class="form-control select-input"
                                            role="listbox" required>
                                            <option value='0'>Cliente</option>
                                            <option value='1'>Proveedor/Contratista</option>
                                        </select>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label" for="telefono_corp">Teléfono Corporativo</label>
                                        <input type="tel" name="telefono_corp" id="telefono_corp" class="form-control" required>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label" for="celular_corp">Celular Corporativo</label>
                                        <input type="tel" name="celular_corp" id="celular_corp" class="form-control" required>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group justify-middle text-center justify-content-center" id="input_group_revisor_fiscal">
                                    <div class="form-group p-2 col-12">
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12" id="texto_revisor_fiscal" for="label_revisor_fiscal">
                                                <strong> ¿Está obligado a contar con revisor fiscal? </strong>
                                            </label>
                                            <label class="form-label p-2 m-0" id="label_revisor_fiscal">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="revisor_fiscal" id='revisor_fiscal'>
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    var check_revisor_fiscal = document.getElementById('revisor_fiscal');
                                    check_revisor_fiscal.addEventListener('change', (event) => {
                                        if (check_revisor_fiscal.checked) {
                                            crearElementosRevisorFiscal();
                                        } else {
                                            eliminarElementosRevisorFiscal();
                                        }
                                    });
                                </script>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label select-label" for="select_tipo_empresa">Tipo de empresa</label>
                                        <select name="tipo_empresa" id="select_tipo_empresa"
                                            class="form-control select-input" role="listbox" required>
                                            <option value="0"> PRIVADA </option>
                                            <option value="1"> SIN ÁNIMO DE LUCRO </option>
                                            <option value="2"> OTRA </option>
                                        </select>
                                    </div>
                                    <div class="form-group p-2 col-6" id="form_group_otra_empresa" hidden>
                                        <label class="form-label " for="otro_tipo_empresa">Seleccionó "Otra". Ingrese el Tipo de empresa</label>
                                        <input type="text" class="form-control " name="otro_tipo_empresa" id="otro_tipo_empresa" />
                                    </div>
                                    <script type=text/javascript>
                                        var select_tipo_empresa = document.getElementById("select_tipo_empresa");
                                        select_tipo_empresa.addEventListener('change', function() {
                                            var indiceSelect = this.selectedIndex;
                                            var div_otro_tipo_empresa = document.getElementById('form_group_otra_empresa');
                                            if (indiceSelect == 2) {
                                                // Si el usuario selecciona "OTRA", se muestra un input tipo text para escribir el tipo de empresa:
                                                div_otro_tipo_empresa.removeAttribute('hidden');
                                                div_otro_tipo_empresa.visibility = "visible";
                                                document.getElementById('otro_tipo_empresa').focus();
                                            } else {
                                                div_otro_tipo_empresa.setAttribute('hidden', 'true');
                                                div_otro_tipo_empresa.visibility = "hidden";
                                            }
                                        });
                                    </script>
                                    <div class="row justify-middle text-center justify-content-center">
                                        <div class="form-group text-center p-2 col-10">
                                            <label class="form-label select-label mx-0" for="select_actividad"><b><b>Actividad económica de
                                                        la empresa</b></b></label>
                                            <select name="actividad_economica" id="select_actividad" class="form-control select-input" role="listbox" required>
                                                <!-- <option value = '0'>          ELIJA UNA OPCIÓN</option> -->
                                                <option value='1313'>1313 - Acabado de productos textiles</option>
                                                <option value='1922'>1922 - Actividad de mezcla de combustibles</option>
                                                <option value='8110'>8110 - Actividades combinadas de apoyo a instalaciones</option>
                                                <option value='8211'>8211 - Actividades combinadas de servicios administrativos de oficina</option>
                                                <option value='6630'>6630 - Actividades de administración de fondos</option>
                                                <option value='7010'>7010 - Actividades de administración empresarial</option>
                                                <option value='5223'>5223 - Actividades de aeropuertos, servicios de navegación aérea y demás actividades conexas al transporte aéreo</option>
                                                <option value='8291'>8291 - Actividades de agencias de cobranza y oficinas de calificación crediticia</option>
                                                <option value='7810'>7810 - Actividades de agencias de empleo</option>
                                                <option value='7820'>7820 - Actividades de agencias de empleo temporal</option>
                                                <option value='6391'>6391 - Actividades de agencias de noticias</option>
                                                <option value='6621'>6621 - Actividades de agentes y corredores de seguros</option>
                                                <option value='161'>161 - Actividades de apoyo a la agricultura</option>
                                                <option value='8560'>8560 - Actividades de apoyo a la educación</option>
                                                <option value='162'>162 - Actividades de apoyo a la ganadería</option>
                                                <option value='8691'>8691 - Actividades de apoyo diagnóstico</option>
                                                <option value='910'>910 - Actividades de apoyo para la extracción de petróleo y de gas natural</option>
                                                <option value='990'>990 - Actividades de apoyo para otras actividades de explotación de minas y canteras</option>
                                                <option value='8692'>8692 - Actividades de apoyo terapéutico</option>
                                                <option value='7110'>7110 - Actividades de arquitectura e ingeniería y otras actividades conexas de consultoría técnica</option>
                                                <option value='8810'>8810 - Actividades de asistencia social sin alojamiento para personas mayores y discapacitadas</option>
                                                <option value='9411'>9411 - Actividades de asociaciones empresariales y de empleadores</option>
                                                <option value='9492'>9492 - Actividades de asociaciones políticas</option>
                                                <option value='9412'>9412 - Actividades de asociaciones profesionales</option>
                                                <option value='9491'>9491 - Actividades de asociaciones religiosas</option>
                                                <option value='8730'>8730 - Actividades de atención en instituciones para el cuidado de personas mayores y/o discapacitadas</option>
                                                <option value='8710'>8710 - Actividades de atención residencial medicalizada de tipo general</option>
                                                <option value='8720'>8720 - Actividades de atención residencial, para el cuidado de pacientes con retardo mental, enfermedad mental y consumo de sustancias psicoactivas</option>
                                                <option value='9101'>9101 - Actividades de bibliotecas y archivos</option>
                                                <option value='8220'>8220 - Actividades de centros de llamadas (Call center)</option>
                                                <option value='9312'>9312 - Actividades de clubes deportivos</option>
                                                <option value='6493'>6493 - Actividades de compra de cartera o factoring</option>
                                                <option value='7020'>7020 - Actividades de consultaría de gestión</option>
                                                <option value='6202'>6202 - Actividades de consultoría informática y actividades de administración de instalaciones informáticas</option>
                                                <option value='6920'>6920 - Actividades de contabilidad, teneduría de libros, auditoría financiera y asesoría tributaria</option>
                                                <option value='8422'>8422 - Actividades de defensa</option>
                                                <option value='6201'>6201 - Actividades de desarrollo de sistemas informáticos (planificación, análisis, diseño, programación, pruebas)</option>
                                                <option value='8030'>8030 - Actividades de detectives e investigadores privados</option>
                                                <option value='5913'>5913 - Actividades de distribución de películas cinematográficas, videos, programas, anuncios y comerciales de televisión</option>
                                                <option value='8292'>8292 - Actividades de envase y empaque</option>
                                                <option value='9007'>9007 - Actividades de espectáculos musicales en vivo</option>
                                                <option value='5221'>5221 - Actividades de estaciones, vías y servicios complementarios para el transporte terrestre</option>
                                                <option value='5914'>5914 - Actividades de exhibición de películas cinematográficas y videos</option>
                                                <option value='7420'>7420 - Actividades de fotografía</option>
                                                <option value='5920'>5920 - Actividades de grabación de sonido y edición de música</option>
                                                <option value='8610'>8610 - Actividades de hospitales y clínicas, con internación</option>
                                                <option value='1811'>1811 - Actividades de impresión</option>
                                                <option value='9103'>9103 - Actividades de jardines botánicos, zoológicos y reservas naturales</option>
                                                <option value='9200'>9200 - Actividades de juegos de azar y apuestas</option>
                                                <option value='8621'>8621 - Actividades de la práctica médica, sin internación</option>
                                                <option value='8622'>8622 - Actividades de la práctica odontológica</option>
                                                <option value='7911'>7911 - Actividades de las agencias de viaje</option>
                                                <option value='6614'>6614 - Actividades de las casas de cambio</option>
                                                <option value='6422'>6422 - Actividades de las compañías de financiamiento</option>
                                                <option value='6424'>6424 - Actividades de las cooperativas financieras</option>
                                                <option value='6421'>6421 - Actividades de las corporaciones financieras</option>
                                                <option value='9700'>9700 - Actividades de los hogares individuales como empleadores de personal doméstico</option>
                                                <option value='8415'>8415 - Actividades de los otros órganos de control</option>
                                                <option value='6615'>6615 - Actividades de los profesionales de compra y venta de divisas</option>
                                                <option value='5320'>5320 - Actividades de mensajería</option>
                                                <option value='7912'>7912 - Actividades de operadores turísticos</option>
                                                <option value='9900'>9900 - Actividades de organizaciones y entidades extraterritoriales</option>
                                                <option value='9499'>9499 - Actividades de otras asociaciones n.c.p.</option>
                                                <option value='5629'>5629 - Actividades de otros servicios de comidas</option>
                                                <option value='8130'>8130 - Actividades de paisajismo y servicios de mantenimiento conexos</option>
                                                <option value='9321'>9321 - Actividades de parques de atracciones y parques temáticos</option>
                                                <option value='8430'>8430 - Actividades de planes de seguridad social de afiliación obligatoria</option>
                                                <option value='5912'>5912 - Actividades de posproducción de películas cinematográficas, videos, programas, anuncios y comerciales de televisión</option>
                                                <option value='5911'>5911 - Actividades de producción de películas cinematográficas, videos, programas, anuncios y comerciales de televisión</option>
                                                <option value='6020'>6020 - Actividades de programación y transmisión de televisión</option>
                                                <option value='6010'>6010 - Actividades de programación y transmisión en el servicio de radiodifusión sonora</option>
                                                <option value='5222'>5222 - Actividades de puertos y servicios complementarios para el transporte acuático</option>
                                                <option value='3900'>3900 - Actividades de saneamiento ambiental y otros servicios de gestión de desechos</option>
                                                <option value='8010'>8010 - Actividades de seguridad privada</option>
                                                <option value='8020'>8020 - Actividades de servicios de sistemas de seguridad</option>
                                                <option value='1812'>1812 - Actividades de servicios relacionados con la impresión</option>
                                                <option value='9420'>9420 - Actividades de sindicatos de empleados</option>
                                                <option value='6130'>6130 - Actividades de telecomunicación satelital</option>
                                                <option value='6110'>6110 - Actividades de telecomunicaciones alámbricas</option>
                                                <option value='6120'>6120 - Actividades de telecomunicaciones inalámbricas</option>
                                                <option value='5520'>5520 - Actividades de zonas de camping y parques para vehículos recreacionales</option>
                                                <option value='8412'>8412 - Actividades ejecutivas de la administración pública</option>
                                                <option value='7410'>7410 - Actividades especializadas de diseño</option>
                                                <option value='6492'>6492 - Actividades financieras de fondos de empleados y otras formas asociativas del sector solidario</option>
                                                <option value='6820'>6820 - Actividades inmobiliarias realizadas a cambio de una retribución o por contrata</option>
                                                <option value='6810'>6810 - Actividades inmobiliarias realizadas con bienes propios o arrendados</option>
                                                <option value='6910'>6910 - Actividades jurídicas</option>
                                                <option value='8411'>8411 - Actividades legislativas de la administración pública</option>
                                                <option value='9810'>9810 - Actividades no diferenciadas de los hogares individuales como productores de bienes para uso propio</option>
                                                <option value='9820'>9820 - Actividades no diferenciadas de los hogares individuales como productores de servicios para uso propio</option>
                                                <option value='5310'>5310 - Actividades postales nacionales</option>
                                                <option value='163'>163 - Actividades posteriores a la cosecha</option>
                                                <option value='8414'>8414 - Actividades reguladoras y facilitadoras de la actividad económica</option>
                                                <option value='9006'>9006 - Actividades teatrales</option>
                                                <option value='7500'>7500 - Actividades veterinarias</option>
                                                <option value='9102'>9102 - Actividades y funcionamiento de museos, conservación de edificios y sitios históricos</option>
                                                <option value='322'>322 - Acuicultura de agua dulce</option>
                                                <option value='321'>321 - Acuicultura marítima</option>
                                                <option value='8424'>8424 - Administración de justicia</option>
                                                <option value='6611'>6611 - Administración de mercados financieros</option>
                                                <option value='5210'>5210 - Almacenamiento y depósito</option>
                                                <option value='5512'>5512 - Alojamiento en apartahoteles</option>
                                                <option value='5513'>5513 - Alojamiento en centros vacacionales</option>
                                                <option value='5511'>5511 - Alojamiento en hoteles</option>
                                                <option value='5514'>5514 - Alojamiento rural</option>
                                                <option value='7722'>7722 - Alquiler de videos y discos</option>
                                                <option value='7721'>7721 - Alquiler y arrendamiento de equipo recreativo y deportivo</option>
                                                <option value='7729'>7729 - Alquiler y arrendamiento de otros efectos personales y enseres domésticos n.c.p.</option>
                                                <option value='7730'>7730 - Alquiler y arrendamiento de otros tipos de maquinaria, equipo y bienes tangibles n.c.p.</option>
                                                <option value='7710'>7710 - Alquiler y arrendamiento de vehículos automotores</option>
                                                <option value='7740'>7740 - Arrendamiento de propiedad intelectual y productos similares, excepto obras protegidas por derechos de autor</option>
                                                <option value='9005'>9005 - Artes plásticas y visuales</option>
                                                <option value='1610'>1610 - Aserrado, acepillado e impregnación de la madera</option>
                                                <option value='6423'>6423 - Banca de segundo piso</option>
                                                <option value='6411'>6411 - Banco Central</option>
                                                <option value='6412'>6412 - Bancos comerciales</option>
                                                <option value='6514'>6514 - Capitalización</option>
                                                <option value='3600'>3600 - Captación, tratamiento y distribución de agua</option>
                                                <option value='5621'>5621 - Catering para eventos</option>
                                                <option value='170'>170 - Caza ordinaria y mediante trampas y actividades de servicios conexas</option>
                                                <option value='3514'>3514 - Comercialización de energía eléctrica</option>
                                                <option value='4610'>4610 - Comercio al por mayor a cambio de una retribución o por contrata</option>
                                                <option value='4644'>4644 - Comercio al por mayor de aparatos y equipo de uso doméstico</option>
                                                <option value='4632'>4632 - Comercio al por mayor de bebidas y tabaco</option>
                                                <option value='4643'>4643 - Comercio al por mayor de calzado</option>
                                                <option value='4661'>4661 - Comercio al por mayor de combustibles sólidos, líquidos, gaseosos y productos conexos</option>
                                                <option value='4651'>4651 - Comercio al por mayor de computadores, equipo periférico y programas de informática</option>
                                                <option value='4665'>4665 - Comercio al por mayor de desperdicios, desechos y chatarra</option>
                                                <option value='4652'>4652 - Comercio al por mayor de equipo, partes y piezas electrónicos y de telecomunicaciones</option>
                                                <option value='4653'>4653 - Comercio al por mayor de maquinaria y equipo agropecuarios</option>
                                                <option value='4663'>4663 - Comercio al por mayor de materiales de construcción, artículos de ferretería, pinturas, productos de vidrio, equipo y materiales de fontanería y calefacción</option>
                                                <option value='4620'>4620 - Comercio al por mayor de materias primas agropecuarias; animales vivos</option>
                                                <option value='4662'>4662 - Comercio al por mayor de metales y productos metalíferos</option>
                                                <option value='4669'>4669 - Comercio al por mayor de otros productos n.c.p.</option>
                                                <option value='4659'>4659 - Comercio al por mayor de otros tipos de maquinaria y equipo n.c.p.</option>
                                                <option value='4649'>4649 - Comercio al por mayor de otros utensilios domésticos n.c.p.</option>
                                                <option value='4642'>4642 - Comercio al por mayor de prendas de vestir</option>
                                                <option value='4631'>4631 - Comercio al por mayor de productos alimenticios</option>
                                                <option value='4645'>4645 - Comercio al por mayor de productos farmacéuticos, medicinales, cosméticos y de tocador</option>
                                                <option value='4664'>4664 - Comercio al por mayor de productos químicos básicos, cauchos y plásticos en formas primarias y productos químicos de uso agropecuario</option>
                                                <option value='4641'>4641 - Comercio al por mayor de productos textiles, productos confeccionados para uso doméstico</option>
                                                <option value='4690'>4690 - Comercio al por mayor no especializado</option>
                                                <option value='4781'>4781 - Comercio al por menor de alimentos, bebidas y tabaco, en puestos de venta móviles</option>
                                                <option value='4752'>4752 - Comercio al por menor de artículos de ferretería, pinturas y productos de vidrio en establecimientos especializados</option>
                                                <option value='4775'>4775 - Comercio al por menor de artículos de segunda mano</option>
                                                <option value='4762'>4762 - Comercio al por menor de artículos deportivos, en establecimientos especializados</option>
                                                <option value='4755'>4755 - Comercio al por menor de artículos y utensilios de uso doméstico</option>
                                                <option value='4724'>4724 - Comercio al por menor de bebidas y productos del tabaco, en establecimientos especializados</option>
                                                <option value='4723'>4723 - Comercio al por menor de carnes (incluye aves de corral), productos cárnicos, pescados y productos de mar, en establecimientos especializados</option>
                                                <option value='4731'>4731 - Comercio al por menor de combustible para automotores</option>
                                                <option value='4741'>4741 - Comercio al por menor de computadores, equipos periféricos, programas de informática y equipos de telecomunicaciones en establecimientos especializados</option>
                                                <option value='4754'>4754 - Comercio al por menor de electrodomésticos y gasodomésticos de uso doméstico, muebles y equipos de iluminación</option>
                                                <option value='4742'>4742 - Comercio al por menor de equipos y aparatos de sonido y de video, en establecimientos especializados</option>
                                                <option value='4722'>4722 - Comercio al por menor de leche, productos lácteos y huevos, en establecimientos especializados</option>
                                                <option value='4761'>4761 - Comercio al por menor de libros, periódicos, materiales y artículos de papelería y escritorio, en establecimientos especializados</option>
                                                <option value='4732'>4732 - Comercio al por menor de lubricantes (aceites, grasas), aditivos y productos de limpieza para vehículos automotores</option>
                                                <option value='4769'>4769 - Comercio al por menor de otros artículos culturales y de entretenimiento n.c.p. en establecimientos especializados</option>
                                                <option value='4759'>4759 - Comercio al por menor de otros artículos domésticos en establecimientos especializados</option>
                                                <option value='4729'>4729 - Comercio al por menor de otros productos alimenticios n.c.p., en establecimientos especializados</option>
                                                <option value='4789'>4789 - Comercio al por menor de otros productos en puestos de venta móviles</option>
                                                <option value='4774'>4774 - Comercio al por menor de otros productos nuevos en establecimientos especializados</option>
                                                <option value='4771'>4771 - Comercio al por menor de prendas de vestir y sus accesorios (incluye artículos de piel) en establecimientos especializados</option>
                                                <option value='4721'>4721 - Comercio al por menor de productos agrícolas para el consumo en establecimientos especializados</option>
                                                <option value='4773'>4773 - Comercio al por menor de productos farmacéuticos y medicinales, cosméticos y artículos de tocador en establecimientos especializados</option>
                                                <option value='4751'>4751 - Comercio al por menor de productos textiles en establecimientos especializados</option>
                                                <option value='4782'>4782 - Comercio al por menor de productos textiles, prendas de vestir y calzado, en puestos de venta móviles</option>
                                                <option value='4753'>4753 - Comercio al por menor de tapices, alfombras y cubrimientos para paredes y pisos en establecimientos especializados</option>
                                                <option value='4772'>4772 - Comercio al por menor de todo tipo de calzado y artículos de cuero y sucedáneos del cuero en establecimientos especializados.</option>
                                                <option value='4711'>4711 - Comercio al por menor en establecimientos no especializados con surtido compuesto principalmente por alimentos, bebidas o tabaco</option>
                                                <option value='4719'>4719 - Comercio al por menor en establecimientos no especializados, con surtido compuesto principalmente por productos diferentes de alimentos (víveres en general), bebidas y tabaco</option>
                                                <option value='4792'>4792 - Comercio al por menor realizado a través de casas de venta o por correo</option>
                                                <option value='4791'>4791 - Comercio al por menor realizado a través de Internet</option>
                                                <option value='4541'>4541 - Comercio de motocicletas y de sus partes, piezas y accesorios</option>
                                                <option value='4530'>4530 - Comercio de partes, piezas (autopartes) y accesorios (lujos) para vehículos automotores</option>
                                                <option value='4511'>4511 - Comercio de vehículos automotores nuevos</option>
                                                <option value='4512'>4512 - Comercio de vehículos automotores usados</option>
                                                <option value='1392'>1392 - Confección de artículos con materiales textiles, excepto prendas de vestir</option>
                                                <option value='1410'>1410 - Confección de prendas de vestir, excepto prendas de piel</option>
                                                <option value='3011'>3011 - Construcción de barcos y de estructuras flotantes</option>
                                                <option value='4210'>4210 - Construcción de carreteras y vías de ferrocarril</option>
                                                <option value='4112'>4112 - Construcción de edificios no residenciales</option>
                                                <option value='4111'>4111 - Construcción de edificios residenciales</option>
                                                <option value='3012'>3012 - Construcción de embarcaciones de recreo y deporte</option>
                                                <option value='4290'>4290 - Construcción de otras obras de ingeniería civil</option>
                                                <option value='4220'>4220 - Construcción de proyectos de servicio público</option>
                                                <option value='6612'>6612 - Corretaje de valores y de contratos de productos básicos</option>
                                                <option value='2396'>2396 - Corte, tallado y acabado de la piedra</option>
                                                <option value='9004'>9004 - Creación audiovisual</option>
                                                <option value='9001'>9001 - Creación literaria</option>
                                                <option value='9002'>9002 - Creación musical</option>
                                                <option value='9003'>9003 - Creación teatral</option>
                                                <option value='145'>145 - Cría de aves de corral</option>
                                                <option value='142'>142 - Cría de caballos y otros equinos</option>
                                                <option value='141'>141 - Cría de ganado bovino y bufalino</option>
                                                <option value='144'>144 - Cría de ganado porcino</option>
                                                <option value='149'>149 - Cría de otros animales n.c.p.</option>
                                                <option value='143'>143 - Cría de ovejas y cabras</option>
                                                <option value='112'>112 - Cultivo de arroz</option>
                                                <option value='123'>123 - Cultivo de café</option>
                                                <option value='124'>124 - Cultivo de caña de azúcar</option>
                                                <option value='111'>111 - Cultivo de cereales (excepto arroz), legumbres y semillas oleaginosas</option>
                                                <option value='128'>128 - Cultivo de especias y de plantas aromáticas y medicinales</option>
                                                <option value='125'>125 - Cultivo de flor de corte</option>
                                                <option value='121'>121 - Cultivo de frutas tropicales y subtropicales</option>
                                                <option value='113'>113 - Cultivo de hortalizas, raíces y tubérculos</option>
                                                <option value='126'>126 - Cultivo de palma para aceite (palma africana) y otros frutos oleaginosos</option>
                                                <option value='127'>127 - Cultivo de plantas con las que se preparan bebidas</option>
                                                <option value='115'>115 - Cultivo de plantas textiles</option>
                                                <option value='122'>122 - Cultivo de plátano y banano</option>
                                                <option value='114'>114 - Cultivo de tabaco</option>
                                                <option value='1511'>1511 - Curtido y recurtido de cueros; recurtido y teñido de pieles</option>
                                                <option value='4311'>4311 - Demolición</option>
                                                <option value='1062'>1062 - Descafeinado, tostión y molienda del café</option>
                                                <option value='1101'>1101 - Destilación, rectificación y mezcla de bebidas alcohólicas</option>
                                                <option value='3513'>3513 - Distribución de energía eléctrica</option>
                                                <option value='5812'>5812 - Edición de directorios y listas de correo</option>
                                                <option value='5811'>5811 - Edición de libros</option>
                                                <option value='5813'>5813 - Edición de periódicos, revistas y otras publicaciones periódicas</option>
                                                <option value='5820'>5820 - Edición de programas de informática (software)</option>
                                                <option value='8513'>8513 - Educación básica primaria</option>
                                                <option value='8521'>8521 - Educación básica secundaria</option>
                                                <option value='8543'>8543 - Educación de instituciones universitarias o de escuelas tecnológicas</option>
                                                <option value='8511'>8511 - Educación de la primera infancia</option>
                                                <option value='8544'>8544 - Educación de universidades</option>
                                                <option value='8522'>8522 - Educación media académica</option>
                                                <option value='8523'>8523 - Educación media técnica y de formación laboral</option>
                                                <option value='8512'>8512 - Educación preescolar</option>
                                                <option value='8541'>8541 - Educación técnica profesional</option>
                                                <option value='8542'>8542 - Educación tecnológica</option>
                                                <option value='1030'>1030 - Elaboración de aceites y grasas de origen vegetal y animal</option>
                                                <option value='1090'>1090 - Elaboración de alimentos preparados para animales</option>
                                                <option value='1052'>1052 - Elaboración de almidones y productos derivados del almidón</option>
                                                <option value='1102'>1102 - Elaboración de bebidas fermentadas no destiladas</option>
                                                <option value='1104'>1104 - Elaboración de bebidas no alcohólicas, producción de aguas minerales y de otras aguas embotelladas</option>
                                                <option value='1082'>1082 - Elaboración de cacao, chocolate y productos de confitería</option>
                                                <option value='1084'>1084 - Elaboración de comidas y platos preparados</option>
                                                <option value='1083'>1083 - Elaboración de macarrones, fideos, alcuzcuz y productos farináceos similares</option>
                                                <option value='1089'>1089 - Elaboración de otros productos alimenticios n.c.p.</option>
                                                <option value='1072'>1072 - Elaboración de panela</option>
                                                <option value='1051'>1051 - Elaboración de productos de molinería</option>
                                                <option value='1081'>1081 - Elaboración de productos de panadería</option>
                                                <option value='1200'>1200 - Elaboración de productos de tabaco</option>
                                                <option value='1040'>1040 - Elaboración de productos lácteos</option>
                                                <option value='1071'>1071 - Elaboración y refinación de azúcar</option>
                                                <option value='7120'>7120 - Ensayos y análisis técnicos</option>
                                                <option value='8553'>8553 - Enseñanza cultural</option>
                                                <option value='8552'>8552 - Enseñanza deportiva y recreativa</option>
                                                <option value='8530'>8530 - Establecimientos que combinan diferentes niveles de educación</option>
                                                <option value='7320'>7320 - Estudios de mercado y realización de encuestas de opinión pública</option>
                                                <option value='3700'>3700 - Evacuación y tratamiento de aguas residuales</option>
                                                <option value='6629'>6629 - Evaluación de riesgos y daños, y otras actividades de servicios auxiliares</option>
                                                <option value='5611'>5611 - Expendio a la mesa de comidas preparadas</option>
                                                <option value='5630'>5630 - Expendio de bebidas alcohólicas para el consumo dentro del establecimiento</option>
                                                <option value='5613'>5613 - Expendio de comidas preparadas en cafeterías</option>
                                                <option value='5612'>5612 - Expendio por autoservicio de comidas preparadas</option>
                                                <option value='150'>150 - Explotación mixta (agrícola y pecuaria)</option>
                                                <option value='812'>812 - Extracción de arcillas de uso industrial, caliza, caolín y bentonitas</option>
                                                <option value='520'>520 - Extracción de carbón lignito</option>
                                                <option value='820'>820 - Extracción de esmeraldas, piedras preciosas y semipreciosas</option>
                                                <option value='620'>620 - Extracción de gas natural</option>
                                                <option value='892'>892 - Extracción de halita (sal)</option>
                                                <option value='510'>510 - Extracción de hulla (carbón de piedra)</option>
                                                <option value='220'>220 - Extracción de madera</option>
                                                <option value='710'>710 - Extracción de minerales de hierro</option>
                                                <option value='723'>723 - Extracción de minerales de níquel</option>
                                                <option value='721'>721 - Extracción de minerales de uranio y de torio</option>
                                                <option value='891'>891 - Extracción de minerales para la fabricación de abonos y productos químicos</option>
                                                <option value='722'>722 - Extracción de oro y otros metales preciosos</option>
                                                <option value='729'>729 - Extracción de otros minerales metalíferos no ferrosos n.c.p.</option>
                                                <option value='899'>899 - Extracción de otros minerales no metálicos n.c.p.</option>
                                                <option value='610'>610 - Extracción de petróleo crudo</option>
                                                <option value='811'>811 - Extracción de piedra, arena, arcillas comunes, yeso y anhidrita</option>
                                                <option value='2012'>2012 - Fabricación de abonos y compuestos inorgánicos nitrogenados</option>
                                                <option value='3030'>3030 - Fabricación de aeronaves, naves espaciales y de maquinaria conexa</option>
                                                <option value='2712'>2712 - Fabricación de aparatos de distribución y control de la energía eléctrica</option>
                                                <option value='2750'>2750 - Fabricación de aparatos de uso doméstico</option>
                                                <option value='2640'>2640 - Fabricación de aparatos electrónicos de consumo</option>
                                                <option value='2520'>2520 - Fabricación de armas y municiones</option>
                                                <option value='2593'>2593 - Fabricación de artículos de cuchillería, herramientas de mano y artículos de ferretería</option>
                                                <option value='2395'>2395 - Fabricación de artículos de hormigón, cemento y yeso</option>
                                                <option value='1420'>1420 - Fabricación de artículos de piel</option>
                                                <option value='2229'>2229 - Fabricación de artículos de plástico n.c.p.</option>
                                                <option value='1430'>1430 - Fabricación de artículos de punto y ganchillo</option>
                                                <option value='1512'>1512 - Fabricación de artículos de viaje, bolsos de mano y artículos similares elaborados en cuero, y fabricación de artículos de talabartería y guarnicionería</option>
                                                <option value='1513'>1513 - Fabricación de artículos de viaje, bolsos de mano y artículos similares; artículos de talabartería y guarnicionería elaborados en otros materiales</option>
                                                <option value='3230'>3230 - Fabricación de artículos y equipo para la práctica del deporte</option>
                                                <option value='3092'>3092 - Fabricación de bicicletas y de sillas de ruedas para personas con discapacidad</option>
                                                <option value='1521'>1521 - Fabricación de calzado de cuero y piel, con cualquier tipo de suela</option>
                                                <option value='2920'>2920 - Fabricación de carrocerías para vehículos automotores; fabricación de remolques y semirremolques</option>
                                                <option value='2014'>2014 - Fabricación de caucho sintético en formas primarias</option>
                                                <option value='2394'>2394 - Fabricación de cemento, cal y yeso</option>
                                                <option value='2814'>2814 - Fabricación de cojinetes, engranajes, trenes de engranajes y piezas de transmisión</option>
                                                <option value='3120'>3120 - Fabricación de colchones y somieres</option>
                                                <option value='2610'>2610 - Fabricación de componentes y tableros electrónicos</option>
                                                <option value='2620'>2620 - Fabricación de computadoras y de equipo periférico</option>
                                                <option value='1394'>1394 - Fabricación de cuerdas, cordeles, cables, bramantes y redes</option>
                                                <option value='2732'>2732 - Fabricación de dispositivos de cableado</option>
                                                <option value='2816'>2816 - Fabricación de equipo de elevación y manipulación</option>
                                                <option value='2660'>2660 - Fabricación de equipo de irradiación y equipo electrónico de uso médico y terapéutico</option>
                                                <option value='2651'>2651 - Fabricación de equipo de medición, prueba, navegación y control</option>
                                                <option value='2630'>2630 - Fabricación de equipos de comunicación</option>
                                                <option value='2812'>2812 - Fabricación de equipos de potencia hidráulica y neumática</option>
                                                <option value='2740'>2740 - Fabricación de equipos eléctricos de iluminación</option>
                                                <option value='2030'>2030 - Fabricación de fibras sintéticas y artificiales</option>
                                                <option value='2219'>2219 - Fabricación de formas básicas de caucho y otros productos de caucho n.c.p.</option>
                                                <option value='2221'>2221 - Fabricación de formas básicas de plástico</option>
                                                <option value='2513'>2513 - Fabricación de generadores de vapor, excepto calderas de agua caliente para calefacción central</option>
                                                <option value='2818'>2818 - Fabricación de herramientas manuales con motor</option>
                                                <option value='2731'>2731 - Fabricación de hilos y cables eléctricos y de fibra óptica</option>
                                                <option value='1620'>1620 - Fabricación de hojas de madera para enchapado; fabricación de tableros contrachapados, tableros laminados, tableros de partículas y otros tableros y paneles</option>
                                                <option value='2815'>2815 - Fabricación de hornos, hogares y quemadores industriales</option>
                                                <option value='3220'>3220 - Fabricación de instrumentos musicales</option>
                                                <option value='2670'>2670 - Fabricación de instrumentos ópticos y equipo fotográfico</option>
                                                <option value='3250'>3250 - Fabricación de instrumentos, aparatos y materiales médicos y odontológicos (incluido mobiliario)</option>
                                                <option value='2023'>2023 - Fabricación de jabones y detergentes, preparados para limpiar y pulir; perfumes y preparados de tocador</option>
                                                <option value='3210'>3210 - Fabricación de joyas, bisutería y artículos conexos</option>
                                                <option value='3240'>3240 - Fabricación de juegos, juguetes y rompecabezas</option>
                                                <option value='2211'>2211 - Fabricación de llantas y neumáticos de caucho</option>
                                                <option value='3020'>3020 - Fabricación de locomotoras y de material rodante para ferrocarriles</option>
                                                <option value='2821'>2821 - Fabricación de maquinaria agropecuaria y forestal</option>
                                                <option value='2824'>2824 - Fabricación de maquinaria para explotación de minas y canteras y para obras de construcción</option>
                                                <option value='2825'>2825 - Fabricación de maquinaria para la elaboración de alimentos, bebidas y tabaco</option>
                                                <option value='2826'>2826 - Fabricación de maquinaria para la elaboración de productos textiles, prendas de vestir y cueros</option>
                                                <option value='2823'>2823 - Fabricación de maquinaria para la metalurgia</option>
                                                <option value='2817'>2817 - Fabricación de maquinaria y equipo de oficina (excepto computadoras y equipo periférico)</option>
                                                <option value='2822'>2822 - Fabricación de máquinas formadoras de metal y de máquinas herramienta</option>
                                                <option value='2392'>2392 - Fabricación de materiales de arcilla para la construcción</option>
                                                <option value='2680'>2680 - Fabricación de medios magnéticos y ópticos para almacenamiento de datos</option>
                                                <option value='3091'>3091 - Fabricación de motocicletas</option>
                                                <option value='2711'>2711 - Fabricación de motores, generadores y transformadores eléctricos</option>
                                                <option value='2811'>2811 - Fabricación de motores, turbinas, y partes para motores de combustión interna</option>
                                                <option value='3110'>3110 - Fabricación de muebles</option>
                                                <option value='2813'>2813 - Fabricación de otras bombas, compresores, grifos y válvulas</option>
                                                <option value='1709'>1709 - Fabricación de otros artículos de papel y cartón</option>
                                                <option value='1399'>1399 - Fabricación de otros artículos textiles n.c.p.</option>
                                                <option value='2393'>2393 - Fabricación de otros productos de cerámica y porcelana</option>
                                                <option value='1690'>1690 - Fabricación de otros productos de madera; fabricación de artículos de corcho, cestería y espartería</option>
                                                <option value='2599'>2599 - Fabricación de otros productos elaborados de metal n.c.p.</option>
                                                <option value='2399'>2399 - Fabricación de otros productos minerales no metálicos n.c.p.</option>
                                                <option value='2029'>2029 - Fabricación de otros productos químicos n.c.p.</option>
                                                <option value='1522'>1522 - Fabricación de otros tipos de calzado, excepto calzado de cuero y piel</option>
                                                <option value='3099'>3099 - Fabricación de otros tipos de equipo de transporte n.c.p.</option>
                                                <option value='2790'>2790 - Fabricación de otros tipos de equipo eléctrico n.c.p.</option>
                                                <option value='2829'>2829 - Fabricación de otros tipos de maquinaria y equipo de uso especial n.c.p.</option>
                                                <option value='2819'>2819 - Fabricación de otros tipos de maquinaria y equipo de uso general n.c.p.</option>
                                                <option value='1702'>1702 - Fabricación de papel y cartón ondulado (corrugado); fabricación de envases, empaques y de embalajes de papel y cartón.</option>
                                                <option value='1523'>1523 - Fabricación de partes del calzado</option>
                                                <option value='1630'>1630 - Fabricación de partes y piezas de madera, de carpintería y ebanistería para la construcción</option>
                                                <option value='2930'>2930 - Fabricación de partes, piezas (autopartes) y accesorios (lujos) para vehículos automotores</option>
                                                <option value='2720'>2720 - Fabricación de pilas, baterías y acumuladores eléctricos</option>
                                                <option value='2022'>2022 - Fabricación de pinturas, barnices y revestimientos similares, tintas para impresión y masillas</option>
                                                <option value='2021'>2021 - Fabricación de plaguicidas y otros productos químicos de uso agropecuario</option>
                                                <option value='2013'>2013 - Fabricación de plásticos en formas primarias</option>
                                                <option value='1910'>1910 - Fabricación de productos de hornos de coque</option>
                                                <option value='1921'>1921 - Fabricación de productos de la refinación del petróleo</option>
                                                <option value='2100'>2100 - Fabricación de productos farmacéuticos, sustancias químicas medicinales y productos botánicos de uso farmacéutico</option>
                                                <option value='2511'>2511 - Fabricación de productos metálicos para uso estructural</option>
                                                <option value='2391'>2391 - Fabricación de productos refractarios</option>
                                                <option value='1701'>1701 - Fabricación de pulpas (pastas) celulósicas; papel y cartón</option>
                                                <option value='1640'>1640 - Fabricación de recipientes de madera</option>
                                                <option value='2652'>2652 - Fabricación de relojes</option>
                                                <option value='2011'>2011 - Fabricación de sustancias y productos químicos básicos</option>
                                                <option value='2512'>2512 - Fabricación de tanques, depósitos y recipientes de metal, excepto los utilizados para el envase o transporte de mercancías</option>
                                                <option value='1393'>1393 - Fabricación de tapetes y alfombras para pisos</option>
                                                <option value='1391'>1391 - Fabricación de tejidos de punto y ganchillo</option>
                                                <option value='2910'>2910 - Fabricación de vehículos automotores y sus motores</option>
                                                <option value='3040'>3040 - Fabricación de vehículos militares de combate</option>
                                                <option value='2310'>2310 - Fabricación de vidrio y productos de vidrio</option>
                                                <option value='6431'>6431 - Fideicomisos, fondos y entidades financieras similares</option>
                                                <option value='6432'>6432 - Fondos de cesantías</option>
                                                <option value='2591'>2591 - Forja, prensado, estampado y laminado de metal; pulvimetalurgia</option>
                                                <option value='8551'>8551 - Formación académica no formal</option>
                                                <option value='8219'>8219 - Fotocopiado, preparación de documentos y otras actividades especializadas de apoyo a oficina</option>
                                                <option value='2431'>2431 - Fundición de hierro y de acero</option>
                                                <option value='2432'>2432 - Fundición de metales no ferrosos</option>
                                                <option value='3511'>3511 - Generación de energía eléctrica</option>
                                                <option value='9311'>9311 - Gestión de instalaciones deportivas</option>
                                                <option value='2410'>2410 - Industrias básicas de hierro y de acero</option>
                                                <option value='2421'>2421 - Industrias básicas de metales preciosos</option>
                                                <option value='2429'>2429 - Industrias básicas de otros metales no ferrosos</option>
                                                <option value='3320'>3320 - Instalación especializada de maquinaria y equipo industrial</option>
                                                <option value='4322'>4322 - Instalaciones de fontanería, calefacción y aire acondicionado</option>
                                                <option value='4321'>4321 - Instalaciones eléctricas</option>
                                                <option value='6495'>6495 - Instituciones especiales oficiales</option>
                                                <option value='7210'>7210 - Investigaciones y desarrollo experimental en el campo de las ciencias naturales y la ingeniería</option>
                                                <option value='7220'>7220 - Investigaciones y desarrollo experimental en el campo de las ciencias sociales y las humanidades</option>
                                                <option value='9601'>9601 - Lavado y limpieza, incluso la limpieza en seco, de productos textiles y de piel</option>
                                                <option value='6491'>6491 - Leasing financiero (arrendamiento financiero)</option>
                                                <option value='8121'>8121 - Limpieza general interior de edificios</option>
                                                <option value='5224'>5224 - Manipulación de carga</option>
                                                <option value='9521'>9521 - Mantenimiento y reparación de aparatos electrónicos de consumo</option>
                                                <option value='9522'>9522 - Mantenimiento y reparación de aparatos y equipos domésticos y de jardinería</option>
                                                <option value='9511'>9511 - Mantenimiento y reparación de computadores y de equipo periférico</option>
                                                <option value='9512'>9512 - Mantenimiento y reparación de equipos de comunicación</option>
                                                <option value='4542'>4542 - Mantenimiento y reparación de motocicletas y de sus partes y piezas</option>
                                                <option value='9529'>9529 - Mantenimiento y reparación de otros efectos personales y enseres domésticos</option>
                                                <option value='3319'>3319 - Mantenimiento y reparación de otros tipos de equipos y sus componentes n.c.p.</option>
                                                <option value='4520'>4520 - Mantenimiento y reparación de vehículos automotores</option>
                                                <option value='3315'>3315 - Mantenimiento y reparación especializado de equipo de transporte, excepto los vehículos automotores, motocicletas y bicicletas</option>
                                                <option value='3314'>3314 - Mantenimiento y reparación especializado de equipo eléctrico</option>
                                                <option value='3313'>3313 - Mantenimiento y reparación especializado de equipo electrónico y óptico</option>
                                                <option value='3312'>3312 - Mantenimiento y reparación especializado de maquinaria y equipo</option>
                                                <option value='3311'>3311 - Mantenimiento y reparación especializado de productos elaborados en metal</option>
                                                <option value='8423'>8423 - Orden público y actividades de seguridad</option>
                                                <option value='8230'>8230 - Organización de convenciones y eventos comerciales</option>
                                                <option value='6619'>6619 - Otras actividades auxiliares de las actividades de servicios financieros n.c.p.</option>
                                                <option value='5229'>5229 - Otras actividades complementarias al transporte</option>
                                                <option value='8890'>8890 - Otras actividades de asistencia social sin alojamiento</option>
                                                <option value='8699'>8699 - Otras actividades de atención de la salud humana</option>
                                                <option value='8790'>8790 - Otras actividades de atención en instituciones con alojamiento</option>
                                                <option value='6494'>6494 - Otras actividades de distribución de fondos</option>
                                                <option value='9008'>9008 - Otras actividades de espectáculos en vivo</option>
                                                <option value='8129'>8129 - Otras actividades de limpieza de edificios e instalaciones industriales</option>
                                                <option value='8299'>8299 - Otras actividades de servicio de apoyo a las empresas n.c.p.</option>
                                                <option value='6399'>6399 - Otras actividades de servicio de información n.c.p.</option>
                                                <option value='6499'>6499 - Otras actividades de servicio financiero, excepto las de seguros y pensiones n.c.p.</option>
                                                <option value='9609'>9609 - Otras actividades de servicios personales n.c.p.</option>
                                                <option value='7830'>7830 - Otras actividades de suministro de recurso humano</option>
                                                <option value='6209'>6209 - Otras actividades de tecnologías de información y actividades de servicios informáticos</option>
                                                <option value='6190'>6190 - Otras actividades de telecomunicaciones</option>
                                                <option value='9319'>9319 - Otras actividades deportivas</option>
                                                <option value='4390'>4390 - Otras actividades especializadas para la construcción de edificios y obras de ingeniería civil</option>
                                                <option value='7490'>7490 - Otras actividades profesionales, científicas y técnicas n.c.p.</option>
                                                <option value='9329'>9329 - Otras actividades recreativas y de esparcimiento n.c.p.</option>
                                                <option value='6613'>6613 - Otras actividades relacionadas con el mercado de valores</option>
                                                <option value='3290'>3290 - Otras industrias manufactureras n.c.p.</option>
                                                <option value='4329'>4329 - Otras instalaciones especializadas</option>
                                                <option value='129'>129 - Otros cultivos permanentes n.c.p.</option>
                                                <option value='119'>119 - Otros cultivos transitorios n.c.p.</option>
                                                <option value='1063'>1063 - Otros derivados del café</option>
                                                <option value='7990'>7990 - Otros servicios de reserva y actividades relacionadas</option>
                                                <option value='5590'>5590 - Otros tipos de alojamiento n.c.p.</option>
                                                <option value='5519'>5519 - Otros tipos de alojamientos para visitantes</option>
                                                <option value='4799'>4799 - Otros tipos de comercio al por menor no realizado en establecimientos, puestos de venta o mercados.</option>
                                                <option value='8559'>8559 - Otros tipos de educación n.c.p.</option>
                                                <option value='5619'>5619 - Otros tipos de expendio de comidas preparadas n.c.p.</option>
                                                <option value='5819'>5819 - Otros trabajos de edición</option>
                                                <option value='9602'>9602 - Peluquería y otros tratamientos de belleza</option>
                                                <option value='312'>312 - Pesca de agua dulce</option>
                                                <option value='311'>311 - Pesca marítima</option>
                                                <option value='9603'>9603 - Pompas fúnebres y actividades relacionadas</option>
                                                <option value='6312'>6312 - Portales web</option>
                                                <option value='4312'>4312 - Preparación del terreno</option>
                                                <option value='1311'>1311 - Preparación e hilatura de fibras textiles</option>
                                                <option value='6311'>6311 - Procesamiento de datos, alojamiento (hosting) y actividades relacionadas</option>
                                                <option value='1011'>1011 - Procesamiento y conservación de carne y productos cárnicos</option>
                                                <option value='1020'>1020 - Procesamiento y conservación de frutas, legumbres, hortalizas y tubérculos</option>
                                                <option value='1012'>1012 - Procesamiento y conservación de pescados, crustáceos y moluscos</option>
                                                <option value='1820'>1820 - Producción de copias a partir de grabaciones originales</option>
                                                <option value='3520'>3520 - Producción de gas; distribución de combustibles gaseosos por tuberías</option>
                                                <option value='1103'>1103 - Producción de malta, elaboración de cervezas y otras bebidas malteadas</option>
                                                <option value='130'>130 - Propagación de plantas (actividades de los viveros, excepto viveros forestales)</option>
                                                <option value='7310'>7310 - Publicidad</option>
                                                <option value='6513'>6513 - Reaseguros</option>
                                                <option value='3811'>3811 - Recolección de desechos no peligrosos</option>
                                                <option value='3812'>3812 - Recolección de desechos peligrosos</option>
                                                <option value='230'>230 - Recolección de productos forestales diferentes a la madera</option>
                                                <option value='3830'>3830 - Recuperación de materiales</option>
                                                <option value='2212'>2212 - Reencauche de llantas usadas</option>
                                                <option value='6532'>6532 - Régimen de ahorro individual (RAI)</option>
                                                <option value='6531'>6531 - Régimen de prima media con prestación definida (RPM)</option>
                                                <option value='8413'>8413 - Regulación de las actividades de organismos que prestan servicios de salud, educativos, culturales y otros servicios sociales, excepto servicios de seguridad social</option>
                                                <option value='8421'>8421 - Relaciones exteriores</option>
                                                <option value='9523'>9523 - Reparación de calzado y artículos de cuero</option>
                                                <option value='9524'>9524 - Reparación de muebles y accesorios para el hogar</option>
                                                <option value='6512'>6512 - Seguros de vida</option>
                                                <option value='6511'>6511 - Seguros generales</option>
                                                <option value='5530'>5530 - Servicio por horas</option>
                                                <option value='240'>240 - Servicios de apoyo a la silvicultura</option>
                                                <option value='6522'>6522 - Servicios de seguros sociales de riesgos profesionales</option>
                                                <option value='6521'>6521 - Servicios de seguros sociales de salud</option>
                                                <option value='210'>210 - Silvicultura y otras actividades forestales</option>
                                                <option value='3530'>3530 - Suministro de vapor y aire acondicionado</option>
                                                <option value='1312'>1312 - Tejeduría de productos textiles</option>
                                                <option value='4330'>4330 - Terminación y acabado de edificios y obras de ingeniería civil</option>
                                                <option value='3512'>3512 - Transmisión de energía eléctrica</option>
                                                <option value='5122'>5122 - Transporte aéreo internacional de carga</option>
                                                <option value='5112'>5112 - Transporte aéreo internacional de pasajeros</option>
                                                <option value='5121'>5121 - Transporte aéreo nacional de carga</option>
                                                <option value='5111'>5111 - Transporte aéreo nacional de pasajeros</option>
                                                <option value='5012'>5012 - Transporte de carga marítimo y de cabotaje</option>
                                                <option value='4923'>4923 - Transporte de carga por carretera</option>
                                                <option value='4921'>4921 - Transporte de pasajeros</option>
                                                <option value='5011'>5011 - Transporte de pasajeros marítimo y de cabotaje</option>
                                                <option value='4912'>4912 - Transporte férreo de carga</option>
                                                <option value='4911'>4911 - Transporte férreo de pasajeros</option>
                                                <option value='5022'>5022 - Transporte fluvial de carga</option>
                                                <option value='5021'>5021 - Transporte fluvial de pasajeros</option>
                                                <option value='4922'>4922 - Transporte mixto</option>
                                                <option value='4930'>4930 - Transporte por tuberías</option>
                                                <option value='164'>164 - Tratamiento de semillas para propagación</option>
                                                <option value='3821'>3821 - Tratamiento y disposición de desechos no peligrosos</option>
                                                <option value='3822'>3822 - Tratamiento y disposición de desechos peligrosos</option>
                                                <option value='2592'>2592 - Tratamiento y revestimiento de metales; mecanizado</option>
                                                <option value='1061'>1061 - Trilla de café</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br><!--  SEPARADOR VISUAL -->
                                <div class="input-group">
                                    <div class="form-group p-2 col-12 text-center">
                                        <h5>Personas de Contacto</h5><br>
                                        <table class="p-2 table table-hover">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Nombre contacto</th>
                                                    <th scope="col">Teléfono contacto</th>
                                                    <th scope="col">Correo contacto</th>
                                                    <th scope="col">Cargo contacto</th>
                                                    <th scope="col">
                                                        <button type="button" name="agregar_2"
                                                            onclick="agregarFilaContactos(this.id)"
                                                            class="btn btn-outline-success"> Agregar
                                                            <i class="fas fa-plus fa-beat fa-sm py-1"></i>
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabla_contactos">
                                                <div id="fila_0_contactos">
                                                    <tr class="align-middle">
                                                        <th scope="col">
                                                            <input type="text" name="nombres_adicionales[]" id="nombres_adicional[1]" class="form-control form-control-sm" placeholder="nombre" required>
                                                        </th>
                                                        <th scope="col">
                                                            <input type="tel" name="telefonos_adicionales[]" id="telefonos_adicional[1]" class="form-control form-control-sm" placeholder="telefono" required>
                                                        </th>
                                                        <th scope="col">
                                                            <input type="email" name="correos_adicionales[]" id="correos_adicional[1]" class="form-control form-control-sm" placeholder="correo" required>
                                                        </th>
                                                        <th scope="col">
                                                            <input type="text" name="cargos_adicionales[]" id="cargos_adicional[1]" class="form-control form-control-sm" placeholder='cargo' required>
                                                        </th>
                                                        <th></th>
                                                    </tr>
                                                </div>
                                                <tr class="align-middle" id="tabla_contactos_fila_1">
                                                </tr>
                                            </tbody>
                                        </table>
                                        <script type="text/javascript">
                                            function agregarFilaContactos(id) {
                                                var tabla = document.getElementById('tabla_contactos');
                                                var fila = tabla.insertRow();
                                                fila.setAttribute('id', 'tabla_contactos_fila_' + tabla.rows.length);
                                                //agregando los campos al row
                                                var celda1 = fila.insertCell(0);
                                                var celda2 = fila.insertCell(1);
                                                var celda3 = fila.insertCell(2);
                                                var celda4 = fila.insertCell(3);
                                                var celda5 = fila.insertCell(4);
                                                //crear el input para nombre del contacto
                                                var nombrefield = document.createElement("INPUT");
                                                nombrefield.setAttribute("type", "text");
                                                nombrefield.className += ' form-control form-control-sm';
                                                nombrefield.id = 'nombres[' + tabla.rows.length + ']';
                                                nombrefield.name = 'nombres_adicionales[]';
                                                nombrefield.placeholder = 'nombre';
                                                nombrefield.setAttribute("required", "true");
                                                celda1.appendChild(nombrefield);
                                                //crear el input para telefono del contacto
                                                var telfield = document.createElement("INPUT");
                                                telfield.setAttribute("type", "tel");
                                                telfield.className += ' form-control form-control-sm';
                                                telfield.id = 'telefonos[' + tabla.rows.length + ']';
                                                telfield.name = 'telefonos_adicionales[]';
                                                telfield.placeholder = 'telefono';
                                                telfield.setAttribute("required", "true");
                                                celda2.appendChild(telfield);
                                                //crear el input para correo del contacto
                                                var emailfield = document.createElement("INPUT");
                                                emailfield.setAttribute("type", "email");
                                                emailfield.className += ' form-control form-control-sm';
                                                emailfield.id = 'correos[' + tabla.rows.length + ']';
                                                emailfield.name = 'correos_adicionales[]';
                                                emailfield.placeholder = 'correo';
                                                emailfield.setAttribute("required", "true");
                                                celda3.appendChild(emailfield);
                                                //crear el select de cargo del contacto
                                                var cargofield = document.createElement("INPUT");
                                                cargofield.setAttribute("type", "text");
                                                cargofield.className += ' form-control form-control-sm';
                                                cargofield.id = 'cargos[' + tabla.rows.length + ']';
                                                cargofield.name = 'cargos_adicionales[]';
                                                cargofield.placeholder = 'cargo';
                                                cargofield.setAttribute("required", "true");
                                                celda4.appendChild(cargofield);
                                                //crear el boton eliminar
                                                var btnEliminar = document.createElement("button");
                                                btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                                btnEliminar.className = "btn btn-outline-danger";
                                                btnEliminar.setAttribute("type", "button");

                                                btnEliminar.addEventListener('click', function() {
                                                    this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode);
                                                    //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.
                                                });
                                                celda5.appendChild(btnEliminar);
                                            }
                                        </script>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-center col-offspan-3">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-light btn-warning btn-outline-warning"
                                            id="guardar_I"> <strong> Guardar Avance </strong>
                                        </button>
                                        <!-- <pre id="result_1"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                    <script type="text/javascript">
                        //Se obtienen los inputs y los selects del form informacion_general para poner por default sus valores desde lo que se cargó de la base de datos:  
                        var form_informacion_general = document.getElementById('informacion_general');

                        var nit = document.getElementById("nit");
                        var razon_social = document.getElementById("razon_social");
                        var dv = document.getElementById("dv");
                        var tipo_contraparte = document.getElementById("tipo_contraparte");
                        var telefono = document.getElementById("telefono_corp");
                        var celular = document.getElementById("celular_corp");
                        var revisor_fiscal = document.getElementById("revisor_fiscal");
                        var tipo_empresa = document.getElementById("select_tipo_empresa");
                        var otro_tipo_empresa = document.getElementById("otro_tipo_empresa");
                        var actividad_economica = document.getElementById("select_actividad");
                        var div_otro_tipo_empresa = document.getElementById('form_group_otra_empresa');

                        var nombre_revisor_fiscal;
                        var documento_revisor_fiscal;
                        var tipo_id_revisor_fiscal;

                        //Renovacion e la sección 1:
                        var seccion_1_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;
                        //Autocompletado de la sección 1:
                        var seccion_1_completada = <?php echo $array_secciones['FORMCOMPLET_1']; ?>;
                        if (seccion_1_completada == '1') {
                            var tabla = document.getElementById('tabla_contactos');
                            tabla.deleteRow(0);
                            //fecha_diligenciamiento.value='<?php //echo $array_seccion_1['FORMFECDIL']; 
                                                            ?>';
                            nit.value = <?php echo $array_seccion_1['FORMNITEMP']; ?>;
                            dv.value = <?php echo $array_seccion_1['FORMNITDV']; ?>;
                            razon_social.value = '<?php echo $array_seccion_1['FORMRAZSOC']; ?>';
                            tipo_contraparte.innerHTML = "";
                            tipo_contraparte.innerHTML = '<option selected value ="<?php echo $array_seccion_1['FORMTIPCONT']; ?>" > <?php echo devolverTipoContraparte($array_seccion_1['FORMTIPCONT']); ?></option>';
                            telefono.value = '<?php echo $array_seccion_1['FORMTELCOR']; ?>';
                            celular.value = '<?php echo $array_seccion_1['FORMCELCOR']; ?>';
                            var bool_revisor_fiscal = <?php echo $array_seccion_1['FORMCONTREVFIS']; ?>;
                            if (bool_revisor_fiscal == '1') {
                                revisor_fiscal.setAttribute('checked', '');
                                crearElementosRevisorFiscal();
                                nombre_revisor_fiscal = document.getElementById('nombre_revisor_fiscal');
                                documento_revisor_fiscal = document.getElementById('documento_revisor_fiscal');
                                tipo_id_revisor_fiscal = document.getElementById('tipo_id_revisor_fiscal');

                                nombre_revisor_fiscal.value = '<?php echo $array_seccion_1['FORMNOMREVFIS']; ?>';
                                documento_revisor_fiscal.value = '<?php echo $array_seccion_1['FORMDOCIDREVFIS']; ?>';
                                tipo_id_revisor_fiscal.innerHTML = "";
                                tipo_id_revisor_fiscal.innerHTML = '<option selected value ="<?php echo $array_seccion_1['FORMTIPDOCREVFIS']; ?>" > <?php echo devolverTipoDocumento($array_seccion_1['FORMTIPDOCREVFIS']); ?></option>';
                            } else {
                                revisor_fiscal.removeAttribute('checked');
                            }
                            tipo_empresa.innerHTML = "";
                            actividad_economica.innerHTML = "";

                            tipo_empresa.innerHTML = '<option selected value ="<?php echo $array_seccion_1['FORMTIPEMP']; ?>" > <?php echo devolverTipoEmpresa($array_seccion_1['FORMTIPEMP']); ?></option>';
                            var indice_seleccionado = '<?php echo $array_seccion_1['FORMTIPEMP']; ?>';
                            if (indice_seleccionado == 2) {
                                // Si el usuario selecciona "OTRA", se muestra un input tipo text para escribir el tipo de empresa:
                                div_otro_tipo_empresa.removeAttribute('hidden');
                                div_otro_tipo_empresa.visibility = "visible";
                                document.getElementById('otro_tipo_empresa').focus();
                                otro_tipo_empresa.value = '<?php echo $array_seccion_1['FORMOTROTIPEMP']; ?>';
                            } else {
                                div_otro_tipo_empresa.setAttribute('hidden', 'true');
                                div_otro_tipo_empresa.visibility = "hidden";
                            }
                            actividad_economica.parentNode.parentNode.className = "row col-10 justify-middle text-center justify-content-center";
                            actividad_economica.innerHTML = '<option selected value ="<?php echo $array_seccion_1['FORMACTECON']; ?>" > <?php echo devolverActividadEconomicaEmpresa($array_seccion_1['FORMACTECON']); ?></option>';

                            //Autocomplete de los contactos dinámicos
                            <?php
                            $array_contactos = devolverContactosActivosContraparte($_SESSION['user_id']);
                            for ($indice = 0; $indice < count($array_contactos); $indice++) {
                            ?>
                                var tabla = document.getElementById('tabla_contactos');
                                var fila = tabla.insertRow();
                                fila.setAttribute('id', 'tabla_contactos_fila_' + tabla.rows.length);
                                //agregando los campos al row
                                var celda1 = fila.insertCell(0);
                                var celda2 = fila.insertCell(1);
                                var celda3 = fila.insertCell(2);
                                var celda4 = fila.insertCell(3);
                                var celda5 = fila.insertCell(4);
                                //crear el input para nombre del contacto
                                var nombrefield = document.createElement("INPUT");
                                nombrefield.setAttribute("type", "text");
                                nombrefield.className += ' form-control form-control-sm';
                                nombrefield.id = 'nombres[' + tabla.rows.length + ']';
                                nombrefield.name = 'nombres_adicionales[]';
                                nombrefield.placeholder = 'nombre';
                                nombrefield.value = '<?php echo $array_contactos[$indice]['SAGCONTNOM']; ?>';
                                celda1.appendChild(nombrefield);
                                //crear el input para telefono del contacto
                                var telfield = document.createElement("INPUT");
                                telfield.setAttribute("type", "tel");
                                telfield.className += ' form-control form-control-sm';
                                telfield.id = 'telefonos[' + tabla.rows.length + ']';
                                telfield.name = 'telefonos_adicionales[]';
                                telfield.placeholder = 'telefono';
                                telfield.value = '<?php echo $array_contactos[$indice]['SAGCONTTEL']; ?>';
                                celda2.appendChild(telfield);
                                //crear el input para correo del contacto
                                var emailfield = document.createElement("INPUT");
                                emailfield.setAttribute("type", "email");
                                emailfield.className += ' form-control form-control-sm';
                                emailfield.id = 'correos[' + tabla.rows.length + ']';
                                emailfield.name = 'correos_adicionales[]';
                                emailfield.placeholder = 'correo';
                                emailfield.value = '<?php echo $array_contactos[$indice]['SAGCONTCOR']; ?>';
                                celda3.appendChild(emailfield);
                                //crear el select de cargo del contacto
                                var cargofield = document.createElement("INPUT");
                                cargofield.setAttribute("type", "text");
                                cargofield.className += ' form-control form-control-sm';
                                cargofield.id = 'cargos[' + tabla.rows.length + ']';
                                cargofield.name = 'cargos_adicionales[]';
                                cargofield.value = '<?php echo $array_contactos[$indice]['SAGCONTCARG']; ?>';
                                cargofield.placeholder = 'cargo';
                                celda4.appendChild(cargofield);
                                //crear el boton eliminar
                                var btnEliminar = document.createElement("button");
                                btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                btnEliminar.className = "btn btn-outline-danger";
                                btnEliminar.setAttribute("type", "button");

                                /* btnEliminar.addEventListener('click', function() {
                                    this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode);
                                    //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.
                                });
                                celda5.appendChild(btnEliminar); */
                            <?php }
                            ?>
                            var arrayInputs = form_informacion_general.querySelectorAll("input, select, button");
                            arrayInputs.forEach(function(element) {
                                element.disabled = true; // To disable
                            });
                            boton_guardar = document.getElementById("guardar_I");
                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                            boton_guardar.className = " btn btn-success ";
                            boton_guardar.disabled = true;
                            //Aplicamos el estilo verde a la sección que está completada:
                            var nav_pill_1 = document.getElementById('v-pills-link1-tab');
                            nav_pill_1.style.backgroundColor = '#139c49';
                            nav_pill_1.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                            nav_pill_1.style.color = '#f7f7f7';
                        }
                        if (seccion_1_completada == '0' && seccion_1_renovacion == '1') {
                            nit.disabled = true;
                            dv.disabled = true;

                            var tabla = document.getElementById('tabla_contactos');
                            tabla.deleteRow(0);
                            //fecha_diligenciamiento.value='<?php //echo $array_seccion_1['FORMFECDIL']; 
                                                            ?>';
                            nit.value = <?php echo $array_seccion_1['FORMNITEMP']; ?>;
                            dv.value = <?php echo $array_seccion_1['FORMNITDV']; ?>;
                            razon_social.value = '<?php echo $array_seccion_1['FORMRAZSOC']; ?>';

                            tipo_contraparte.value = <?php echo $array_seccion_1['FORMTIPCONT']; ?>;
                            telefono.value = '<?php echo $array_seccion_1['FORMTELCOR']; ?>';
                            celular.value = '<?php echo $array_seccion_1['FORMCELCOR']; ?>';
                            var bool_revisor_fiscal = <?php echo $array_seccion_1['FORMCONTREVFIS']; ?>;
                            if (bool_revisor_fiscal == '1') {
                                revisor_fiscal.setAttribute('checked', '');
                                crearElementosRevisorFiscal();
                                nombre_revisor_fiscal = document.getElementById('nombre_revisor_fiscal');
                                documento_revisor_fiscal = document.getElementById('documento_revisor_fiscal');
                                tipo_id_revisor_fiscal = document.getElementById('tipo_id_revisor_fiscal');

                                nombre_revisor_fiscal.value = '<?php echo $array_seccion_1['FORMNOMREVFIS']; ?>';
                                documento_revisor_fiscal.value = '<?php echo $array_seccion_1['FORMDOCIDREVFIS']; ?>';
                                //tipo_id_revisor_fiscal.innerHTML = "";
                                let tipo_id_revisor_fiscal_value = '<?php echo $array_seccion_1['FORMTIPDOCREVFIS']; ?>';
                                tipo_id_revisor_fiscal.value = tipo_id_revisor_fiscal_value ? tipo_id_revisor_fiscal_value : 4;
                            } else {
                                revisor_fiscal.removeAttribute('checked');
                            }

                            //tipo_empresa.innerHTML = "";
                            //actividad_economica.innerHTML = "";

                            tipo_empresa.value = <?php echo $array_seccion_1['FORMTIPEMP']; ?>;
                            var indice_seleccionado = '<?php echo $array_seccion_1['FORMTIPEMP']; ?>';
                            if (indice_seleccionado == 2) {
                                // Si el usuario selecciona "OTRA", se muestra un input tipo text para escribir el tipo de empresa:
                                div_otro_tipo_empresa.removeAttribute('hidden');
                                div_otro_tipo_empresa.visibility = "visible";
                                document.getElementById('otro_tipo_empresa').focus();
                                otro_tipo_empresa.value = '<?php echo $array_seccion_1['FORMOTROTIPEMP']; ?>';
                            } else {
                                div_otro_tipo_empresa.setAttribute('hidden', 'true');
                                div_otro_tipo_empresa.visibility = "hidden";
                            }
                            actividad_economica.parentNode.parentNode.className = "row col-10 justify-middle text-center justify-content-center";
                            actividad_economica.value = <?php echo $array_seccion_1['FORMACTECON']; ?>;

                            //Autocomplete de los contactos dinámicos
                            <?php
                            $array_contactos = devolverContactosActivosContraparte($_SESSION['user_id']);
                            for ($indice = 0; $indice < count($array_contactos); $indice++) {
                            ?>
                                var tabla = document.getElementById('tabla_contactos');
                                var fila = tabla.insertRow();
                                fila.setAttribute('id', 'tabla_contactos_fila_' + tabla.rows.length);
                                //agregando los campos al row
                                var celda1 = fila.insertCell(0);
                                var celda2 = fila.insertCell(1);
                                var celda3 = fila.insertCell(2);
                                var celda4 = fila.insertCell(3);
                                var celda5 = fila.insertCell(4);
                                //crear el input para nombre del contacto
                                var nombrefield = document.createElement("INPUT");
                                nombrefield.setAttribute("type", "text");
                                nombrefield.className += ' form-control form-control-sm';
                                nombrefield.id = 'nombres[' + tabla.rows.length + ']';
                                nombrefield.name = 'nombres_adicionales[]';
                                nombrefield.placeholder = 'nombre';
                                nombrefield.value = '<?php echo $array_contactos[$indice]['SAGCONTNOM']; ?>';
                                celda1.appendChild(nombrefield);
                                //crear el input para telefono del contacto
                                var telfield = document.createElement("INPUT");
                                telfield.setAttribute("type", "tel");
                                telfield.className += ' form-control form-control-sm';
                                telfield.id = 'telefonos[' + tabla.rows.length + ']';
                                telfield.name = 'telefonos_adicionales[]';
                                telfield.placeholder = 'telefono';
                                telfield.value = '<?php echo $array_contactos[$indice]['SAGCONTTEL']; ?>';
                                celda2.appendChild(telfield);
                                //crear el input para correo del contacto
                                var emailfield = document.createElement("INPUT");
                                emailfield.setAttribute("type", "email");
                                emailfield.className += ' form-control form-control-sm';
                                emailfield.id = 'correos[' + tabla.rows.length + ']';
                                emailfield.name = 'correos_adicionales[]';
                                emailfield.placeholder = 'correo';
                                emailfield.value = '<?php echo $array_contactos[$indice]['SAGCONTCOR']; ?>';
                                celda3.appendChild(emailfield);
                                //crear el select de cargo del contacto
                                var cargofield = document.createElement("INPUT");
                                cargofield.setAttribute("type", "text");
                                cargofield.className += ' form-control form-control-sm';
                                cargofield.id = 'cargos[' + tabla.rows.length + ']';
                                cargofield.name = 'cargos_adicionales[]';
                                cargofield.value = '<?php echo $array_contactos[$indice]['SAGCONTCARG']; ?>';
                                cargofield.placeholder = 'cargo';
                                celda4.appendChild(cargofield);
                                //crear el boton eliminar
                                var btnEliminar = document.createElement("button");
                                btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                btnEliminar.className = "btn btn-outline-danger";
                                btnEliminar.setAttribute("type", "button");

                                /* btnEliminar.addEventListener('click', function() {
                                    this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode);
                                    //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.
                                });
                                celda5.appendChild(btnEliminar); */
                            <?php }
                            ?>

                            var arrayInputs = form_informacion_general.querySelectorAll("input, select, button");
                            arrayInputs.forEach(function(element) {
                                //element.disabled = true; // To disable
                            });
                            /*  boton_guardar = document.getElementById("guardar_I");
                             boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                             boton_guardar.className = " btn btn-success "; */
                            //boton_guardar.disabled = true;   
                            //Aplicamos el estilo verde a la sección que está completada:
                            /*  var nav_pill_1=document.getElementById('v-pills-link1-tab');
                             nav_pill_1.style.backgroundColor ='#139c49';
                             nav_pill_1.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                             nav_pill_1.style.color='#f7f7f7'; */
                        }
                        //Evento Submit del form de la sección #1 - Información General I
                        form_informacion_general.addEventListener('submit', function(event) {
                            <?php $_SESSION['seccion_I_completada'] = '1'; ?>
                            event.preventDefault(); // Prevent the form from submitting normally
                            console.log("entró al submit 1");
                            // Get the form data
                            var formData = new FormData(event.target);
                            formData.append('nit', nit.value);
                            formData.append('dv', dv.value);
                            let inputsNombres = document.querySelectorAll('input[name="nombres_adicionales[]"]');
                            let inputsTelefonos = document.querySelectorAll('input[name="telefonos_adicionales[]"]');
                            let inputsCorreos = document.querySelectorAll('input[name="correos_adicionales[]"]');
                            let inputsCargos = document.querySelectorAll('input[name="cargos_adicionales[]"]');

                            var tipo_contraparte = document.getElementById('tipo_contraparte');
                            if (tipo_contraparte.selectedIndex == 1) { //Si se seleccionó el índice 1 que corresponde a la opción: Proveedor/Contratista
                                console.log(tipo_contraparte.selectedIndex);
                                mostrarTabPTEE();
                            } else {
                                console.log(tipo_contraparte.selectedIndex);
                                ocultarTabPTEE();
                            }

                            inputsNombres.forEach(input => {
                                //console.log(input.value+'\n');
                                formData.append('nombres[]', input.value); //'nombres_adicionales[]',
                                formData.delete('nombres_adicionales[]');
                            });
                            inputsTelefonos.forEach(input => {
                                //console.log(input.value+'\n');
                                formData.append('telefonos[]', input.value); //'nombres_adicionales[]',
                                formData.delete('telefonos_adicionales[]');
                            });
                            inputsCargos.forEach(input => {
                                //console.log(input.value+'\n');
                                formData.append('cargos[]', input.value); //'nombres_adicionales[]',
                                formData.delete('cargos_adicionales[]');
                            });
                            inputsCorreos.forEach(input => {
                                //console.log(input.value+'\n');
                                formData.append('correos[]', input.value); //'nombres_adicionales[]',
                                formData.delete('correos_adicionales[]');
                            });

                            var arrayInputs = form_informacion_general.querySelectorAll("input, select, button");
                            arrayInputs.forEach(function(element) {
                                element.disabled = true; // To disable
                            });
                            boton_guardar = document.getElementById("guardar_I");
                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                            boton_guardar.className = " btn btn-success ";
                            boton_guardar.disabled = true;
                            // Mostrar spinner
                            const spinner = document.getElementById("spinnerOverlay");
                            spinner.style.display = "flex";

                            fetch('BACK/informacion_general.php', {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(response => response.text())
                                .then(data => {
                                    //document.getElementById("result_1").innerHTML = data;                                                                      

                                    var nav_pill_1 = document.getElementById('v-pills-link1-tab');
                                    nav_pill_1.style.backgroundColor = '#139c49';
                                    nav_pill_1.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                    nav_pill_1.style.color = '#f7f7f7';
                                    saveActiveTabBeforeReload();
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1500);

                                })
                                .catch(error => {
                                    console.error("Error:", error);
                                });


                        });
                    </script>
                    <div class="tab-pane fade" id="v-pills-link2" role="tabpanel" aria-labelledby="v-pills-link2-tab">
                        <!-- Tab pannel 2-->
                        <form id="informacion_servicio_contratado">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <br>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9 justify-middle text-center justify-content-center">
                                        <br>
                                        <label class="form-label col-12" id="texto_nacional_internacional" for="label_nacional_internacional">¿Es una contraparte Nacional o Internacional? </label>
                                        <div class="justify-middle text-center justify-content-center">
                                            <label class="form-label p-2 m-0" id="label_nacional_internacional">Nacional</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="check_nacional_internacional" id="check_nacional_internacional">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Internacional</label>
                                        </div>
                                    </div>
                                    <br>
                                </div><br>
                                <div class="input-group ">
                                    <div class="form-group p-2 col-3 justify-middle text-center justify-content-center" id="form_group_ciudades">
                                        <label class="form-label select-label" for="ciudades">Ciudad</label>
                                        <select class="form-control select-input" name="ciudad" id="ciudades">

                                        </select>
                                    </div>
                                    <script type="text/javascript">
                                        //Script para cargar las ciudades en el select de ciudades desde la base de datos.
                                        var seccion_2_completa = <?php echo $array_secciones['FORMCOMPLET_2']; ?>;
                                        //console.log(seccion_2_completa);
                                        //if (seccion_2_completa != '1') {
                                        document.getElementById('v-pills-link2-tab').addEventListener('click', async function() {
                                            const response = await fetch('FRONT/ciudades.php');
                                            const data = await response.json();
                                            const select = document.getElementById('ciudades');
                                            data.forEach(function(item) {
                                                const option = document.createElement('option');
                                                option.value = item.SAGCIUCODIGO;
                                                option.text = item.SAGCIUDESCRI;
                                                select.add(option);
                                            });
                                        });
                                        //}
                                    </script>
                                    <div class="form-group p-2 px-4 col-6 justify-middle text-center justify-content-center" hidden id="form_group_ciudad_pais">
                                        <label class="form-label" for="ciudad_pais_contraparte_internacional">Ingrese su Ciudad y su País (Ejemplo: New York, EE.UU)</label>
                                        <input type="text" id="ciudad_pais_contraparte_internacional" class="form-control" inputMode="alphanumeric"
                                            maxlength="128" name="ciudad_pais_contraparte_internacional" placeholder="Ingrese Ciudad, País" />
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    var check_nacional_internacional = document.getElementById('check_nacional_internacional');
                                    check_nacional_internacional.addEventListener('change', function() {
                                        if (check_nacional_internacional.checked) {
                                            ocultarSelectCiudades();
                                        } else {
                                            mostrarSelectCiudades();
                                        }
                                    });
                                </script>
                                <br>
                                <div class="input-group ">
                                    <div class="form-group p-2 col-9">
                                        <label class="form-label" for="direccion">Dirección</label>
                                        <input type="text" id="direccion" class="form-control" inputMode="alphanumeric"
                                            maxlength="128" name="direccion" required />
                                    </div>
                                </div>
                                <br>
                                <div class="input-group ">
                                    <div class="form-group p-2 col-5">
                                        <label class="form-label" for="email_representante_legal">e-Mail del representante legal</label>
                                        <input type="email" id="email_representante_legal" name="email_representante_legal" class="form-control" inputMode="alphanumeric"
                                            maxlength="255" required />
                                    </div>
                                    <div class="form-group p-2 col-7">
                                        <label class="form-label" for="representante_legal">Nombre Representante Legal </label>
                                        <input type="text" name="representante_legal" id="representante_legal" class="form-control"
                                            maxlength="255" required>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <div class="form-group p-2 col-5">
                                        <label class="form-label select-label" for="_representante_legal">Tipo de Documento del
                                            representante legal</label>
                                        <select name="tipo_identificacion_representante_legal" id="tipo_identificacion_representante_legal" class="form-control select-input"
                                            role="listbox" placeholder="tipo de identificación" required>
                                            <option value="0">Cédula de ciudadanía</option>
                                            <option value="1">Cédula de extrangería</option>
                                            <option value="2">Registro civil</option>
                                            <option value="3">Pasaporte</option>
                                            <option value="4">Tarjeta de identidad</option>
                                            <option value="5">Permiso temporal de permanencia</option>
                                            <option value="6">Otro Documento Extranjero (Persona Natural) </option>
                                        </select>
                                    </div>
                                    <div class="form-group p-2 col-4">
                                        <label class="form-label" for="documento_identi_representante_legal">Nro. Documento Representante Legal</label>
                                        <input type="text" name="documento_identi_representante_legal" id="documento_identi_representante_legal" class="form-control"
                                            maxlength="25" required>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label" for="telefono_representante_legal">Teléfono Representante Legal</label>
                                        <input type="text" name="telefono_representante_legal" id="telefono_representante_legal"
                                            class="form-control" required>
                                    </div>
                                </div>

                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-middle col-offspan-3">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_II">
                                            Guardar Avance
                                        </button>
                                        <!-- <pre id="result_2"></pre> -->
                                    </div>
                                </div>

                            </fieldset>
                        </form>
                    </div> <!-- End of Tab pannel 2-->
                    <script type="text/javascript">
                        //----------------------------------------------------------
                        //Autocomplete de la sección 2 en caso de que ya esté diligenciada.
                        var form_informacion_servicio = document.getElementById('informacion_servicio_contratado');
                        var check_nacional_internacional = document.getElementById('check_nacional_internacional');
                        var select_ciudades = document.getElementById('ciudades');
                        var input_ciudad_pais = document.getElementById('ciudad_pais_contraparte_internacional');
                        var input_direccion = document.getElementById('direccion');
                        var input_email_rep_leg = document.getElementById('email_representante_legal');
                        var input_nombre_rep_leg = document.getElementById('representante_legal');
                        var tipo_id_rep_leg = document.getElementById('tipo_identificacion_representante_legal');
                        var nro_id_rep_leg = document.getElementById('documento_identi_representante_legal');
                        var telefono_rep_leg = document.getElementById('telefono_representante_legal');
                        var seccion_2_completada = <?php echo $array_secciones['FORMCOMPLET_2']; ?>;
                        //Renovacion e la sección 1:
                        var seccion_2_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                        if (seccion_2_completada) {
                            var bool_contraparte_internacional = <?php echo $array_seccion_2['FORMCONTRINTERNAC']; ?>;
                            if (bool_contraparte_internacional) {
                                check_nacional_internacional.setAttribute('checked', '');
                                ocultarSelectCiudades();
                                input_ciudad_pais.value = '<?php echo $array_seccion_2['FORMCIUDPAIS']; ?>';
                            } else {
                                check_nacional_internacional.removeAttribute('checked');
                                mostrarSelectCiudades();
                                select_ciudades.innerHTML = "";
                                var mensake = '<?php echo devolverCiudad($array_seccion_2['FORMCIUDAD']); ?>';
                                select_ciudades.innerHTML = '<option selected value ="<?php echo $array_seccion_2['FORMCIUDAD']; ?>" > <?php echo devolverCiudad($array_seccion_2['FORMCIUDAD']); ?></option>';
                            }
                            input_direccion.value = "<?php echo $array_seccion_2['FORMDIRECC']; ?>";
                            input_email_rep_leg.value = "<?php echo $array_seccion_2['FORMCORREPLEG']; ?>";
                            input_nombre_rep_leg.value = "<?php echo $array_seccion_2['FORMNOMREPLEG']; ?>";
                            tipo_id_rep_leg.innerHTML = "";
                            tipo_id_rep_leg.innerHTML = '<option selected value ="<?php echo $array_seccion_2['FORMTIPDOREPLEG']; ?>" > <?php echo devolverTipoDocumento($array_seccion_2['FORMTIPDOREPLEG']); ?></option>';
                            nro_id_rep_leg.value = "<?php echo $array_seccion_2['FORMDOCREPLEG']; ?>";
                            telefono_rep_leg.value = "<?php echo $array_seccion_2['FORMTELREPLEG']; ?>";


                            /* var contactos = <?php //echo json_encode(devolverContactosActivosContraparte($_SESSION['user_id']) ) ;
                                                ?>;
                            console.log(contactos); */

                            //Desactivar los elementos del form de la sección 2:
                            var arrayInputs = form_informacion_servicio.querySelectorAll("input, select, button");
                            arrayInputs.forEach(function(element) {
                                element.disabled = true; // To disable
                            });
                            boton_guardar = document.getElementById("guardar_II");
                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                            boton_guardar.className = " btn btn-success ";
                            boton_guardar.disabled = true;
                            //Aplicamos el estilo verde a la sección que está completada:
                            var nav_pill_2 = document.getElementById('v-pills-link2-tab');
                            nav_pill_2.style.backgroundColor = '#139c49';
                            nav_pill_2.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                            nav_pill_2.style.color = '#f7f7f7';
                        }


                        if ((seccion_2_completada == 0) && (seccion_2_renovacion == 1)) {
                            var codigo_ciudad = <?php echo $array_seccion_2['FORMCIUDAD'] ? $array_seccion_2['FORMCIUDAD'] : 0; ?>;
                            var bool_contraparte_internacional = <?php echo $array_seccion_2['FORMCONTRINTERNAC']; ?>;
                            if (bool_contraparte_internacional) {
                                check_nacional_internacional.setAttribute('checked', '');
                                ocultarSelectCiudades();
                                input_ciudad_pais.value = '<?php echo $array_seccion_2['FORMCIUDPAIS']; ?>';
                            } else {
                                check_nacional_internacional.removeAttribute('checked');
                                mostrarSelectCiudades();
                                select_ciudades.innerHTML = "";
                                var mensake = '<?php echo devolverCiudad($array_seccion_2['FORMCIUDAD']); ?>';
                                select_ciudades.innerHTML = '<option selected value ="<?php echo $array_seccion_2['FORMCIUDAD']; ?>" > <?php echo devolverCiudad($array_seccion_2['FORMCIUDAD']); ?></option>';

                            }
                            input_direccion.value = "<?php echo $array_seccion_2['FORMDIRECC']; ?>";
                            input_email_rep_leg.value = "<?php echo $array_seccion_2['FORMCORREPLEG']; ?>";
                            input_nombre_rep_leg.value = "<?php echo $array_seccion_2['FORMNOMREPLEG']; ?>";

                            tipo_id_rep_leg.value = <?php echo $array_seccion_2['FORMTIPDOREPLEG']; ?>;
                            nro_id_rep_leg.value = "<?php echo $array_seccion_2['FORMDOCREPLEG']; ?>";
                            telefono_rep_leg.value = "<?php echo $array_seccion_2['FORMTELREPLEG']; ?>";

                        } //--------------------------------------------------------------------------------------------------------------------------------------
                        //--------------------------------------------------------------------------------------------------------------------------------------
                        //Evento del Submit del form.
                        form_informacion_servicio.addEventListener('submit', function(event) {
                            <?php $_SESSION['seccion_II_completada'] = '1'; ?>
                            event.preventDefault(); // Prevent the form from submitting normally
                            console.log("entró al submit 2");
                            // Get the form data
                            var formData = new FormData(event.target);
                            // Replace the selector below with the appropriate one for your HTML elements

                            //console.log(formData);
                            // Convert the form data to JSON format
                            /* var jsonData = {};
                            for (var pair of formData.entries()) {
                                jsonData[pair[0]] = pair[1];
                            } */
                            var arrayInputs = form_informacion_servicio.querySelectorAll("input, select,button");
                            arrayInputs.forEach(function(element) {
                                element.disabled = true; // To disable
                            });
                            boton_guardar = document.getElementById("guardar_II");
                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                            boton_guardar.className = " btn btn-success ";
                            boton_guardar.disabled = true;

                            // Convert the JSON data to a string
                            //var jsonString = JSON.stringify(jsonData);                        
                            // Mostrar spinner
                            const spinner = document.getElementById("spinnerOverlay");
                            spinner.style.display = "flex";
                            fetch('BACK/informacion_servicio.php', {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(response => response.text())
                                .then(data => {
                                    //document.getElementById("result_2").innerHTML = data; // Verificación exitosa
                                    // Realiza cualquier acción necesaria aquí                                   
                                    var nav_pill_2 = document.getElementById('v-pills-link2-tab');
                                    nav_pill_2.style.backgroundColor = '#139c49';
                                    nav_pill_2.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                    nav_pill_2.style.color = '#f7f7f7';
                                    saveActiveTabBeforeReload();
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1000);
                                })
                                .catch(error => {
                                    console.error("Error:", error);
                                });



                        });
                    </script>
                    <div class="tab-pane fade" id="v-pills-link3" role="tabpanel" aria-labelledby="v-pills-link3-tab">
                        <!-- Tab pannel 3-->
                        <form id="informacion_beneficiarios_finales" encoding="multipart/form-data" enctype="multipart/form-data">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <h5>Beneficiarios finales (solo personas naturales)</h5><br>
                                        <br>
                                        <p>
                                            Los beneficiarios finales serán personas naturales. Los tipos de identificación
                                            excluyen las opciones de NIT con el objetivo de garantizar únicamente diligenciar
                                            personas naturales.
                                        </p>
                                        <br>
                                        <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                        <label class="form-label col-12" id="texto_beneficiario_final" for="disclaimer_ben_fin">
                                            <strong><strong>(*OBLIGATORIO*)</strong> He leido, entiendo y acepto la <strong>obligatoriedad</strong> de reportar mi beneficiario final de acuerdo con el contenido de este documento:<br> <i class="fas fa-file-contract fa-lg" style="color: #004b96;"></i><a target="blank" href="ATTACHMENTS/SOLICITUD BENEFICIARIO FINAL .pdf">&nbsp;Ir a la solicitud de beneficiario final</a> </strong>
                                        </label>
                                        <label class="form-label p-2 m-0" id="disclaimer_ben_fin">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" id="acepto_obligacion_beneficiario_persona_natural" name="acepto_obligacion_beneficiario_persona_natural" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <div class='justify-middle text-center justify-content-center p-3'> <!--  -->
                                    <br>
                                    <label class="form-label col-12" id="texto_identificado_beneficiario_final" for="label_beneficiario_final_identificado">
                                        <strong> <strong> ¿He logrado identificar a mi beneficiario final?</strong> <br>Si la respuesta es <strong>No</strong>, igualmente se diligencia la siguiente tabla, pero en la opcion para adjuntar documentos se debe adjuntar en un solo archivo la justificación y los anexos necesarios.
                                            <br> Para las ESAL (Entidades Sin Ánimo de Lucro) en caso de no haber identificado su beneficiario final, por favor reportar los miembros de la junta administradora / miembros fundadores, etc.
                                        </strong>
                                    </label>
                                    <label class="form-label p-2 m-0" id="label_beneficiario_final_identificado">No</label>
                                    <label class="switch align-middle m-0">
                                        <input type="checkbox" name="beneficiario_final_identificado" id='beneficiario_final_identificado'>
                                        <span class="slider round"></span>
                                    </label>
                                    <label class="form-label p-2 m-0">Si</label>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group ">
                                    <div class="form-group p-2 col-12 text-center">
                                        <table class="p-2 table table-hover">
                                            <thead>
                                                <tr class="align-middle">
                                                    <th scope="col" class="col-2">Tipo identificación</th>
                                                    <th scope="col">Número identificación</th>
                                                    <th scope="col" class="col-2">Nombre completo</th>
                                                    <th scope="col">¿Administra recursos públicos?</th>
                                                    <th scope="col">¿Ejerce algún grado de poder público?</th>
                                                    <th scope="col">¿Goza de reconocimiento público?</th>
                                                    <th scope="col">Porcentaje de participación <br>
                                                        (Superior al 5% Ejemplo: 10, 20, 49.99)
                                                    </th>
                                                    <th scope="col" class="col-3">Adjuntar documento soporte en PDF (Certificado Existencia y Representación legal, Documento identidad, RUT, Otros)</th>
                                                    <th scope="col">
                                                        <button type="button" name="agregar_3"
                                                            onclick="agregarFilaBeneficiarios(this.id)"
                                                            class="btn btn-outline-success"> Agregar
                                                            <i class="fas fa-plus fa-beat fa-sm py-1"></i>
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabla_beneficiarios">
                                                <div id="fila_0">
                                                    <tr class="align-middle">
                                                        <th scope="col" class="col-2">
                                                            <select name="tipo_id_beneficiario_adicional[]" id="tipo_id_beneficiario[1]" class="form-control form-control-sm select-input" placeholder='tipo de indentificación' role="listbox" required>
                                                                <option value="0">Cédula Ciudadanía</option>
                                                                <option value="1">Cédula Extranjera</option>
                                                                <option value="2">Registro Civil</option>
                                                                <option value="3">Pasaporte</option>
                                                                <option value="4">Tarjeta Identidad</option>
                                                                <option value="5">Permiso temporal de permanencia</option>
                                                                <option value="6">Otro Documento Extranjero (Persona Natural)</option>
                                                            </select>
                                                        </th>
                                                        <th scope="col">
                                                            <input type="text" name="identificacion_beneficiario_adicional[]" id="identificacion_beneficiario[1]" class="form-control form-control-sm" placeholder="identificación" required>
                                                        </th>
                                                        <th scope="col" class="col-2">
                                                            <input type="text" name="nombre_beneficiario_adicional[]" id="nombre_beneficiario[1]" class="form-control form-control-sm" placeholder="nombre" required>
                                                        </th>
                                                        <th scope="col">
                                                            <label for="administra_recursos_publicos[1]" class="switch align-middle m-0">
                                                                <input type="checkbox" name="administra_recursos_publicos_adicional[]" id="administra_recursos_publicos[1]" checked>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </th>
                                                        <th scope="col">
                                                            <label for="ejerce_poder_publico[1]" class="switch align-middle m-0">
                                                                <input type="checkbox" name="ejerce_poder_publico_adicional[]" id="ejerce_poder_publico[1]" checked>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </th>
                                                        <th scope="col">
                                                            <label for="goza_reconocimiento_publico[1]" class="switch align-middle m-0">
                                                                <input type="checkbox" name="goza_reconocimiento_publico_adicional[]" id="goza_reconocimiento_publico[1]" checked>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </th>
                                                        <th scope="col">
                                                            <input type="number" name="porcentaje_adicional[]" id="porcentaje[1]" step="any" min='0' max='100' class="form-control form-control-sm" placeholder="porcentaje" required>
                                                        </th>
                                                        <th scope="col" class="col-3">
                                                            <input type="file" name="archivo_soporte[]" id="archivo_soporte[1]" accept=".pdf" class="form-control form-control-sm" required>
                                                        </th>
                                                        <th></th>
                                                    </tr>
                                                </div>
                                            </tbody>
                                        </table>
                                        <br><br><br>
                                        <div class="input-group col-12">
                                            <div class="form-group p-2 col-9 justify-middle col-offspan-3">
                                                <label class="p-2 m-0">COLORES: &emsp; &emsp; NO</label>
                                                <label class="switch align-middle m-0">
                                                    <input type="checkbox" disabled>
                                                    <span class="slider round"></span>
                                                </label>
                                                <label class="switch align-middle m-0">
                                                    <input type="checkbox" checked disabled>
                                                    <span class="slider round"></span>
                                                </label>
                                                <label class="p-2 m-0">SI</label>
                                            </div>
                                        </div>
                                    </div>
                                    <script type="text/javascript">
                                        function agregarFilaBeneficiarios(id) {
                                            //---------------------------------------------------------------------------                                       
                                            var tabla = document.getElementById('tabla_beneficiarios');
                                            var fila = tabla.insertRow();
                                            fila.setAttribute('id', 'tabla_beneficiarios_fila_' + tabla.rows.length);
                                            //agregando los campos al row
                                            var columna1 = fila.insertCell(0);
                                            var columna2 = fila.insertCell(1);
                                            var columna3 = fila.insertCell(2);
                                            var columna4 = fila.insertCell(3);
                                            var columna5 = fila.insertCell(4);
                                            var columna6 = fila.insertCell(5);
                                            var columna7 = fila.insertCell(6);
                                            var columna8 = fila.insertCell(7);
                                            var columna9 = fila.insertCell(8);
                                            //creamos el input para el tipo de identificación del beneficiario
                                            var sel_tip_identi = document.createElement("select");
                                            sel_tip_identi.className += ' form-control form-control-sm select-input';
                                            sel_tip_identi.id = 'tipo_id_beneficiario[' + tabla.rows.length + ']';
                                            sel_tip_identi.name = 'tipo_id_beneficiario_adicional[]';
                                            sel_tip_identi.placeholder = 'tipo de indentificación';
                                            sel_tip_identi.setAttribute("role", "listbox");
                                            sel_tip_identi.setAttribute("required", "true");

                                            var option1 = document.createElement("option");
                                            var option2 = document.createElement("option");
                                            var option3 = document.createElement("option");
                                            var option4 = document.createElement("option");
                                            var option5 = document.createElement("option");
                                            var option6 = document.createElement("option");
                                            var option7 = document.createElement("option");

                                            option1.value = "0";
                                            option1.innerHTML = "Cedula Ciudadanía";
                                            option2.value = "1";
                                            option2.innerHTML = "Cédula Extranjera";
                                            option3.value = "2";
                                            option3.innerHTML = "Registro Civil";
                                            option4.value = "3";
                                            option4.innerHTML = "Pasaporte";
                                            option5.value = "4";
                                            option5.innerHTML = "Tarjeta Identidad";
                                            option6.value = "5";
                                            option6.innerHTML = "Permiso temporal de permanencia";
                                            option7.value = "6";
                                            option7.innerHTML = "Otro Documento Extranjero (Persona Natural)";
                                            sel_tip_identi.appendChild(option1);
                                            sel_tip_identi.appendChild(option2);
                                            sel_tip_identi.appendChild(option3);
                                            sel_tip_identi.appendChild(option4);
                                            sel_tip_identi.appendChild(option5);
                                            sel_tip_identi.appendChild(option6);
                                            sel_tip_identi.appendChild(option7);
                                            columna1.appendChild(sel_tip_identi);
                                            //crear el input para el número de identificación del beneficiario
                                            var input_num_iden = document.createElement("input");
                                            input_num_iden.type = "text";
                                            input_num_iden.id = 'identificacion_beneficiario[' + tabla.rows.length + ']';
                                            input_num_iden.name = 'identificacion_beneficiario_adicional[]';
                                            input_num_iden.className += "form-control form-control-sm";
                                            input_num_iden.placeholder = 'identificación';
                                            input_num_iden.setAttribute("required", "true");
                                            columna2.appendChild(input_num_iden);
                                            //crear el input para el nombre del beneficiario
                                            var input_nombre_benef = document.createElement("input");
                                            input_nombre_benef.type = "text";
                                            input_nombre_benef.id = 'nombre_beneficiario[' + tabla.rows.length + ']';
                                            input_nombre_benef.name = 'nombre_beneficiario_adicional[]';
                                            input_nombre_benef.className += "form-control form-control-sm";
                                            input_nombre_benef.placeholder = "nombre";
                                            input_nombre_benef.setAttribute("required", "true");
                                            columna3.appendChild(input_nombre_benef);

                                            //crear el switch para administra recursos públicos
                                            var label_switch_recursos_publicos = document.createElement('label');
                                            label_switch_recursos_publicos.className = "switch align-middle m-0";
                                            var input_witch = document.createElement("input");
                                            input_witch.type = "checkbox";
                                            input_witch.setAttribute('checked', true);
                                            input_witch.id = "administra_recursos_publicos[" + tabla.rows.length + "]";
                                            input_witch.name = "administra_recursos_publicos_adicional[]";

                                            label_switch_recursos_publicos.appendChild(input_witch);
                                            var span_slider = document.createElement("span");
                                            span_slider.className += "slider round";
                                            label_switch_recursos_publicos.appendChild(span_slider);

                                            columna4.appendChild(label_switch_recursos_publicos);

                                            //crear el switch para ejerce poder público
                                            var label_switch_poder_publico = document.createElement('label');
                                            label_switch_poder_publico.className = "switch align-middle m-0";
                                            var input_switch = document.createElement("input");
                                            input_switch.type = "checkbox";
                                            input_switch.setAttribute('checked', true);
                                            input_switch.id = "ejerce_poder_publico[" + tabla.rows.length + "]";
                                            input_switch.name = "ejerce_poder_publico_adicional[]";
                                            label_switch_poder_publico.appendChild(input_switch);
                                            var span_slider_poder_publico = document.createElement("span");
                                            span_slider_poder_publico.className += "slider round";
                                            label_switch_poder_publico.appendChild(span_slider_poder_publico);

                                            columna5.appendChild(label_switch_poder_publico);
                                            //crear el switch para goza reconocimiento público
                                            var label_switch_reconocimiento_publico = document.createElement('label');
                                            label_switch_reconocimiento_publico.className = "switch align-middle m-0";
                                            var inpu_swit = document.createElement("input");
                                            inpu_swit.type = "checkbox";
                                            inpu_swit.setAttribute('checked', true);
                                            inpu_swit.id = "goza_reconocimiento_publico[" + tabla.rows.length + "]";
                                            inpu_swit.name = "goza_reconocimiento_publico_adicional[]";
                                            label_switch_reconocimiento_publico.appendChild(inpu_swit);
                                            var spa_slid = document.createElement("span");
                                            spa_slid.className += "slider round";
                                            label_switch_reconocimiento_publico.appendChild(spa_slid);
                                            columna6.appendChild(label_switch_reconocimiento_publico);

                                            //crear el input para porcentaje de participación

                                            var input_porcentaje = document.createElement("input");
                                            input_porcentaje.type = "number";
                                            input_porcentaje.min = 0;
                                            input_porcentaje.max = 100;
                                            input_porcentaje.step = "any";
                                            input_porcentaje.placeholder = "porcentaje"
                                            //<input type="number" name="porcentaje[0]" placeholder="porcentaje" class="form-control form-control-sm">
                                            input_porcentaje.id = "porcentaje[" + tabla.rows.length + "]";
                                            input_porcentaje.name = "porcentaje_adicional[]";
                                            input_porcentaje.className = "form-control form-control-sm";
                                            input_porcentaje.setAttribute("required", "true");
                                            columna7.appendChild(input_porcentaje);
                                            //crear el input file para soporte al documento de identidad (.PDF)
                                            /*
                                                type="file" name="archivo_soporte[0]" placeholder="cargar archivo" 
                                                class="form-control form-control-sm"
                                                accept=".png, .jpeg, .pdf"    
                                            */
                                            //se comnenta la creación del input file para poder salir en vivo. Se seguirá trabajando posteriormente.
                                            var input_file = document.createElement("input");
                                            input_file.type = "file";
                                            input_file.accept = ".pdf";
                                            input_file.id = "archivo_soporte[" + tabla.rows.length + "]";
                                            input_file.name = "archivo_soporte[]";
                                            input_file.className = "form-control form-control-sm";
                                            input_file.setAttribute("required", "true");
                                            columna8.appendChild(input_file);
                                            //---------------------------------------------------------------------------------

                                            //crear el button para eliminar filas y su function:
                                            var btnEliminar = document.createElement("button");
                                            btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                            btnEliminar.className = "btn btn-outline-danger";
                                            btnEliminar.setAttribute("type", "button");

                                            btnEliminar.addEventListener('click', function() {
                                                this.parentNode.parentNode.parentNode.removeChild(this.parentNode
                                                    .parentNode);
                                                //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.

                                            });
                                            //columna9.appendChild(btnEliminar);
                                            columna9.appendChild(btnEliminar); //Se adjunta el botón de "+" en la columna 8 en lugra de la 9 porque se removió temporalmente la columna del archivo.

                                        }
                                    </script>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-middle col-offspan-3">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_III">
                                            Guardar Avance
                                        </button>
                                        <!-- <pre id="result_3"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <script type="text/javascript">
                            var form_informacion_beneficiarios = document.getElementById('informacion_beneficiarios_finales');
                            //----------------------------------------------------------
                            //Autocomplete de la sección 3 en caso de que ya esté diligenciada.
                            var check_acepto_obligatoriedad_persona_natural_beneficiario_final = document.getElementById('acepto_obligacion_beneficiario_persona_natural');
                            var check_beneficiario_final_identificado = document.getElementById('beneficiario_final_identificado');
                            var seccion_3_completada = <?php echo $array_secciones['FORMCOMPLET_3']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_3_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                            if (seccion_3_completada) {
                                var tabla = document.getElementById('tabla_beneficiarios');
                                tabla.deleteRow(0);
                                var bool_obligatoriedad = <?php echo $array_seccion_3['FORMOKPERSNATBENEFIN']; ?>;
                                var bool_beneficiario_final_identificado = <?php echo $array_seccion_3['FORMLOGRIDEBENEFIN']; ?>;

                                if (bool_obligatoriedad) {
                                    check_acepto_obligatoriedad_persona_natural_beneficiario_final.setAttribute('checked', '');
                                } else {
                                    check_acepto_obligatoriedad_persona_natural_beneficiario_final.removeAttribute('checked');
                                }
                                if (bool_beneficiario_final_identificado) {
                                    check_beneficiario_final_identificado.setAttribute('checked', '');
                                } else {
                                    check_beneficiario_final_identificado.removeAttribute('checked');
                                }
                                //Autocomplete de los beneficiarios dinámicos
                                <?php
                                $array_beneficiarios = devolverBeneficiariosActivosContraparte($_SESSION['user_id']);
                                for ($indice = 0; $indice < count($array_beneficiarios); $indice++) {
                                ?>
                                    var tabla = document.getElementById('tabla_beneficiarios');
                                    var fila = tabla.insertRow();
                                    fila.setAttribute('id', 'tabla_beneficiarios_fila_' + tabla.rows.length);
                                    //agregando los campos al row
                                    var columna1 = fila.insertCell(0);
                                    var columna2 = fila.insertCell(1);
                                    var columna3 = fila.insertCell(2);
                                    var columna4 = fila.insertCell(3);
                                    var columna5 = fila.insertCell(4);
                                    var columna6 = fila.insertCell(5);
                                    var columna7 = fila.insertCell(6);
                                    var columna8 = fila.insertCell(7);
                                    var columna9 = fila.insertCell(8);
                                    //creamos el input para el tipo de identificación del beneficiario
                                    var sel_tip_identi = document.createElement("select");
                                    sel_tip_identi.innerHTML = "";
                                    sel_tip_identi.innerHTML = '<option selected value ="<?php echo $array_beneficiarios[$indice]['SAGBENETIPID']; ?>" > <?php echo devolverTipoDocumento($array_beneficiarios[$indice]['SAGBENETIPID']); ?></option>';
                                    sel_tip_identi.className += ' form-control form-control-sm select-input';
                                    sel_tip_identi.id = 'tipo_id_beneficiario[' + tabla.rows.length + ']';
                                    sel_tip_identi.name = 'tipo_id_beneficiario_adicional[]';
                                    sel_tip_identi.placeholder = 'tipo de indentificación';
                                    sel_tip_identi.setAttribute("role", "listbox");
                                    columna1.appendChild(sel_tip_identi);
                                    //crear el input para el número de identificación del beneficiario
                                    var input_num_iden = document.createElement("input");
                                    input_num_iden.type = "text";
                                    input_num_iden.id = 'identificacion_beneficiario[' + tabla.rows.length + ']';
                                    input_num_iden.name = 'identificacion_beneficiario_adicional[]';
                                    input_num_iden.className += "form-control form-control-sm";
                                    input_num_iden.placeholder = 'identificación';
                                    input_num_iden.value = "<?php echo $array_beneficiarios[$indice]['SAGBENENUMIDE']; ?>";
                                    columna2.appendChild(input_num_iden);
                                    //crear el input para el nombre del beneficiario
                                    var input_nombre_benef = document.createElement("input");
                                    input_nombre_benef.type = "text";
                                    input_nombre_benef.id = 'nombre_beneficiario[' + tabla.rows.length + ']';
                                    input_nombre_benef.name = 'nombre_beneficiario_adicional[]';
                                    input_nombre_benef.className += "form-control form-control-sm";
                                    input_nombre_benef.placeholder = "nombre";
                                    input_nombre_benef.value = "<?php echo $array_beneficiarios[$indice]['SAGBENENOMBRE']; ?>";
                                    columna3.appendChild(input_nombre_benef);

                                    var check_bool;

                                    //crear el switch para administra recursos públicos
                                    var label_switch_recursos_publicos = document.createElement('label');
                                    label_switch_recursos_publicos.className = "switch align-middle m-0";
                                    var input_witch = document.createElement("input");
                                    input_witch.type = "checkbox";
                                    check_bool = <?php echo $array_beneficiarios[$indice]['SAGBENEADMRECPUB']; ?>;
                                    check_bool ? input_witch.setAttribute('checked', true) : input_witch.removeAttribute('checked');
                                    input_witch.id = "administra_recursos_publicos[" + tabla.rows.length + "]";
                                    input_witch.name = "administra_recursos_publicos_adicional[]";
                                    label_switch_recursos_publicos.appendChild(input_witch);
                                    var span_slider = document.createElement("span");
                                    span_slider.className += "slider round";
                                    label_switch_recursos_publicos.appendChild(span_slider);
                                    columna4.appendChild(label_switch_recursos_publicos);

                                    //crear el switch para ejerce poder público
                                    var label_switch_poder_publico = document.createElement('label');
                                    label_switch_poder_publico.className = "switch align-middle m-0";
                                    var input_switch = document.createElement("input");
                                    input_switch.type = "checkbox";
                                    check_bool = <?php echo $array_beneficiarios[$indice]['SAGBENEEJEPODPUB']; ?>;
                                    check_bool ? input_switch.setAttribute('checked', true) : input_switch.removeAttribute('checked');
                                    input_switch.id = "ejerce_poder_publico[" + tabla.rows.length + "]";
                                    input_switch.name = "ejerce_poder_publico_adicional[]";
                                    label_switch_poder_publico.appendChild(input_switch);
                                    var span_slider_poder_publico = document.createElement("span");
                                    span_slider_poder_publico.className += "slider round";
                                    label_switch_poder_publico.appendChild(span_slider_poder_publico);
                                    columna5.appendChild(label_switch_poder_publico);

                                    //crear el switch para goza reconocimiento público
                                    var label_switch_reconocimiento_publico = document.createElement('label');
                                    label_switch_reconocimiento_publico.className = "switch align-middle m-0";
                                    var inpu_swit = document.createElement("input");
                                    inpu_swit.type = "checkbox";
                                    check_bool = <?php echo $array_beneficiarios[$indice]['SAGBENEGOZRECPUB']; ?>;
                                    check_bool ? inpu_swit.setAttribute('checked', true) : inpu_swit.removeAttribute('checked');
                                    inpu_swit.id = "goza_reconocimiento_publico[" + tabla.rows.length + "]";
                                    inpu_swit.name = "goza_reconocimiento_publico_adicional[]";
                                    label_switch_reconocimiento_publico.appendChild(inpu_swit);
                                    var spa_slid = document.createElement("span");
                                    spa_slid.className += "slider round";
                                    label_switch_reconocimiento_publico.appendChild(spa_slid);
                                    columna6.appendChild(label_switch_reconocimiento_publico);

                                    //crear el input para porcentaje de participación                                
                                    var input_porcentaje = document.createElement("input");
                                    input_porcentaje.type = "number";
                                    input_porcentaje.min = 0;
                                    input_porcentaje.max = 100;
                                    input_porcentaje.step = "any";
                                    input_porcentaje.placeholder = "porcentaje"
                                    input_porcentaje.value = <?php echo $array_beneficiarios[$indice]['SAGBENEPORCEPART']; ?>;
                                    input_porcentaje.id = "porcentaje[" + tabla.rows.length + "]";
                                    input_porcentaje.name = "porcentaje_adicional[]";
                                    input_porcentaje.className = "form-control form-control-sm";
                                    columna7.appendChild(input_porcentaje);
                                    //crear el input file para soporte al documento de identidad (.PDF, FOTO)
                                    /*
                                        type="file" name="archivo_soporte[0]" placeholder="cargar archivo" 
                                        class="form-control form-control-sm"
                                        accept=".png, .jpeg, .pdf"    
                                    > */
                                    //se comnenta la creación del input file para poder salir en vivo. Se seguirá trabajando posteriormente.
                                    var text_file = document.createElement('label');
                                    text_file.className += "form-label p-2";
                                    text_file.id = "texto_excel";
                                    text_file.name = "texto_excel";
                                    //link_excel_recuperado_FTP.href='ATTACHMENTS/Plantilla Relacionamiento PEP.xlsx';
                                    //link_excel_recuperado_FTP.setAttribute("download","");
                                    text_file.innerHTML = '<strong><i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #004b96; --fa-secondary-color: #004b96; -"></i> Archivo soporte cargado.&nbsp; </strong>';
                                    columna8.appendChild(text_file);
                                    //---------------------------------------------------------------------------------
                                    /* Se remueve el ícono de eliminar debido a que únicamente se está autocompletando la información de la tabla de beneficiarios.
                                    //crear el button para eliminar filas y su function:
                                    var btnEliminar = document.createElement("button");
                                    btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                    btnEliminar.className = "btn btn-outline-danger";
                                    btnEliminar.setAttribute("type", "button");
                                    
                                    btnEliminar.addEventListener('click', function() {
                                        this.parentNode.parentNode.parentNode.removeChild(this.parentNode
                                            .parentNode);
                                        //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.
                                    
                                    });
                                    //columna9.appendChild(btnEliminar);
                                    columna9.appendChild(btnEliminar); //Se adjunta el botón de "+" en la columna 8 en lugra de la 9 porque se removió temporalmente la columna del archivo.
                                    */
                                <?php }
                                ?>
                                //Desactivar los elementos del form de la sección 3:
                                var arrayInputs = form_informacion_beneficiarios.querySelectorAll("input, select, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_III");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_3 = document.getElementById('v-pills-link3-tab');
                                nav_pill_3.style.backgroundColor = '#139c49';
                                nav_pill_3.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_3.style.color = '#f7f7f7';
                            }
                            if (seccion_3_completada == '0' && seccion_3_renovacion == '1') {
                                var tabla = document.getElementById('tabla_beneficiarios');
                                tabla.deleteRow(0);
                                var bool_obligatoriedad = <?php echo $array_seccion_3['FORMOKPERSNATBENEFIN']; ?>;
                                var bool_beneficiario_final_identificado = <?php echo $array_seccion_3['FORMLOGRIDEBENEFIN']; ?>;

                                if (bool_obligatoriedad) {
                                    check_acepto_obligatoriedad_persona_natural_beneficiario_final.setAttribute('checked', '');
                                } else {
                                    check_acepto_obligatoriedad_persona_natural_beneficiario_final.removeAttribute('checked');
                                }
                                if (bool_beneficiario_final_identificado) {
                                    check_beneficiario_final_identificado.setAttribute('checked', '');
                                } else {
                                    check_beneficiario_final_identificado.removeAttribute('checked');
                                }
                                //Autocomplete de los beneficiarios dinámicos
                                <?php
                                $array_beneficiarios = devolverBeneficiariosActivosContraparte($_SESSION['user_id']);
                                for ($indice = 0; $indice < count($array_beneficiarios); $indice++) {
                                ?>
                                    var tabla = document.getElementById('tabla_beneficiarios');
                                    var fila = tabla.insertRow();
                                    fila.setAttribute('id', 'tabla_beneficiarios_fila_' + tabla.rows.length);
                                    //agregando los campos al row
                                    var columna1 = fila.insertCell(0);
                                    var columna2 = fila.insertCell(1);
                                    var columna3 = fila.insertCell(2);
                                    var columna4 = fila.insertCell(3);
                                    var columna5 = fila.insertCell(4);
                                    var columna6 = fila.insertCell(5);
                                    var columna7 = fila.insertCell(6);
                                    var columna8 = fila.insertCell(7);
                                    var columna9 = fila.insertCell(8);
                                    //creamos el input para el tipo de identificación del beneficiario
                                    var sel_tip_identi = document.createElement("select");
                                    sel_tip_identi.innerHTML = "";
                                    sel_tip_identi.innerHTML = '<option selected value ="<?php echo $array_beneficiarios[$indice]['SAGBENETIPID']; ?>" > <?php echo devolverTipoDocumento($array_beneficiarios[$indice]['SAGBENETIPID']); ?></option>';
                                    sel_tip_identi.className += ' form-control form-control-sm select-input';
                                    sel_tip_identi.id = 'tipo_id_beneficiario[' + tabla.rows.length + ']';
                                    sel_tip_identi.name = 'tipo_id_beneficiario_adicional[]';
                                    sel_tip_identi.placeholder = 'tipo de indentificación';
                                    sel_tip_identi.setAttribute("role", "listbox");
                                    columna1.appendChild(sel_tip_identi);
                                    //crear el input para el número de identificación del beneficiario
                                    var input_num_iden = document.createElement("input");
                                    input_num_iden.type = "text";
                                    input_num_iden.id = 'identificacion_beneficiario[' + tabla.rows.length + ']';
                                    input_num_iden.name = 'identificacion_beneficiario_adicional[]';
                                    input_num_iden.className += "form-control form-control-sm";
                                    input_num_iden.placeholder = 'identificación';
                                    input_num_iden.value = "<?php echo $array_beneficiarios[$indice]['SAGBENENUMIDE']; ?>";
                                    columna2.appendChild(input_num_iden);
                                    //crear el input para el nombre del beneficiario
                                    var input_nombre_benef = document.createElement("input");
                                    input_nombre_benef.type = "text";
                                    input_nombre_benef.id = 'nombre_beneficiario[' + tabla.rows.length + ']';
                                    input_nombre_benef.name = 'nombre_beneficiario_adicional[]';
                                    input_nombre_benef.className += "form-control form-control-sm";
                                    input_nombre_benef.placeholder = "nombre";
                                    input_nombre_benef.value = "<?php echo $array_beneficiarios[$indice]['SAGBENENOMBRE']; ?>";
                                    columna3.appendChild(input_nombre_benef);

                                    var check_bool;

                                    //crear el switch para administra recursos públicos
                                    var label_switch_recursos_publicos = document.createElement('label');
                                    label_switch_recursos_publicos.className = "switch align-middle m-0";
                                    var input_witch = document.createElement("input");
                                    input_witch.type = "checkbox";
                                    check_bool = <?php echo $array_beneficiarios[$indice]['SAGBENEADMRECPUB']; ?>;
                                    check_bool ? input_witch.setAttribute('checked', true) : input_witch.removeAttribute('checked');
                                    input_witch.id = "administra_recursos_publicos[" + tabla.rows.length + "]";
                                    input_witch.name = "administra_recursos_publicos_adicional[]";
                                    label_switch_recursos_publicos.appendChild(input_witch);
                                    var span_slider = document.createElement("span");
                                    span_slider.className += "slider round";
                                    label_switch_recursos_publicos.appendChild(span_slider);
                                    columna4.appendChild(label_switch_recursos_publicos);

                                    //crear el switch para ejerce poder público
                                    var label_switch_poder_publico = document.createElement('label');
                                    label_switch_poder_publico.className = "switch align-middle m-0";
                                    var input_switch = document.createElement("input");
                                    input_switch.type = "checkbox";
                                    check_bool = <?php echo $array_beneficiarios[$indice]['SAGBENEEJEPODPUB']; ?>;
                                    check_bool ? input_switch.setAttribute('checked', true) : input_switch.removeAttribute('checked');
                                    input_switch.id = "ejerce_poder_publico[" + tabla.rows.length + "]";
                                    input_switch.name = "ejerce_poder_publico_adicional[]";
                                    label_switch_poder_publico.appendChild(input_switch);
                                    var span_slider_poder_publico = document.createElement("span");
                                    span_slider_poder_publico.className += "slider round";
                                    label_switch_poder_publico.appendChild(span_slider_poder_publico);
                                    columna5.appendChild(label_switch_poder_publico);

                                    //crear el switch para goza reconocimiento público
                                    var label_switch_reconocimiento_publico = document.createElement('label');
                                    label_switch_reconocimiento_publico.className = "switch align-middle m-0";
                                    var inpu_swit = document.createElement("input");
                                    inpu_swit.type = "checkbox";
                                    check_bool = <?php echo $array_beneficiarios[$indice]['SAGBENEGOZRECPUB']; ?>;
                                    check_bool ? inpu_swit.setAttribute('checked', true) : inpu_swit.removeAttribute('checked');
                                    inpu_swit.id = "goza_reconocimiento_publico[" + tabla.rows.length + "]";
                                    inpu_swit.name = "goza_reconocimiento_publico_adicional[]";
                                    label_switch_reconocimiento_publico.appendChild(inpu_swit);
                                    var spa_slid = document.createElement("span");
                                    spa_slid.className += "slider round";
                                    label_switch_reconocimiento_publico.appendChild(spa_slid);
                                    columna6.appendChild(label_switch_reconocimiento_publico);

                                    //crear el input para porcentaje de participación                                
                                    var input_porcentaje = document.createElement("input");
                                    input_porcentaje.type = "number";
                                    input_porcentaje.min = 0;
                                    input_porcentaje.max = 100;
                                    input_porcentaje.step = "any";
                                    input_porcentaje.placeholder = "porcentaje"
                                    input_porcentaje.value = <?php echo $array_beneficiarios[$indice]['SAGBENEPORCEPART']; ?>;
                                    input_porcentaje.id = "porcentaje[" + tabla.rows.length + "]";
                                    input_porcentaje.name = "porcentaje_adicional[]";
                                    input_porcentaje.className = "form-control form-control-sm";
                                    columna7.appendChild(input_porcentaje);
                                    //crear el input file para soporte al documento de identidad (.PDF, FOTO)
                                    /*
                                        type="file" name="archivo_soporte[0]" placeholder="cargar archivo" 
                                        class="form-control form-control-sm"
                                        accept=".png, .jpeg, .pdf"    
                                    > */
                                    //se comnenta la creación del input file para poder salir en vivo. Se seguirá trabajando posteriormente.
                                    var text_file = document.createElement('label');
                                    text_file.className += "form-label p-2";
                                    text_file.id = "texto_excel";
                                    text_file.name = "texto_excel";
                                    //link_excel_recuperado_FTP.href='ATTACHMENTS/Plantilla Relacionamiento PEP.xlsx';
                                    //link_excel_recuperado_FTP.setAttribute("download","");
                                    text_file.innerHTML = '<strong><i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #004b96; --fa-secondary-color: #004b96; -"></i> Archivo soporte cargado.&nbsp; </strong>';
                                    columna8.appendChild(text_file);
                                    //---------------------------------------------------------------------------------
                                    /* Se remueve el ícono de eliminar debido a que únicamente se está autocompletando la información de la tabla de beneficiarios.
                                    //crear el button para eliminar filas y su function:
                                    var btnEliminar = document.createElement("button");
                                    btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                    btnEliminar.className = "btn btn-outline-danger";
                                    btnEliminar.setAttribute("type", "button");
                                    
                                    btnEliminar.addEventListener('click', function() {
                                        this.parentNode.parentNode.parentNode.removeChild(this.parentNode
                                            .parentNode);
                                        //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.
                                    
                                    });
                                    //columna9.appendChild(btnEliminar);
                                    columna9.appendChild(btnEliminar); //Se adjunta el botón de "+" en la columna 8 en lugra de la 9 porque se removió temporalmente la columna del archivo.
                                    */
                                <?php }
                                ?>
                            }

                            //Evento del Submit del form.
                            form_informacion_beneficiarios.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_III_completada'] = '1'; ?>
                                console.log("entró al submit 3");
                                event.preventDefault(); // Prevent the form from submitting normally
                                // Get the form data
                                var formData = new FormData(event.target);
                                let selectTiposDocumentosBen = document.querySelectorAll('select[name="tipo_id_beneficiario_adicional[]"]');
                                let inputsIdentificacionBen = document.querySelectorAll('input[name="identificacion_beneficiario_adicional[]"]');
                                let inputsNombresBen = document.querySelectorAll('input[name="nombre_beneficiario_adicional[]"]');
                                let inputsAdministraBen = document.querySelectorAll('input[name="administra_recursos_publicos_adicional[]"]');
                                let inputsEjercePoderBen = document.querySelectorAll('input[name="ejerce_poder_publico_adicional[]"]');
                                let inputsGozaReconBen = document.querySelectorAll('input[name="goza_reconocimiento_publico_adicional[]"]');
                                let inputsPorcentajeBen = document.querySelectorAll('input[name="porcentaje_adicional[]"]');
                                let inputsArchivosBen = document.querySelectorAll('input[name="archivo_soporte[]"]');

                                selectTiposDocumentosBen.forEach(select => {
                                    formData.append('tipo_id_beneficiario[]', select.value);
                                    formData.delete('tipo_id_beneficiario_adicional[]');
                                });

                                inputsIdentificacionBen.forEach(input => {
                                    formData.append('identificacion_beneficiario[]', input.value);
                                    formData.delete('identificacion_beneficiario_adicional[]');
                                });
                                inputsNombresBen.forEach(input => {
                                    //console.log(input.value+'\n');
                                    formData.append('nombre_beneficiario[]', input.value);
                                    formData.delete('nombre_beneficiario_adicional[]');
                                });

                                inputsAdministraBen.forEach(input => {
                                    if (input.checked == true) {
                                        input.value = 1;
                                    } else {
                                        input.value = 0;
                                    }
                                    //console.log(input.value+'\n');
                                    formData.append('administra_recursos_publicos[]', input.value);
                                    formData.delete('administra_recursos_publicos_adicional[]');
                                });

                                inputsEjercePoderBen.forEach(input => {
                                    if (input.checked == true) {
                                        input.value = 1;
                                    } else {
                                        input.value = 0;
                                    }
                                    formData.append('ejerce_poder_publico[]', input.value);
                                    formData.delete('ejerce_poder_publico_adicional[]');
                                });
                                inputsGozaReconBen.forEach(input => {
                                    if (input.checked == true) {
                                        input.value = 1;
                                    } else {
                                        input.value = 0;
                                    }
                                    formData.append('goza_reconocimiento_publico[]', input.value);
                                    formData.delete('goza_reconocimiento_publico_adicional[]');
                                });
                                inputsPorcentajeBen.forEach(input => {
                                    formData.append('porcentaje[]', input.value);
                                    formData.delete('porcentaje_adicional[]');
                                });
                                inputsArchivosBen.forEach(input => {
                                    formData.append('archivo_soporte[]', input.files);
                                });

                                //se crea la lógica que permita vigilar si al menos 1 check dentro de los beneficiarios finales indica que la persona goza de reconocimiento público.
                                //Para lo anterior, se crea  una variable con valor cero, y cambiará a 1 en el caso en que al menos 1 de los beneficiarios se marque verde en el check de Goza reconocimiento público.
                                var hay_al_menos_una_persona_que_es_pep = 0; //Se crea en valor cero, cambiará a 1 si al menos una persona se marca como PEP:
                                //let inputsGozaReconBen = document.querySelectorAll('input[name="goza_reconocimiento_publico_adicional[]"]');
                                inputsGozaReconBen.forEach(input => {
                                    if (input.checked == true) {
                                        hay_al_menos_una_persona_que_es_pep = 1;
                                    }
                                });
                                // Al pasar por el anterior bloque, la lógica definirá si la variable tomó el valor de 1 o si permanece en cero.
                                // A continuación, validamos si el tab #6 correspondiente a la sección #6 - Relacionamiento PEP se mostrará o no dependiendo de si existe al menos una persona marcada como PEP:
                                if (hay_al_menos_una_persona_que_es_pep) {
                                    mostrarTabRelacionamientoPEP();
                                } else {
                                    ocultarTabRelacionamientoPEP();
                                }


                                // Se inactivan los elementos input, select y button de esta sección del Form ya que van a ser enviados al submit.
                                var arrayInputs = form_informacion_beneficiarios.querySelectorAll("input, select, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });

                                boton_guardar = document.getElementById("guardar_III");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                // Mostrar spinner
                                const spinner = document.getElementById("spinnerOverlay");
                                spinner.style.display = "flex";

                                fetch('BACK/informacion_beneficiarios.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        document.getElementById("result_3").innerHTML = data; // Verificación exitosa
                                        // Realiza cualquier acción necesaria aquí

                                        var nav_pill_3 = document.getElementById('v-pills-link3-tab');
                                        nav_pill_3.style.backgroundColor = '#139c49';
                                        nav_pill_3.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                        nav_pill_3.style.color = '#f7f7f7';
                                        saveActiveTabBeforeReload();
                                        setTimeout(function() {
                                            location.reload();
                                        }, 1500);
                                    })
                                    .catch(error => {

                                        location.reload();
                                        console.error("Error:", error);
                                    });
                                //location.reload();
                            });
                        </script>
                    </div> <!-- End of Tab pannel 3-->
                    <div class="tab-pane fade" id="v-pills-link4" role="tabpanel" aria-labelledby="v-pills-link4-tab">
                        <!-- Tab pannel 4-->
                        <form id="informacion_financiera">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group text-center justify-content-center ">
                                    <div class="form-group p-2 col-12 text-center">
                                        <br>
                                        <br>
                                        <p>
                                            Por favor diligenciar los valores solicitados sin separar los miles ni los millones. Solamente utilice el símbolo coma (,) para separar los decimales.
                                            <br>Ejemplo: el valor 4.123'456.789,99 se ingresaría así: 4123456789,99
                                        </p>
                                        <br>
                                        <h5>Balance (Pesos Colombianos COP)</h5><br>
                                    </div>
                                    <div class="form-group p-2 col-3 ">
                                        <label class="form-label select-label" for="activos">Total activos (A)</label>
                                        <input type="number" name="activos" min="0" value="0" step="any" id="activos" class="form-control" required>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label select-label" for="pasivos">Total pasivos (B)</label>
                                        <input type="number" name="pasivos" min="0" value="0" step="any" id="pasivos" class="form-control" required>
                                    </div>
                                    <div class="form-group p-2 col-3" id="div_patrimonio">
                                        <label class="form-label select-label" for="patrimonio" disabled>Total Patrimonio (A -
                                            B)</label>
                                        <input type="number" name="patrimonio" min="0" value="0" step="any" id="patrimonio"
                                            class="form-control" readonly=true>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group text-center text-center justify-content-center">
                                    <div class="form-group p-2 col-12 text-center">
                                        <h5>Ingresos (Pesos Colombianos COP)</h5><br>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label select-label" for="ingresos">Ingresos (mensuales)</label>
                                        <input type="number" name="ingresos" min="0" value="0" step="any" id="ingresos"
                                            class="form-control" required>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label select-label" for="egresos">Egresos (mensuales)</label>
                                        <input type="number" name="egresos" min="0" value="0" step="any" id="egresos" class="form-control" required>
                                    </div>
                                    <div class="form-group p-2 col-3">
                                        <label class="form-label select-label" for="otros_ingresos">Otros ingresos Mensuales</label>
                                        <input type="number" name="otros_ingresos" min="0" value="0" step="any" id="otros_ingresos"
                                            class="form-control" required>
                                    </div>
                                </div>
                                <div class="input-group text-center  justify-content-center">
                                    <div class="form-group p-2 col-9 text-center">
                                        <label class="form-label select-label" for="concepto_otros_ingresos">Concepto de "Otros
                                            ingresos"</label>
                                        <textarea type="text" name="concepto_otros_ingresos" id="concepto_otros_ingresos" required
                                            placeholder="explique el concepto de dichos ingresos" class="form-control"></textarea>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-middle col-offspan-3">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_IV">
                                            Guardar Avance
                                        </button>
                                        <!-- <pre id="result_4"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </div> <!-- End of Tab pannel -->
                    <script type="text/javascript">
                        var activos = document.getElementById("activos");
                        var pasivos = document.getElementById("pasivos");
                        var patrimonio = document.getElementById("patrimonio");
                        var diferencia = 0;

                        activos.addEventListener('change', function() {
                            diferencia = activos.value - pasivos.value;
                            patrimonio.value = diferencia;
                        });
                        pasivos.addEventListener('change', function() {
                            diferencia = activos.value - pasivos.value;
                            patrimonio.value = diferencia;
                        });

                        var ingresos_mensuales = document.getElementById("ingresos");
                        var egresos_mensuales = document.getElementById("egresos");
                        var otros_ingresos = document.getElementById("otros_ingresos");
                        var concepto_otros_ingresos = document.getElementById("concepto_otros_ingresos");
                        var boton_guard = document.getElementById("guardar_IV");
                        var form_informacion_financiera = document.getElementById('informacion_financiera');

                        //----------------------------------------------------------
                        //Autocomplete de la sección 4 en caso de que ya esté diligenciada.

                        var seccion_4_completada = <?php echo $array_secciones['FORMCOMPLET_4']; ?>;
                        //Renovacion e la sección 1:
                        var seccion_4_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                        if (seccion_4_completada) {
                            activos.value = <?php echo $array_seccion_4['FORMTOTACTIVOS']; ?>;
                            pasivos.value = <?php echo $array_seccion_4['FORMTOTPASIVOS']; ?>;
                            patrimonio.value = <?php echo $array_seccion_4['FORMTOTPATRIM']; ?>;

                            ingresos_mensuales.value = <?php echo $array_seccion_4['FORMINGREMENS']; ?>;
                            egresos_mensuales.value = <?php echo $array_seccion_4['FORMEGREMENS']; ?>;
                            otros_ingresos.value = <?php echo $array_seccion_4['FORMOTROSINGRE']; ?>;
                            concepto_otros_ingresos.value = '<?php echo preg_replace("/[\r\n]+/", " ", preg_replace("/<br\s*\/?>/i", " ", $array_seccion_4['FORMCONCEPOTRINGRE'])); ?>';

                            //Desactivar los elementos del form de la sección 4:
                            var arrayInputs = form_informacion_financiera.querySelectorAll("input, textarea, button");
                            arrayInputs.forEach(function(element) {
                                element.disabled = true; // To disable
                            });
                            boton_guardar = document.getElementById("guardar_IV");
                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                            boton_guardar.className = " btn btn-success ";
                            boton_guardar.disabled = true;
                            //Aplicamos el estilo verde a la sección que está completada:
                            var nav_pill_4 = document.getElementById('v-pills-link4-tab');
                            nav_pill_4.style.backgroundColor = '#139c49';
                            nav_pill_4.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                            nav_pill_4.style.color = '#f7f7f7';
                        }
                        if (seccion_4_completada == '0' && seccion_4_renovacion == '1') {
                            activos.value = <?php echo $array_seccion_4['FORMTOTACTIVOS']; ?>;
                            pasivos.value = <?php echo $array_seccion_4['FORMTOTPASIVOS']; ?>;
                            patrimonio.value = <?php echo $array_seccion_4['FORMTOTPATRIM']; ?>;

                            ingresos_mensuales.value = <?php echo $array_seccion_4['FORMINGREMENS']; ?>;
                            egresos_mensuales.value = <?php echo $array_seccion_4['FORMEGREMENS']; ?>;
                            otros_ingresos.value = <?php echo $array_seccion_4['FORMOTROSINGRE']; ?>;
                            concepto_otros_ingresos.value = '<?php echo preg_replace("/[\r\n]+/", " ", preg_replace("/<br\s*\/?>/i", " ", $array_seccion_4['FORMCONCEPOTRINGRE'])); ?>';

                        }
                        //Evento del Submit del form 4.
                        form_informacion_financiera.addEventListener('submit', function(event) {
                            event.preventDefault();
                            console.log('entró al submit 4');
                            <?php $_SESSION['seccion_IV_completada'] = '1'; ?>
                            var formData = new FormData(event.target);
                            var arrayInputs = form_informacion_financiera.querySelectorAll("input");
                            arrayInputs.forEach(function(element) {
                                element.disabled = true; // To disable
                            });
                            boton_guardar = document.getElementById("guardar_IV");
                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                            boton_guardar.className = " btn btn-success ";
                            boton_guardar.disabled = true;

                            // Mostrar spinner
                            const spinner = document.getElementById("spinnerOverlay");
                            spinner.style.display = "flex";

                            fetch('BACK/informacion_financiera.php', {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(response => response.text())
                                .then(data => {
                                    //document.getElementById("result_4").innerHTML = data;
                                    var nav_pill_4 = document.getElementById('v-pills-link4-tab');
                                    nav_pill_4.style.backgroundColor = '#139c49';
                                    nav_pill_4.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                    nav_pill_4.style.color = '#f7f7f7';
                                    saveActiveTabBeforeReload();
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1500);
                                })
                                .catch(error => {
                                    console.error("Error:", error);
                                });


                        });
                    </script>
                    <div class="tab-pane fade" id="v-pills-link5" role="tabpanel" aria-labelledby="v-pills-link5-tab">
                        <!-- Tab pannel 5-->
                        <form id="operaciones_internacionales">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group text-center  align-middle">
                                    <div class="form-group p-2 col-12 ">
                                        <br>
                                        <h5>Operaciones Internacionales</h5><br>
                                    </div>
                                </div>
                                <div class="input-group text-center  align-middle">
                                    <div class="form-group p-2 col-4">
                                        <label class="form-label row px-5" for="label1">¿Realiza operaciones en moneda
                                            extranjera?</label>
                                        <label class="form-label p-2 mx-0" id="label1">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="realiza_operaciones_moneda_extranjera" id='realiza_operaciones_moneda_extranjera'>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                    <div class="form-group p-2 pl-4 col-5 justify-content-right">
                                        <label class="form-label select-label" for="select_operacion_moneda_extranjera">¿Qué
                                            operación realiza en moneda extranjera?</label>
                                        <select name="tipo_operacion_moneda_extranjera" id="select_operacion_moneda_extranjera"
                                            class="form-control select-input" role="listbox" required>
                                            <option value="0"> Ninguna </option>
                                            <option value="1"> Exportaciones </option>
                                            <option value="2"> Importaciones </option>
                                            <option value="3"> Transferencias </option>
                                            <option value="4"> Inversiones </option>
                                            <option value="5"> Producto financiero en el exterior </option>
                                            <option value="6"> Otra </option>
                                        </select>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group text-center  align-middle">
                                    <div class="form-group p-2 col-12 text-center">
                                        <br>
                                        <h5>Listado de cuentas en el exterior</h5><br>
                                        <table class="p-2 table table-hover">
                                            <thead>
                                                <tr class="align-middle">
                                                    <th scope="col">Tipo producto</th>
                                                    <th scope="col">Identificación o Número del producto</th>
                                                    <th scope="col">Entidad</th>
                                                    <th scope="col">Monto (valor)</th>
                                                    <th scope="col">Moneda</th>
                                                    <th scope="col">País</th>
                                                    <th scope="col">Ciudad</th>
                                                    <th scope="col">
                                                        <button type="button" name="agregar_3"
                                                            onclick="agregarFilaProductos(this.id)"
                                                            class="btn btn-outline-success"> Agregar
                                                            <i class="fas fa-plus fa-beat fa-sm py-1"></i>
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabla_productos">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    function agregarFilaProductos(id) {
                                        var tabla = document.getElementById('tabla_productos');
                                        var fila = tabla.insertRow();
                                        fila.setAttribute('id', 'tabla_productos_fila_' + tabla.rows.length);
                                        //agregando los campos al row
                                        var celda1 = fila.insertCell(0);
                                        var celda2 = fila.insertCell(1);
                                        var celda3 = fila.insertCell(2);
                                        var celda4 = fila.insertCell(3);
                                        var celda5 = fila.insertCell(4);
                                        var celda6 = fila.insertCell(5);
                                        var celda7 = fila.insertCell(6);
                                        var celda8 = fila.insertCell(7);
                                        //creando el input para el tipo de producto
                                        var tipoProd = document.createElement("input");
                                        tipoProd.type = 'text';
                                        tipoProd.id = 'tipo_producto[' + tabla.rows.length + ']';
                                        tipoProd.name = 'tipo_producto[]';
                                        tipoProd.className = "form-control form-control-sm";
                                        tipoProd.placeholder = "tipo de producto";
                                        tipoProd.setAttribute('required', true);
                                        celda1.appendChild(tipoProd);
                                        //creando el input para la identificación del producto
                                        var idenProd = document.createElement("input");
                                        idenProd.type = 'text';
                                        idenProd.id = 'identificacion_producto[' + tabla.rows.length + ']';
                                        idenProd.name = 'identificacion_producto[]';
                                        idenProd.className = "form-control form-control-sm";
                                        idenProd.placeholder = "identificación";
                                        idenProd.setAttribute('required', true);
                                        celda2.appendChild(idenProd);
                                        //creando el input para la entidad
                                        var entiProd = document.createElement("input");
                                        entiProd.type = 'text';
                                        entiProd.id = 'entidad_producto[' + tabla.rows.length + ']';
                                        entiProd.name = 'entidad_producto[]';
                                        entiProd.className = "form-control form-control-sm";
                                        entiProd.placeholder = "entidad";
                                        entiProd.setAttribute('required', true);
                                        celda3.appendChild(entiProd);
                                        //creando el input para el monto o cuantía del producto
                                        var montoProd = document.createElement("input");
                                        montoProd.type = 'number';
                                        montoProd.step = 'any'
                                        montoProd.id = 'monto_producto[' + tabla.rows.length + ']';
                                        montoProd.name = 'monto_producto[]';
                                        montoProd.className = "form-control form-control-sm";
                                        montoProd.value = "0";
                                        montoProd.min = "0";
                                        montoProd.setAttribute('required', true);
                                        celda4.appendChild(montoProd);
                                        //creando el input para el tipo de moneda
                                        var tipMonProd = document.createElement("input");
                                        tipMonProd.type = 'text';
                                        tipMonProd.id = 'moneda[' + tabla.rows.length + ']';
                                        tipMonProd.name = 'moneda[]';
                                        tipMonProd.className = "form-control form-control-sm";
                                        tipMonProd.placeholder = "moneda";
                                        tipMonProd.setAttribute('required', true);
                                        celda5.appendChild(tipMonProd);
                                        //creando el input para el pais
                                        var paisProd = document.createElement("input");
                                        paisProd.type = 'text';
                                        paisProd.id = 'pais[' + tabla.rows.length + ']';
                                        paisProd.name = 'pais[]';
                                        paisProd.className = "form-control form-control-sm";
                                        paisProd.placeholder = "país";
                                        paisProd.setAttribute('required', true);
                                        celda6.appendChild(paisProd);
                                        //creando el input para la ciudad del producto
                                        var ciudProd = document.createElement("input");
                                        ciudProd.type = 'text';
                                        ciudProd.id = 'ciudad_producto[' + tabla.rows.length + ']';
                                        ciudProd.name = 'ciudad_producto[]';
                                        ciudProd.className = "form-control form-control-sm";
                                        ciudProd.placeholder = "ciudad";
                                        ciudProd.setAttribute('required', true);
                                        celda7.appendChild(ciudProd);
                                        //creando el boton para eliminar filas
                                        var btnEliminar = document.createElement("button");
                                        btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                        btnEliminar.className = "btn btn-outline-danger";
                                        btnEliminar.setAttribute("type", "button");
                                        btnEliminar.addEventListener('click', function() {
                                            this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode);
                                            //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.                                    
                                        });
                                        celda8.appendChild(btnEliminar);
                                    };
                                </script>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-middle col-offspan-3">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning" id="guardar_V">
                                            Guardar Avance
                                        </button>
                                        <!-- <pre id="result_5"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <script type="text/javascript">
                            var form_operaciones_internacionales = document.getElementById('operaciones_internacionales');
                            //----------------------------------------------------------
                            //Autocomplete de la sección 5 en caso de que ya esté diligenciada.

                            var seccion_5_completada = <?php echo $array_secciones['FORMCOMPLET_5']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_5_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;
                            if (seccion_5_completada) {
                                var check_operaciones_moneda_extranjera = document.getElementById('realiza_operaciones_moneda_extranjera');
                                var select_tipo_operacion_moneda_extranjera = document.getElementById('select_operacion_moneda_extranjera');

                                var bool_tiene_operaciones_internacionales = <?php echo $array_seccion_5['FORMOPERMONEXT']; ?>;
                                if (bool_tiene_operaciones_internacionales) {
                                    check_operaciones_moneda_extranjera.setAttribute('checked', true);
                                } else {
                                    check_operaciones_moneda_extranjera.removeAttribute('checked');
                                }
                                select_tipo_operacion_moneda_extranjera.innerHTML = "";
                                select_tipo_operacion_moneda_extranjera.innerHTML = '<option selected value ="<?php echo $array_seccion_5['FORMTIPOPERMONEXT']; ?>" > <?php echo devolverTipoOperacionInternacional($array_seccion_5['FORMTIPOPERMONEXT']); ?></option>';
                                //Autocomplete de las operaciones internacionales dinámicas
                                <?php
                                $array_operaciones_internacionales = devolverOperacionesInternacionalesActivasContraparte($_SESSION['user_id']);
                                for ($indice = 0; $indice < count($array_operaciones_internacionales); $indice++) {
                                ?>
                                    var tabla = document.getElementById('tabla_productos');
                                    var fila = tabla.insertRow();
                                    fila.setAttribute('id', 'tabla_productos_fila_' + tabla.rows.length);
                                    //agregando los campos al row
                                    var celda1 = fila.insertCell(0);
                                    var celda2 = fila.insertCell(1);
                                    var celda3 = fila.insertCell(2);
                                    var celda4 = fila.insertCell(3);
                                    var celda5 = fila.insertCell(4);
                                    var celda6 = fila.insertCell(5);
                                    var celda7 = fila.insertCell(6);
                                    var celda8 = fila.insertCell(7);
                                    //creando el input para el tipo de producto
                                    var tipoProd = document.createElement("input");
                                    tipoProd.type = 'text';
                                    tipoProd.id = 'tipo_producto[' + tabla.rows.length + ']';
                                    tipoProd.name = 'tipo_producto[]';
                                    tipoProd.className = "form-control form-control-sm";
                                    tipoProd.placeholder = "tipo de producto";
                                    tipoProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPETIPPROD']; ?>";
                                    celda1.appendChild(tipoProd);
                                    //creando el input para la identificación del producto
                                    var idenProd = document.createElement("input");
                                    idenProd.type = 'text';
                                    idenProd.id = 'identificacion_producto[' + tabla.rows.length + ']';
                                    idenProd.name = 'identificacion_producto[]';
                                    idenProd.className = "form-control form-control-sm";
                                    idenProd.placeholder = "identificación";
                                    idenProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEIDPROD']; ?>";
                                    celda2.appendChild(idenProd);
                                    //creando el input para la entidad
                                    var entiProd = document.createElement("input");
                                    entiProd.type = 'text';
                                    entiProd.id = 'entidad_producto[' + tabla.rows.length + ']';
                                    entiProd.name = 'entidad_producto[]';
                                    entiProd.className = "form-control form-control-sm";
                                    entiProd.placeholder = "entidad";
                                    entiProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEENTIDAD']; ?>";
                                    celda3.appendChild(entiProd);
                                    //creando el input para el monto o cuantía del producto
                                    var montoProd = document.createElement("input");
                                    montoProd.type = 'number';
                                    montoProd.step = 'any'
                                    montoProd.id = 'monto_producto[' + tabla.rows.length + ']';
                                    montoProd.name = 'monto_producto[]';
                                    montoProd.className = "form-control form-control-sm";
                                    montoProd.value = "0";
                                    montoProd.min = "0";
                                    montoProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEMONTO']; ?>";
                                    celda4.appendChild(montoProd);
                                    //creando el input para el tipo de moneda
                                    var tipMonProd = document.createElement("input");
                                    tipMonProd.type = 'text';
                                    tipMonProd.id = 'moneda[' + tabla.rows.length + ']';
                                    tipMonProd.name = 'moneda[]';
                                    tipMonProd.className = "form-control form-control-sm";
                                    tipMonProd.placeholder = "moneda";
                                    tipMonProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEMONEDA']; ?>";
                                    celda5.appendChild(tipMonProd);
                                    //creando el input para el pais
                                    var paisProd = document.createElement("input");
                                    paisProd.type = 'text';
                                    paisProd.id = 'pais[' + tabla.rows.length + ']';
                                    paisProd.name = 'pais[]';
                                    paisProd.className = "form-control form-control-sm";
                                    paisProd.placeholder = "país";
                                    paisProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEPAIS']; ?>";
                                    celda6.appendChild(paisProd);
                                    //creando el input para la ciudad del producto
                                    var ciudProd = document.createElement("input");
                                    ciudProd.type = 'text';
                                    ciudProd.id = 'ciudad_producto[' + tabla.rows.length + ']';
                                    ciudProd.name = 'ciudad_producto[]';
                                    ciudProd.className = "form-control form-control-sm";
                                    ciudProd.placeholder = "ciudad";
                                    ciudProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPECIUDAD']; ?>";
                                    celda7.appendChild(ciudProd);
                                    //creando el boton para eliminar filas
                                    var btnEliminar = document.createElement("button");
                                    btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                    btnEliminar.className = "btn btn-outline-danger";
                                    btnEliminar.setAttribute("type", "button");
                                    btnEliminar.addEventListener('click', function() {
                                        this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode);
                                        //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.                                    
                                    });
                                    celda8.appendChild(btnEliminar);
                                <?php }
                                ?>
                                //Desactivar los elementos del form de la sección 5:
                                var arrayInputs = form_operaciones_internacionales.querySelectorAll("input, select, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_V");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_5 = document.getElementById('v-pills-link5-tab');
                                nav_pill_5.style.backgroundColor = '#139c49';
                                nav_pill_5.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_5.style.color = '#f7f7f7';
                            }
                            if (seccion_5_completada == '0' && seccion_5_renovacion == '1') {
                                var check_operaciones_moneda_extranjera = document.getElementById('realiza_operaciones_moneda_extranjera');
                                var select_tipo_operacion_moneda_extranjera = document.getElementById('select_operacion_moneda_extranjera');

                                var bool_tiene_operaciones_internacionales = <?php echo $array_seccion_5['FORMOPERMONEXT']; ?>;
                                if (bool_tiene_operaciones_internacionales) {
                                    check_operaciones_moneda_extranjera.setAttribute('checked', true);
                                } else {
                                    check_operaciones_moneda_extranjera.removeAttribute('checked');
                                }
                                //select_tipo_operacion_moneda_extranjera.innerHTML = "";
                                select_tipo_operacion_moneda_extranjera.value = <?php echo $array_seccion_5['FORMTIPOPERMONEXT']; ?>;
                                //Autocomplete de las operaciones internacionales dinámicas
                                <?php
                                $array_operaciones_internacionales = devolverOperacionesInternacionalesActivasContraparte($_SESSION['user_id']);
                                for ($indice = 0; $indice < count($array_operaciones_internacionales); $indice++) {
                                ?>
                                    var tabla = document.getElementById('tabla_productos');
                                    var fila = tabla.insertRow();
                                    fila.setAttribute('id', 'tabla_productos_fila_' + tabla.rows.length);
                                    //agregando los campos al row
                                    var celda1 = fila.insertCell(0);
                                    var celda2 = fila.insertCell(1);
                                    var celda3 = fila.insertCell(2);
                                    var celda4 = fila.insertCell(3);
                                    var celda5 = fila.insertCell(4);
                                    var celda6 = fila.insertCell(5);
                                    var celda7 = fila.insertCell(6);
                                    var celda8 = fila.insertCell(7);
                                    //creando el input para el tipo de producto
                                    var tipoProd = document.createElement("input");
                                    tipoProd.type = 'text';
                                    tipoProd.id = 'tipo_producto[' + tabla.rows.length + ']';
                                    tipoProd.name = 'tipo_producto[]';
                                    tipoProd.className = "form-control form-control-sm";
                                    tipoProd.placeholder = "tipo de producto";
                                    tipoProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPETIPPROD']; ?>";
                                    celda1.appendChild(tipoProd);
                                    //creando el input para la identificación del producto
                                    var idenProd = document.createElement("input");
                                    idenProd.type = 'text';
                                    idenProd.id = 'identificacion_producto[' + tabla.rows.length + ']';
                                    idenProd.name = 'identificacion_producto[]';
                                    idenProd.className = "form-control form-control-sm";
                                    idenProd.placeholder = "identificación";
                                    idenProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEIDPROD']; ?>";
                                    celda2.appendChild(idenProd);
                                    //creando el input para la entidad
                                    var entiProd = document.createElement("input");
                                    entiProd.type = 'text';
                                    entiProd.id = 'entidad_producto[' + tabla.rows.length + ']';
                                    entiProd.name = 'entidad_producto[]';
                                    entiProd.className = "form-control form-control-sm";
                                    entiProd.placeholder = "entidad";
                                    entiProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEENTIDAD']; ?>";
                                    celda3.appendChild(entiProd);
                                    //creando el input para el monto o cuantía del producto
                                    var montoProd = document.createElement("input");
                                    montoProd.type = 'number';
                                    montoProd.step = 'any'
                                    montoProd.id = 'monto_producto[' + tabla.rows.length + ']';
                                    montoProd.name = 'monto_producto[]';
                                    montoProd.className = "form-control form-control-sm";
                                    montoProd.value = "0";
                                    montoProd.min = "0";
                                    montoProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEMONTO']; ?>";
                                    celda4.appendChild(montoProd);
                                    //creando el input para el tipo de moneda
                                    var tipMonProd = document.createElement("input");
                                    tipMonProd.type = 'text';
                                    tipMonProd.id = 'moneda[' + tabla.rows.length + ']';
                                    tipMonProd.name = 'moneda[]';
                                    tipMonProd.className = "form-control form-control-sm";
                                    tipMonProd.placeholder = "moneda";
                                    tipMonProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEMONEDA']; ?>";
                                    celda5.appendChild(tipMonProd);
                                    //creando el input para el pais
                                    var paisProd = document.createElement("input");
                                    paisProd.type = 'text';
                                    paisProd.id = 'pais[' + tabla.rows.length + ']';
                                    paisProd.name = 'pais[]';
                                    paisProd.className = "form-control form-control-sm";
                                    paisProd.placeholder = "país";
                                    paisProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPEPAIS']; ?>";
                                    celda6.appendChild(paisProd);
                                    //creando el input para la ciudad del producto
                                    var ciudProd = document.createElement("input");
                                    ciudProd.type = 'text';
                                    ciudProd.id = 'ciudad_producto[' + tabla.rows.length + ']';
                                    ciudProd.name = 'ciudad_producto[]';
                                    ciudProd.className = "form-control form-control-sm";
                                    ciudProd.placeholder = "ciudad";
                                    ciudProd.value = "<?php echo $array_operaciones_internacionales[$indice]['SAGOPECIUDAD']; ?>";
                                    celda7.appendChild(ciudProd);
                                    //creando el boton para eliminar filas
                                    var btnEliminar = document.createElement("button");
                                    btnEliminar.innerHTML = '<i class="fas fa-trash fa-beat" ></i>';
                                    btnEliminar.className = "btn btn-outline-danger";
                                    btnEliminar.setAttribute("type", "button");
                                    btnEliminar.addEventListener('click', function() {
                                        this.parentNode.parentNode.parentNode.removeChild(this.parentNode.parentNode);
                                        //boton.td.tr.tbody->remover(boton.td.tr) Se escala hasta el TBODY para poder eliminar el TR que contiene la línea del botón presionado.                                    
                                    });
                                    celda8.appendChild(btnEliminar);
                                <?php }
                                ?>
                            }

                            //Evento del Submit del form 5.
                            form_operaciones_internacionales.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_V_completada'] = '1'; ?>
                                console.log("entró al submit 5");
                                event.preventDefault(); // Prevent the form from submitting normally
                                // Get the form data
                                var formData = new FormData(event.target);

                                let inputsTipoProducto = document.querySelectorAll('input[name="tipo_producto[]"]');
                                let inputsIdProducto = document.querySelectorAll('input[name="identificacion_producto[]"]');
                                let inputsEntidad = document.querySelectorAll('input[name="entidad_producto[]"]');
                                let inputsMonto = document.querySelectorAll('input[name="monto_producto[]"]');
                                let inputsMoneda = document.querySelectorAll('input[name="moneda[]"]');
                                let inputsPais = document.querySelectorAll('input[name="pais[]"]');
                                let inputsCiudad = document.querySelectorAll('input[name="ciudad_producto[]"]');



                                var arrayInputs = form_operaciones_internacionales.querySelectorAll("input, select, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });

                                boton_guardar = document.getElementById("guardar_V");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;

                                // Mostrar spinner
                                const spinner = document.getElementById("spinnerOverlay");
                                spinner.style.display = "flex";

                                fetch('BACK/operaciones_internacionales.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        //document.getElementById("result_5").innerHTML = data; // Verificación exitosa                                   
                                        var nav_pill_5 = document.getElementById('v-pills-link5-tab');
                                        nav_pill_5.style.backgroundColor = '#139c49';
                                        nav_pill_5.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                        nav_pill_5.style.color = '#f7f7f7';
                                        saveActiveTabBeforeReload();
                                        setTimeout(function() {
                                            location.reload();
                                        }, 1500);

                                    })
                                    .catch(error => {
                                        console.error("Error:", error);
                                    });

                            });
                        </script>
                    </div> <!-- End of Tab pannel -->
                    <div class="tab-pane fade" id="v-pills-link6" role="tabpanel" aria-labelledby="v-pills-link6-tab">
                        <!-- Tab pannel 6-->
                        <form id="relacionamiento_PEP" encoding="multipart/form-data">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group justify-middle text-center justify-content-center" id="input_group_relacionamiento_pep"><!--   -->
                                    <div class="form-group p-2 col-12">
                                        <div class='justify-middle text-center justify-content-center p-3'> <!--  -->
                                            <br>
                                            <label class="form-label col-12" id="texto_revisor_fiscal" for="label_pep">
                                                <strong> ¿Existe una relación entre una <strong> Persona Políticamente Expuesta? </strong> y su empresa? </strong>
                                            </label>
                                            <label class="form-label p-2 m-0" id="label_pep">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="check_tiene_relacion_pep"
                                                    id='check_tiene_relacion_pep'>
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                        <br>
                                    </div>
                                </div>
                                <br>
                                <script type="text/javascript">
                                    var check_tiene_relacion_pep = document.getElementById('check_tiene_relacion_pep');
                                    var input_group_relacionamiento_pep = document.getElementById('input_group_relacionamiento_pep');

                                    check_tiene_relacion_pep.addEventListener('change', (event) => {
                                        if (check_tiene_relacion_pep.checked) {
                                            var form_group_pep_1 = document.createElement('div');
                                            form_group_pep_1.id = "form_group_pep_1";
                                            form_group_pep_1.className += 'form-group p-2 col-5';

                                            var link_plantilla_excel = document.createElement('a');
                                            link_plantilla_excel.className += "form-label p-2";
                                            link_plantilla_excel.id = "plantilla_excel";
                                            link_plantilla_excel.name = "plantilla_excel";
                                            link_plantilla_excel.href = 'ATTACHMENTS/Plantilla Relacionamiento PEP.xlsx';
                                            link_plantilla_excel.setAttribute("download", "");
                                            link_plantilla_excel.innerHTML = 'Click aquí para descargar la plantilla diligenciable de <br><strong><i class="fas fa-file-excel fa-lg" style="color: #004b96;"></i> Relacionamiento PEP</strong>';
                                            form_group_pep_1.appendChild(link_plantilla_excel);
                                            input_group_relacionamiento_pep.appendChild(form_group_pep_1);

                                            var form_group_pep_2 = document.createElement('div');
                                            form_group_pep_2.id = "form_group_pep_2";
                                            form_group_pep_2.className += 'form-group col-6';

                                            var label_cargar_archivo = document.createElement('label');
                                            label_cargar_archivo.setAttribute("for", "cargar_excel_diligenciado");
                                            label_cargar_archivo.className += "form-label";
                                            label_cargar_archivo.innerHTML = "Una vez diligenciado, cargue el archivo aquí:";
                                            form_group_pep_2.appendChild(label_cargar_archivo);
                                            var input_cargar_archivo = document.createElement('input');
                                            input_cargar_archivo.type = "file";
                                            input_cargar_archivo.setAttribute("accept", ".xlsx");
                                            input_cargar_archivo.id = "cargar_excel_diligenciado";
                                            input_cargar_archivo.name = "cargar_excel_diligenciado";
                                            input_cargar_archivo.placeholder = "Cargar Excel Diligenciado";
                                            input_cargar_archivo.className += "form-control";
                                            input_cargar_archivo.required = true;
                                            form_group_pep_2.appendChild(input_cargar_archivo);
                                            input_group_relacionamiento_pep.appendChild(form_group_pep_2);
                                        } else {
                                            input_group_relacionamiento_pep.removeChild(document.getElementById('form_group_pep_1'));
                                            input_group_relacionamiento_pep.removeChild(document.getElementById('form_group_pep_2'));
                                        }
                                    });
                                </script>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-center">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_VI">
                                            <strong> Guardar Avance </strong>
                                        </button>
                                        <!-- <pre id="result_6"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <script type="text/javascript">
                            var form_relacionamiento_PEP = document.getElementById('relacionamiento_PEP');
                            //Autocargado de los campos cuando se detecta que la sección 6 ya está completada:
                            var seccion_6_completada = <?php echo $array_secciones['FORMCOMPLET_6']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_6_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                            if (seccion_6_completada == '1') {
                                var check_persona_tiene_relacion_pep = document.getElementById('check_tiene_relacion_pep');
                                var input_group_relacionamiento_pep = document.getElementById('input_group_relacionamiento_pep');

                                var bool_checkeado_relacionamiento_pep = <?php echo $array_seccion_6['FORMTIENERELPEP']; ?>;
                                if (bool_checkeado_relacionamiento_pep) {
                                    check_persona_tiene_relacion_pep.setAttribute('checked', '');
                                    var form_group_pep_1 = document.createElement('div');
                                    form_group_pep_1.id = "form_group_pep_1";
                                    form_group_pep_1.className += 'form-group p-2 col-5';

                                    var link_excel_recuperado_FTP = document.createElement('label');
                                    link_excel_recuperado_FTP.className += "form-label p-2";
                                    link_excel_recuperado_FTP.id = "texto_excel";
                                    link_excel_recuperado_FTP.name = "texto_excel";
                                    //link_excel_recuperado_FTP.href='ATTACHMENTS/Plantilla Relacionamiento PEP.xlsx';
                                    //link_excel_recuperado_FTP.setAttribute("download","");
                                    link_excel_recuperado_FTP.innerHTML = '<strong><i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #004b96; --fa-secondary-color: #004b96; -"></i> Formato PEP diligenciado y cargado.&nbsp; </strong>';
                                    form_group_pep_1.appendChild(link_excel_recuperado_FTP);
                                    input_group_relacionamiento_pep.appendChild(form_group_pep_1);

                                } else {
                                    check_persona_tiene_relacion_pep.removeAttribute('checked');
                                }
                                //Desactivamos los elementos del Form que fueron autocompletados:
                                var arrayInputs = form_relacionamiento_PEP.querySelectorAll("input, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_VI");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_6 = document.getElementById('v-pills-link6-tab');
                                nav_pill_6.style.backgroundColor = '#139c49';
                                nav_pill_6.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_6.style.color = '#f7f7f7';

                            }
                            if (seccion_6_completada == '0' && seccion_6_renovacion == '1') {
                                var check_persona_tiene_relacion_pep = document.getElementById('check_tiene_relacion_pep');
                                var input_group_relacionamiento_pep = document.getElementById('input_group_relacionamiento_pep');

                                var bool_checkeado_relacionamiento_pep = <?php echo $array_seccion_6['FORMTIENERELPEP']; ?>;
                                if (bool_checkeado_relacionamiento_pep) {
                                    check_persona_tiene_relacion_pep.setAttribute('checked', '');
                                    var form_group_pep_1 = document.createElement('div');
                                    form_group_pep_1.id = "form_group_pep_1";
                                    form_group_pep_1.className += 'form-group p-2 col-5';

                                    var link_excel_recuperado_FTP = document.createElement('label');
                                    link_excel_recuperado_FTP.className += "form-label p-2";
                                    link_excel_recuperado_FTP.id = "texto_excel";
                                    link_excel_recuperado_FTP.name = "texto_excel";
                                    //link_excel_recuperado_FTP.href='ATTACHMENTS/Plantilla Relacionamiento PEP.xlsx';
                                    //link_excel_recuperado_FTP.setAttribute("download","");
                                    link_excel_recuperado_FTP.innerHTML = '<strong><i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #004b96; --fa-secondary-color: #004b96; -"></i> Formato PEP diligenciado y cargado.&nbsp; </strong>';
                                    form_group_pep_1.appendChild(link_excel_recuperado_FTP);
                                    input_group_relacionamiento_pep.appendChild(form_group_pep_1);

                                } else {
                                    check_persona_tiene_relacion_pep.removeAttribute('checked');
                                }

                            }
                            //Evento Submit del form de la sección 8.
                            form_relacionamiento_PEP.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_VI_completada'] = '1'; ?>
                                event.preventDefault(); // Prevent the form from submitting normally
                                console.log("entró al submit 6");
                                // Get the form data
                                var formData = new FormData(event.target);
                                //formData.append(document.getElementById('cargar_excel_diligenciado'));

                                //Desactivamos los elementos del Form que fueron autocompletados:
                                var arrayInputs = form_relacionamiento_PEP.querySelectorAll("input, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_VI");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;

                                // Mostrar spinner
                                const spinner = document.getElementById("spinnerOverlay");
                                spinner.style.display = "flex";
                                // Send the form data to server
                                fetch('BACK/relacionamiento_pep.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        //document.getElementById("result_6").innerHTML = data; // Verificación exitosa
                                        // Realiza cualquier acción necesaria aquí

                                        var nav_pill_6 = document.getElementById('v-pills-link6-tab');
                                        nav_pill_6.style.backgroundColor = '#139c49';
                                        nav_pill_6.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                        nav_pill_6.style.color = '#f7f7f7';
                                        saveActiveTabBeforeReload();
                                        setTimeout(function() {
                                            location.reload();
                                        }, 1500);
                                    })
                                    .catch(error => {
                                        console.error("Error:", error);
                                    });



                            });
                        </script>
                    </div> <!-- End of Tab pannel -->
                    <div class="tab-pane fade" id="v-pills-link7" role="tabpanel" aria-labelledby="v-pills-link7-tab">
                        <!-- Tab pannel 7-->
                        <form id="declaracion_origen_bienes_fondos">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9 ">
                                        <br>
                                        <br>
                                        <label class="form-label" for="txt_area_descripcion_origen">Descripción de origen de bienes y fondos</label>
                                        <textarea id="txt_area_descripcion_origen" name="descripcion_origen" class="form-control p-3"
                                            required placeholder="Describa el origen de los bienes y fondos."></textarea>
                                    </div>
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <br>
                                        <label class="form-label " for="disclaimer_origen_fondos"> <strong><strong>(*OBLIGATORIO*)</strong> DECLARO QUE LA
                                                INFORMACIÓN QUE HE SUMINISTRADO EN EL FORMATO ES VERAZ Y VERIFICABLE Y QUE TODOS
                                                LOS RECURSOS Y BIENES QUE POSEE LA EMPRESA SE HAN ADQUIRIDO DE MANERA LÍCITA Y
                                                PROVIENEN DE LA FUENTE QUE DESCRIBÍ ARRIBA.</strong></label>
                                        <label class="form-label p-2 m-0" id="disclaimer_origen_fondos">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="certifico_origen_fondos" id="certifico_origen_fondos" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-center">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_VII">
                                            <strong> Guardar Avance </strong>
                                        </button>
                                        <!-- <pre id="result_7"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <script type="text/javascript">
                            var form_decl_fondos = document.getElementById('declaracion_origen_bienes_fondos');
                            //Autocomplete de la sección 7 en caso tal que ya estuviera completada:
                            var declaracion_origen_fondos = document.getElementById('txt_area_descripcion_origen');
                            var check_certifico_origen_fondos = document.getElementById('certifico_origen_fondos');


                            var seccion_7_completada = <?php echo $array_secciones['FORMCOMPLET_7']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_7_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                            if (seccion_7_completada == '1') {
                                declaracion_origen_fondos.value = '<?php echo preg_replace("/[\r\n]+/", " ", preg_replace("/<br\s*\/?>/i", " ", $array_seccion_7['FORMDESCRIORIFON'])); ?>';
                                var bool_declaro_informacion_verificable = <?php echo $array_seccion_7['FORMDECINFOVER']; ?>;
                                if (bool_declaro_informacion_verificable == '1') {
                                    check_certifico_origen_fondos.setAttribute('checked', '');
                                } else {
                                    check_certifico_origen_fondos.removeAttribute('checked');
                                }
                                //Desactivamos los elementos del Form que fueron autocompletados:
                                var arrayInputs = form_decl_fondos.querySelectorAll("input, textarea, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_VII");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_7 = document.getElementById('v-pills-link7-tab');
                                nav_pill_7.style.backgroundColor = '#139c49';
                                nav_pill_7.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_7.style.color = '#f7f7f7';
                            }
                            if (seccion_7_completada == '0' && seccion_7_renovacion == '1') {
                                declaracion_origen_fondos.value = '<?php echo preg_replace("/[\r\n]+/", " ", preg_replace("/<br\s*\/?>/i", " ", $array_seccion_7['FORMDESCRIORIFON'])); ?>';
                                var bool_declaro_informacion_verificable = <?php echo $array_seccion_7['FORMDECINFOVER']; ?>;
                                if (bool_declaro_informacion_verificable == '1') {
                                    check_certifico_origen_fondos.setAttribute('checked', '');
                                } else {
                                    check_certifico_origen_fondos.removeAttribute('checked');
                                }

                            }

                            //Evento Submit del Form de la sección7
                            form_decl_fondos.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_VII_completada'] = '1'; ?>
                                event.preventDefault(); // Prevent the form from submitting normally
                                console.log("entró al submit 7");
                                // Get the form data
                                var formData = new FormData(event.target);
                                // Send the form data to server

                                var arrayInputs = form_decl_fondos.querySelectorAll("input, textarea, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_VII");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;

                                // Mostrar spinner
                                const spinner = document.getElementById("spinnerOverlay");
                                spinner.style.display = "flex";
                                fetch('BACK/declaracion_origen_bienes_fondos.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        //document.getElementById("result_7").innerHTML = data; // Verificación exitosa
                                        // Realiza cualquier acción necesaria aquí

                                        var nav_pill_7 = document.getElementById('v-pills-link7-tab');
                                        nav_pill_7.style.backgroundColor = '#139c49';
                                        nav_pill_7.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                        nav_pill_7.style.color = '#f7f7f7';
                                        saveActiveTabBeforeReload();
                                        setTimeout(function() {
                                            location.reload();
                                        }, 1500);
                                    })
                                    .catch(error => {
                                        console.error("Error:", error);
                                    });

                            });
                        </script>
                    </div> <!-- End of Tab pannel -->
                    <div class="tab-pane fade" id="v-pills-link8" role="tabpanel" aria-labelledby="v-pills-link8-tab">
                        <!-- Tab pannel 8-->
                        <form id="LAFT_FPADM">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <h4>DECLARACIONES</h4><br>
                                        <br>
                                        <label class="form-label " id="texto_disclaimer_operaciones"
                                            for="disclaimer_operaciones"><strong><strong>(*OBLIGATORIO*)</strong> CERTIFICO QUE LAS OPERACIONES DE: &nbsp;
                                                <strong><u><i>{empresa}</i></u></strong>&nbsp; SE REALIZAN DENTRO DE LAS NORMAS DE
                                                CONTROL DIRIGIDAS A LA PREVENCIÓN DEL RIESGO LA/FT/FPADM. <br> DE LA MISMA MANERA,
                                                CERTIFICO QUE LOS ACCIONISTAS (ASOCIADOS O CORPORADOS), REPRESENTANTES LEGALES Y
                                                BENEFICIARIOS FINALES DE &nbsp;<strong><u><i>{empresa}</i></u></strong>&nbsp; NO SE
                                                ENCUENTRAN NI HAN SIDO INVESTIGADOS POR DELITOS RELACIONADOS CON LAVADO DE ACTIVOS,
                                                FINANCIACIÓN DEL TERRORISMO, PROLIFERACIÓN DE ARMAS DE DESTRUCCIÓN MASIVA, FRAUDE O
                                                CORRUPCIÓN Y NO SE ENCUENTRAN INCLUIDOS EN LISTAS VINCULANTES Y/O
                                                RESTRICTIVAS.</strong></label>
                                        <label class="form-label p-2 m-0" id="disclaimer_operaciones">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="certifico_operaciones" id="certifico_operaciones" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <label class="form-label " id="texto_disclaimer_implementacion_sistema"
                                            for="disclaimer_implementacion_sistema"><strong> CERTIFICO QUE: &nbsp;
                                                <strong><u><i>{empresa}</i></u></strong>&nbsp; HA ADOPTADO E IMPLEMENTADO UN SISTEMA
                                                O POLITICAS QUE PERMITAN EVITAR QUE LA COMPAÑÍA SEA UTILIZADA COMO MEDIO PARA EL
                                                LAVADO DE ACTIVOS, FINANCIAMIENTO DEL TERRORISMO Y FINANCIAMIENTO DE LA
                                                PROLIFERACIÓN DE ARMAS DE DESTRUCCIÓN MASIVA, LA IDENTIFICACIÓN, MEDICIÓN, CONTROL Y
                                                MONITOREO DE ESTE TIPO DE RIESGO.</strong></label>
                                        <label class="form-label p-2 m-0" id="disclaimer_implementacion_sistema">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="certifico_implementacion_sistema" id="certifico_implementacion_sistema">
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <label class="form-label " id="texto_disclaimer_revision_FPADM"
                                            for="disclaimer_revision_FPADM"><strong>CERTIFICO QUE:
                                                &nbsp;<strong><u><i>{empresa}</i></u></strong>&nbsp; IDENTIFICA, MIDE, CONTROLA Y
                                                MONITOREA LOS RIESGOS ASOCIADOS AL LAVADO DE ACTIVOS, FINACIMIENTO DEL TERRORISMO Y
                                                PROLIFERACIÓN DE ARMAS DE DESTRUCCIÓN MASIVA.</strong></label>
                                        <label class="form-label p-2 m-0" id="disclaimer_revision_FPADM">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="certifico_revision_FPADM" id="certifico_revision_FPADM">
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-center">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_VIII">
                                            <strong> Guardar Avance </strong>
                                        </button>
                                        <!-- <pre id="result_8"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <script type="text/javascript">
                            var form_LAFT_FPADM = document.getElementById('LAFT_FPADM');
                            //Autocompletado del form de la sección 8 en caso que de la sección ya estuviese completada:

                            var check_certifico_operaciones = document.getElementById('certifico_operaciones');
                            var check_certifico_implementacion = document.getElementById('certifico_implementacion_sistema');
                            var check_certifico_revision_FPADM = document.getElementById('certifico_revision_FPADM');
                            var seccion_8_completada = <?php echo $array_secciones['FORMCOMPLET_8']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_8_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                            if (seccion_8_completada) {
                                var bool_certif_oper = <?php echo $array_seccion_8['FORMCERTIFOPERA']; ?>;
                                var bool_certif_imple = <?php echo $array_seccion_8['FORMCERTIFIMPLEM']; ?>;
                                var bool_certif_rev_FPADM = <?php echo $array_seccion_8['FORMCERTIFREVFPADM']; ?>;

                                if (bool_certif_oper) {
                                    check_certifico_operaciones.setAttribute('checked', '');
                                } else {
                                    check_certifico_operaciones.removeAttribute('checked');
                                }

                                if (bool_certif_imple) {
                                    check_certifico_implementacion.setAttribute('checked', '');
                                } else {
                                    check_certifico_implementacion.removeAttribute('checked');
                                }

                                if (bool_certif_rev_FPADM) {
                                    check_certifico_revision_FPADM.setAttribute('checked', '');
                                } else {
                                    check_certifico_revision_FPADM.removeAttribute('checked');
                                }

                                //Desactivamos los elementos del Form que fueron autocompletados:
                                var arrayInputs = form_LAFT_FPADM.querySelectorAll("input, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_VIII");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_8 = document.getElementById('v-pills-link8-tab');
                                nav_pill_8.style.backgroundColor = '#139c49';
                                nav_pill_8.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_8.style.color = '#f7f7f7';
                            }
                            if (seccion_8_completada == '0' && seccion_8_renovacion == '1') {
                                var bool_certif_oper = <?php echo $array_seccion_8['FORMCERTIFOPERA']; ?>;
                                var bool_certif_imple = <?php echo $array_seccion_8['FORMCERTIFIMPLEM']; ?>;
                                var bool_certif_rev_FPADM = <?php echo $array_seccion_8['FORMCERTIFREVFPADM']; ?>;

                                if (bool_certif_oper) {
                                    check_certifico_operaciones.setAttribute('checked', '');
                                } else {
                                    check_certifico_operaciones.removeAttribute('checked');
                                }

                                if (bool_certif_imple) {
                                    check_certifico_implementacion.setAttribute('checked', '');
                                } else {
                                    check_certifico_implementacion.removeAttribute('checked');
                                }

                                if (bool_certif_rev_FPADM) {
                                    check_certifico_revision_FPADM.setAttribute('checked', '');
                                } else {
                                    check_certifico_revision_FPADM.removeAttribute('checked');
                                }

                            }

                            //Evento Submit del form de la sección 8.
                            form_LAFT_FPADM.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_VIII_completada'] = '1'; ?>
                                event.preventDefault(); // Prevent the form from submitting normally
                                console.log("entró al submit 8");
                                // Get the form data
                                var formData = new FormData(event.target);
                                // Send the form data to server

                                var arrayInputs = form_LAFT_FPADM.querySelectorAll("input, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_VIII");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;

                                // Mostrar spinner
                                const spinner = document.getElementById("spinnerOverlay");
                                spinner.style.display = "flex";

                                fetch('BACK/LAFT_FPADM.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        //document.getElementById("result_8").innerHTML = data; // Verificación exitosa
                                        // Realiza cualquier acción necesaria aquí

                                        var nav_pill_8 = document.getElementById('v-pills-link8-tab');
                                        nav_pill_8.style.backgroundColor = '#139c49';
                                        nav_pill_8.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                        nav_pill_8.style.color = '#f7f7f7';
                                        saveActiveTabBeforeReload();
                                        setTimeout(function() {
                                            location.reload();
                                        }, 1500);

                                    })
                                    .catch(error => {
                                        console.error("Error:", error);

                                    });


                            });
                        </script>
                    </div> <!-- End of Tab pannel -->
                    <div class="tab-pane fade" id="v-pills-link9" role="tabpanel" aria-labelledby="v-pills-link9-tab">
                        <!-- Tab pannel 9-->
                        <form id="avisos_privacidad">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <h4>AVISOS DE PRIVACIDAD</h4><br>
                                        <br>
                                        <label class="form-label "> DE ACUERDO CON LA LEY 1581 DE 2012 DE PROTECCIÓN DE DATOS
                                            PERSONALES Y EL DECRETO 1377 DE 2013, NOS PERMITIMOS INFORMAR QUE LOS DATOS
                                            SUMINISTRADOS EN EL SIGUIENTE FORMULARIO SERÁN ALMACENADOS Y TRATADOS BAJO LAS
                                            SIGUIENTES FINALIDADES: LLEVAR A CABO LA APLICACIÓN DE LA DEBIDA DILIGENCIA EN LOS
                                            TÉRMINOS DEL CAPÍTULO X DE LA CIRCULAR BÁSICA JURÍDICA DE LA SUPERINTENDENCIA DE
                                            SOCIEDADES 100-000016 DEL 24/12/2020 (SAGRILAFT), CON EL FIN DE LOGRAR UN
                                            CONOCIMIENTO ADECUADO DE LA CONTRAPARTE (CLIENTES, PROVEEDORES, EMPLEADOS Y
                                            ASOCIADOS), A TRAVÉS DEL ANÁLISIS E INDAGACIONES REALIZADAS EN LAS LISTAS
                                            RESTRICTIVAS O VINCULANTES, LO ANTERIOR EN CUMPLIMIENTO DEL PRINCIPIO DE FINALIDAD
                                            DE LOS DATOS PERSONALES.</label>
                                        <br><br>
                                        <label class="form-label "> HE LEÍDO, ESTOY DE ACUERDO Y ACEPTO LA POLÍTICA DE PRIVACIDAD DE DATOS PERSONALES IMPLEMENTADA POR <b>MEDIA COMMERCE PARTNERS S.A.S</b>, POR ELLO AUTORIZO EL TRATAMIENTO DE LOS DATOS PERSONALES RELACIONADOS CON EL DILIGENCIAMIENTO DEL PRESENTE FORMULARIO.
                                            <br><br>CONFORME A LAS DISPOSICIONES CONTENIDAS EN LA LEY DE PROTECCIÓN DE DATOS PERSONALES, PROPENDERÁ POR LA SEGURIDAD Y CONFIDENCIALIDAD DE LOS DATOS RECOPILADOS EN ESTE FORMULARIO.
                                            <br><br>COMO TITULAR DE LOS DATOS TIENE DERECHO AL ACCESO, CORRECCIÓN Y SUPRESIÓN SOBRE LA INFORMACIÓN SUMINISTRADA, Y EN GENERAL TODO LO RELACIONADO CON LA POLÍTICA DE PROTECCIÓN DE DATOS PERSONALES IMPLEMENTADA POR <b>MEDIA COMMERCE PARTNERS S.A.S</b>, LA CUAL PUEDE CONSULTAR EN EL SIGUIENTE ENLACE: </br><strong> <i class="fas fa-file-contract fa-lg" style="color: #004b96;"></i> <a href="HTTPS://MC.NET.CO/POLITICA-DE-TRATAMIENTO-DE-LA-INFORMACION/" target="blank">HTTPS://MC.NET.CO/POLITICA-DE-TRATAMIENTO-DE-LA-INFORMACION/</a> </strong>
                                        </label>
                                        <br><br>
                                        <label class="form-label ">PARA EL EJERCICIO DE SUS DERECHOS PUEDE DIRIGIR UNA SOLICITUD FORMAL AL CORREO <b>protecciondatos@mc.net.co</b> INDICANDO EL DERECHO QUE DESEA EJERCER.</label>


                                    </div>
                                </div>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <label class="form-label col-12" id="texto_disclaimer_acepto_avisos_privacidad"
                                            for="disclaimer_acepto_avisos_privacidad"><strong><strong>(*OBLIGATORIO*)</strong></strong> HE LEIDO, ESTOY DE ACUERDO CON LOS AVISOS
                                            DE PRIVACIDAD MENCIONADOS ARRIBA: </label>
                                        <label class="form-label p-2 m-0" id="disclaimer_acepto_avisos_privacidad">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="acepto_avisos_privacidad" id="acepto_avisos_privacidad" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <label class="form-label col-12" id="texto_acepto_FPADM" for="label_acepto_FPADM"><strong><strong>(*OBLIGATORIO*)</strong></strong> HE
                                            LEIDO, ESTOY DE ACUERDO Y ACEPTO LAS POLITICAS LAFT/FPADM. <br> <strong> <i class="fas fa-file-contract fa-lg" style="color: #004b96;"></i><a target="blank" href="ATTACHMENTS/POLITICAS GENERALES SAGRILAFT-WEB.pdf">&nbsp; Click aquí para leer las políticas SAGRILAFT </a> </strong>
                                        </label>
                                        <label class="form-label p-2 m-0" id="label_acepto_FPADM">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="acepto_FPADM" id="acepto_FPADM" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-8 ">
                                        <label class="form-label" for="email_diligenciador"><strong> Finalmente, Por favor indicar el correo electrónico que su empresa tiene dispuesto para la recepción de facturación electrónica:</strong> </label>
                                        <input type="email" id="email_diligenciador" name="email_diligenciador" class="form-control" inputMode="alphanumeric"
                                            maxlength="128" required />
                                    </div>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-12 justify-center">
                                        <div class="alert alert-danger  text-center col-12" role="alert">
                                            <strong>Esta es la sección final del formulario. <br>Por favor verifique cuidadosamente sus respuestas y que todas las secciones hayan sido diligenciadas.<br> Al dar click en el botón de <strong>"Enviar y Cerrar el Formulario"</strong> se dará por finalizada la gestión y <strong>No se podrá acceder nuevamente.</strong></strong>
                                        </div>
                                        <button type="submit" class="btn btn-danger btn-light btn-outline-danger"
                                            id="guardar_X">
                                            <strong> Enviar y Cerrar el Formulario </strong>
                                        </button>
                                        <pre id="result_10"></pre>
                                    </div>
                                </div>
                            </fieldset>
                        </form>

                        <script type="text/javascript">
                            var form_avisos_privacidad = document.getElementById('avisos_privacidad');
                            //Autocomplete de la sección 9 en caso tal que ya estuviera completada:
                            var check_acepto_avisos_privacidad = document.getElementById('acepto_avisos_privacidad');
                            var check_acepto_LAFT_FPADM = document.getElementById('acepto_FPADM');
                            var input_email_diligenciador = document.getElementById('email_diligenciador');
                            var seccion_9_completada = <?php echo $array_secciones['FORMCOMPLET_10']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_9_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;

                            if (seccion_9_completada) {
                                var bool_acept_priv = <?php echo $array_seccion_9['FORMACEPTPOLITPRIV']; ?>;
                                var bool_acept_LAFT = <?php echo $array_seccion_9['FORMACEPTFPADM']; ?>;
                                input_email_diligenciador.value = '<?php echo $array_seccion_9['FORMEMAILCOPIARESP']; ?>';

                                if (bool_acept_priv) {
                                    check_acepto_avisos_privacidad.setAttribute('checked', '');
                                } else {
                                    check_acepto_avisos_privacidad.removeAttribute('checked');
                                }

                                if (check_acepto_LAFT_FPADM) {
                                    check_acepto_LAFT_FPADM.setAttribute('checked', '');
                                } else {
                                    check_acepto_LAFT_FPADM.removeAttribute('checked');
                                }

                                //Desactivamos los elementos del Form que fueron autocompletados:
                                var arrayInputs = form_avisos_privacidad.querySelectorAll("input, button");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_X");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_9 = document.getElementById('v-pills-link9-tab');
                                nav_pill_9.style.backgroundColor = '#139c49';
                                nav_pill_9.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_9.style.color = '#f7f7f7';

                            }
                            if (seccion_9_completada == '0' && seccion_9_renovacion == '1') {
                                var bool_acept_priv = <?php echo $array_seccion_9['FORMACEPTPOLITPRIV']; ?>;
                                var bool_acept_LAFT = <?php echo $array_seccion_9['FORMACEPTFPADM']; ?>;
                                input_email_diligenciador.value = '<?php echo $array_seccion_9['FORMEMAILCOPIARESP']; ?>';

                                if (bool_acept_priv) {
                                    check_acepto_avisos_privacidad.setAttribute('checked', '');
                                } else {
                                    check_acepto_avisos_privacidad.removeAttribute('checked');
                                }

                                if (check_acepto_LAFT_FPADM) {
                                    check_acepto_LAFT_FPADM.setAttribute('checked', '');
                                } else {
                                    check_acepto_LAFT_FPADM.removeAttribute('checked');
                                }

                            }
                            //Evento Submit del Form de la sección 9                     
                            form_avisos_privacidad.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_X_completada'] = '1'; ?>
                                //document.getElementById('result_10').append();

                                var todas_las_secciones_completadas = '<?PHP
                                                                        echo (
                                                                            //$array_secciones['FORMCOMPLET_9']   
                                                                            $array_secciones['FORMCOMPLET_8'] &&
                                                                            $array_secciones['FORMCOMPLET_7'] &&
                                                                            //$array_secciones['FORMCOMPLET_6'] 
                                                                            $array_secciones['FORMCOMPLET_5'] &&
                                                                            $array_secciones['FORMCOMPLET_4'] &&
                                                                            $array_secciones['FORMCOMPLET_3'] &&
                                                                            $array_secciones['FORMCOMPLET_2'] &&
                                                                            $array_secciones['FORMCOMPLET_1']) ? true : false;
                                                                        ?>';
                                event.preventDefault(); // Prevent the form from submitting normally
                                console.log("entró al submit 10");
                                console.log("\n " + todas_las_secciones_completadas + "\n");
                                console.log("\n" + 'sección 8 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_8']; ?> + "\n");
                                console.log("\n" + 'sección 7 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_7']; ?> + "\n");
                                console.log("\n" + 'sección 5 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_5']; ?> + "\n");
                                console.log("\n" + 'sección 4 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_4']; ?> + "\n");
                                console.log("\n" + 'sección 3 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_3']; ?> + "\n");
                                console.log("\n" + 'sección 2 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_2']; ?> + "\n");
                                console.log("\n" + 'sección 1 completa: ' + <?PHP echo devolverEstadoCompletadoSeccionesForm($_SESSION["user_id"])['FORMCOMPLET_1']; ?> + "\n");



                                if (todas_las_secciones_completadas == '1') {
                                    // Get the form data
                                    //seccion_9_renovacion=='0'?0:0;
                                    var formData = new FormData(event.target);
                                    formData.append("finalizacionRenovacion", 0);
                                    // Send the form data to server

                                    mostrar_cargando();
                                    var arrayInputs = form_avisos_privacidad.querySelectorAll("input, button");
                                    arrayInputs.forEach(function(element) {
                                        element.disabled = true; // To disable
                                    });

                                    // Mostrar spinner
                                    const spinner = document.getElementById("spinnerOverlay");
                                    spinner.style.display = "flex";
                                    fetch('BACK/avisos_privacidad.php', {
                                            method: 'POST',
                                            body: formData
                                        })
                                        .then(response => response.text())
                                        .then(data => {
                                            boton_guardar = document.getElementById("guardar_X");
                                            ocultar_cargando();
                                            boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                            boton_guardar.className = " btn btn-success ";
                                            boton_guardar.disabled = true;
                                            //marcamos la casilla como completada:
                                            var nav_pill_9 = document.getElementById('v-pills-link9-tab');
                                            nav_pill_9.style.backgroundColor = '#139c49';
                                            nav_pill_9.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                            nav_pill_9.style.color = '#f7f7f7';
                                            saveActiveTabBeforeReload();
                                            setTimeout(function() {
                                                location.reload();
                                            }, 1500);
                                        })
                                        .catch(error => {
                                            ocultar_cargando();
                                            console.error("Error:", error);
                                        });

                                } else {
                                    document.getElementById('result_10').innerHTML = 'ADVERTENCIA!! Faltan secciones por diligenciar.';
                                }

                            });
                        </script>
                    </div> <!-- End of Tab pannel -->
                    <div class="tab-pane fade" id="v-pills-link10" role="tabpanel" aria-labelledby="v-pills-link10-tab">
                        <!-- Tab pannel 10 -->
                        <form id="PTEE">
                            <fieldset class="p-2 pt-0" style="border: 1px solid #bababa; border-radius: 0.25em; ">
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <h4>DECLARACIONES PTEE</h4>
                                        <br><br>
                                        <p class="form-text"> <strong>Las siguientes declaraciones hacen parte de las <strong>POLITICAS GENERALES DEL PROGRAMA TRANSPARENCIA Y ETICA EMPRESARIAL (PTEE).</strong>
                                                Por lo anterior, se recomienda leer cuidadosamente cada pregunta para dar la respuesta más aplicable a la situación de su empresa. </strong></p>
                                        <p class="form-text"> Seleccione <strong>SI</strong> Si el enunciado es aplicable a la situación actual de su empresa. <br> De lo contrario seleccione <strong>NO</strong> <br> Agradecemos su honestidad con las respuestas. </p>
                                        <!-- <br>
                                    <br><br>
                                    <p>A la espera del contenido que se mostrará en este apartado</p> -->
                                    </div>
                                </div>
                                <br>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-3 col-5" id="div_vinculado_procesos"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="texto_empresa_vinculado_procesos" for="text_vinculado_procesos"><strong> ¿Se encuentra vinculado <strong><u><i>{empresa}</i></u></strong>&nbsp; a procesos judiciales relacionados a temas de
                                                    ética e integridad? (ejemplo: fraude, lavado de activos, cohecho, tráfico de influencias, entre otros) </strong></label>
                                            <label class="form-label p-2 m-0" id="text_vinculado_procesos">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="vinculado_procesos_judiciales" id="vinculado_procesos_judiciales">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                    <div class="form-group p-3 col-7" id="div_politica_anticorrupcion"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="texto_tiene_politica_anticorrupcion" for="text_politica_anticorrupcion"><strong> ¿Tiene <strong><u><i>{empresa}</i></u></strong>&nbsp; una política anticorrupción, código ético, código
                                                    de conducta o política similar, indicada para asegurar el cumplimiento de todas las leyes anticorrupción aplicables y de todos los estándares anticorrupción internacionales? </strong></label>
                                            <label class="form-label p-2 m-0" id="text_politica_anticorrupcion">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" checked name="tiene_politica_anticorrupcion" id="tiene_politica_anticorrupcion">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                    <div class="form-group p-3 col-12" id="div_sanciones_regulatorias"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="texto_tiene_sanciones_regulatorias" for="text_sanciones_regulatorias"><strong> ¿Ha sido sancionado <strong><u><i>{empresa}</i></u></strong>&nbsp; por entidades regulatorias locales o internacionales? </strong></label>
                                            <label class="form-label p-2 m-0" id="text_sanciones_regulatorias">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="tiene_sanciones_regulatorias" id="tiene_sanciones_regulatorias">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                </div>
                                <hr class="hr" /> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-3 col-5" id="div_familiar_interes_economico"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="" for="text_familiar_interes_economico"><strong> ¿Mantiene usted o alguno de sus familiares directos, hasta cuarto grado de consanguinidad y segundo de afinidad, algún interés económico asociado a la operación de <strong>MEDIA COMMERCE PARTNERS SAS</strong> ? </strong></label>
                                            <label class="form-label p-2 m-0" id="text_familiar_interes_economico">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="tiene_familiar_interes_economico" id="tiene_familiar_interes_economico">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                    <div class="form-group p-3 col-7" id="div_familiar_relacion_comercial"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="" for="text_familiar_relacion_comercial"><strong> ¿Mantiene usted o un familiar directo una relación profesional o comercial con alguna parte relacionada a<strong> MEDIA COMMERCE PARTNERS SAS</strong> que pueda afectar la independencia y objetividad con la que sus funcionarios o las de esas terceras partes deban llevarse a cabo ordinariamente? </strong></label>
                                            <label class="form-label p-2 m-0" id="text_familiar_relacion_comercial">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="tiene_familiar_relacion_comercial" id="tiene_familiar_relacion_comercial">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-3 col-6" id="div_familiar_proveedores"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="" for="text_familiar_proveedores"><strong> ¿Tiene conocimiento si usted o algún familiar directo presentan algún interés comercial con <strong> MEDIA COMMERCE PARTNERS SAS</strong> o con alguno de los proveedores con los que habitualmente <strong> MEDIA COMMERCE PARTNERS SAS</strong> mantiene o ha mantenido una relación comercial, sin importar la modalidad bajo la cual haya sido contratado?</strong></label>
                                            <label class="form-label p-2 m-0" id="text_familiar_proveedores">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="tiene_familiar_proveedores" id="tiene_familiar_proveedores">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                    <div class="form-group p-3 col-6" id="div_familiar_relacion_gobierno"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="" for="text_familiar_relacion_gobierno"><strong> ¿Tiene conocimiento si usted o algún familiar directo mantiene algún tipo de relación familiar con un colaborador de <strong> MEDIA COMMERCE PARTNERS SAS</strong> o a su vez con un servidor de una agencia de gobierno relacionada con la operación ordinaria de <strong> MEDIA COMMERCE PARTNERS SAS</strong>? </strong></label>
                                            <label class="form-label p-2 m-0" id="text_familiar_relacion_gobierno">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="tiene_familiar_relacion_gobierno" id="tiene_familiar_relacion_gobierno">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                    <div class="form-group p-3 col-12" id="div_beneficios_tercero"> <!-- Div que permite stackear 2 disclaimers uno al lado del otro -->
                                        <div class='justify-middle text-center justify-content-center p-3'>
                                            <label class="form-label col-12 mx-0" id="" for="text_beneficios_tercero"><strong> ¿Usted (es) ha(n) obtenido algún beneficio de <strong> MEDIA COMMERCE PARTNERS SAS</strong> a causa de alguna relación entre usted (s) y algún tercero intermediario? </strong></label>
                                            <label class="form-label p-2 m-0" id="text_beneficios_tercero">No</label>
                                            <label class="switch align-middle m-0">
                                                <input type="checkbox" name="ha_tenido_beneficios_tercero" id="ha_tenido_beneficios_tercero">
                                                <span class="slider round"></span>
                                            </label>
                                            <label class="form-label p-2 m-0">Si</label>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <label class="form-label col-12" id="texto_autorizo_verificacion" for="disclaimer_informacion_veridica">
                                            <strong><strong>(*OBLIGATORIO*)</strong> DECLARO QUE LA INFORMACIÓN AQUÍ PRESENTADA ES VERDADERA Y AUTORIZO A <STRONG>MEDIA COMMERCE PARTNERS SAS</STRONG> PARA QUE REALICE LA VERIFICACIÓN QUE CONSIDERE NECESARIA. </strong>
                                        </label>
                                        <label class="form-label p-2 m-0" id="disclaimer_informacion_veridica">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="acepto_verificacion" id="acepto_verificacion" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <hr class="hr" /> <br> <!--  SEPARADOR VISUAL -->
                                <div class="input-group justify-middle text-center justify-content-center">
                                    <div class="form-group p-2 col-9">
                                        <br>
                                        <label class="form-label col-12" id="texto_disclaimer_PTEE" for="disclaimer_PTEE">
                                            <strong><strong>(*OBLIGATORIO*)</strong> HE LEIDO, ESTOY DE ACUERDO Y ACEPTO LAS POLÍTICAS PTEE. <br> <i class="fas fa-file-contract fa-lg" style="color: #004b96;"></i><a target="blank" href="ATTACHMENTS/POLITICAS GENERALES PTEE-WEB.pdf">&nbsp;Click aquí para leer las políticas PTEE.</a> </strong>
                                        </label>
                                        <label class="form-label p-2 m-0" id="disclaimer_PTEE">No</label>
                                        <label class="switch align-middle m-0">
                                            <input type="checkbox" name="acepto_PTEE" id="acepto_PTEE" required>
                                            <span class="slider round"></span>
                                        </label>
                                        <label class="form-label p-2 m-0">Si</label>
                                    </div>
                                </div>
                                <br>
                                <div class="input-group">
                                    <div class="form-group p-2 col-10 justify-center">
                                        <div class="alert alert-warning  text-center col-9" role="alert">
                                            <strong>Una vez guardado el avance se bloqueará esta sección. <br>Por favor verifique cuidadosamente sus respuestas antes de dar click a "Guardar Avance".</strong>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-light btn-outline-warning"
                                            id="guardar_IX">
                                            <strong> Guardar Avance </strong>
                                        </button>
                                        <!-- <pre id="result_9"></pre> -->
                                    </div>
                                </div>
                            </fieldset>
                            <script type="text/javascript">
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica la vinculación o no a procesos judiciales.
                                var check_vinculado_procesos = document.getElementById("vinculado_procesos_judiciales");
                                var div_vinculado = document.getElementById('div_vinculado_procesos');

                                check_vinculado_procesos.addEventListener('change', (event) => {
                                    if (check_vinculado_procesos.checked) {
                                        var textAreaDescriVinculadoProcesos = document.createElement('textarea');
                                        textAreaDescriVinculadoProcesos.className += 'form-control col-8';
                                        textAreaDescriVinculadoProcesos.placeholder = 'Explique su elección';
                                        textAreaDescriVinculadoProcesos.id = "textAreaDescriVinculadoProcesos";
                                        textAreaDescriVinculadoProcesos.name = 'textAreaDescriVinculadoProcesos';
                                        textAreaDescriVinculadoProcesos.required = true;
                                        div_vinculado.appendChild(textAreaDescriVinculadoProcesos);
                                    } else {
                                        var textAreaDescriVinculado = document.getElementById("textAreaDescriVinculadoProcesos");
                                        div_vinculado.removeChild(textAreaDescriVinculado);
                                    }
                                });
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica existencia o no de una política anticorrupción.
                                var check_politica_anticorrupcion = document.getElementById('tiene_politica_anticorrupcion');
                                var div_politica_anticorrupcion = document.getElementById('div_politica_anticorrupcion');

                                check_politica_anticorrupcion.addEventListener('change', (event) => {
                                    if (!check_politica_anticorrupcion.checked) {
                                        var textAreaDescriPolitAnticor = document.createElement('textarea');
                                        textAreaDescriPolitAnticor.className += 'form-control col-8';
                                        textAreaDescriPolitAnticor.placeholder = 'Explique su elección';
                                        textAreaDescriPolitAnticor.id = "textAreaDescriPolitAnticor";
                                        textAreaDescriPolitAnticor.name = 'textAreaDescriPolitAnticor';
                                        textAreaDescriPolitAnticor.required = true;
                                        div_politica_anticorrupcion.appendChild(textAreaDescriPolitAnticor);
                                    } else {
                                        var textArea = document.getElementById("textAreaDescriPolitAnticor");
                                        div_politica_anticorrupcion.removeChild(textArea);
                                    }
                                });

                                var check_sanciones_regulatorias = document.getElementById('tiene_sanciones_regulatorias');
                                var div_sanciones_regulatorias = document.getElementById('div_sanciones_regulatorias');
                                check_sanciones_regulatorias.addEventListener('change', (event) => {
                                    if (check_sanciones_regulatorias.checked) {
                                        var textAreaDescriSanciones = document.createElement('textarea');
                                        textAreaDescriSanciones.className += 'form-control col-8';
                                        textAreaDescriSanciones.placeholder = 'Explique las sanciones aplicadas y/o su motivo';
                                        textAreaDescriSanciones.id = "textAreaSancionesRegulatorias";
                                        textAreaDescriSanciones.name = 'textAreaSancionesRegulatorias';
                                        textAreaDescriSanciones.required = true;
                                        div_sanciones_regulatorias.appendChild(textAreaDescriSanciones);
                                    } else {
                                        var textArea = document.getElementById("textAreaSancionesRegulatorias");
                                        div_sanciones_regulatorias.removeChild(textArea);
                                    }
                                });
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica si existe o no interes económico por parte de algún familiar del diligenciador del form.
                                var check_tiene_familiar_interes_economico = document.getElementById("tiene_familiar_interes_economico");
                                var div_familiar_interes_economico = document.getElementById('div_familiar_interes_economico');

                                check_tiene_familiar_interes_economico.addEventListener('change', (event) => {
                                    if (check_tiene_familiar_interes_economico.checked) {
                                        var textAreaDescriTieneFamiliarInteres = document.createElement('textarea');
                                        textAreaDescriTieneFamiliarInteres.className += 'form-control col-8';
                                        textAreaDescriTieneFamiliarInteres.placeholder = 'Explique su elección';
                                        textAreaDescriTieneFamiliarInteres.id = "textAreaDescriFamiliarInteres";
                                        textAreaDescriTieneFamiliarInteres.name = 'textAreaDescriFamiliarInteres';
                                        textAreaDescriTieneFamiliarInteres.required = true;
                                        div_familiar_interes_economico.appendChild(textAreaDescriTieneFamiliarInteres);
                                    } else {
                                        var textArea = document.getElementById("textAreaDescriFamiliarInteres");
                                        div_familiar_interes_economico.removeChild(textArea);
                                    }
                                });
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica la existencia o no de una relación comercial o profesional entre un familiar del diligenciador del form y Media Commerce.
                                var check_tiene_familiar_relacion_comercial = document.getElementById("tiene_familiar_relacion_comercial");
                                var div_familiar_relacion_comercial = document.getElementById('div_familiar_relacion_comercial');

                                check_tiene_familiar_relacion_comercial.addEventListener('change', (event) => {
                                    if (check_tiene_familiar_relacion_comercial.checked) {
                                        var textAreaDescriFamiliarRelacionComercial = document.createElement('textarea');
                                        textAreaDescriFamiliarRelacionComercial.className += 'form-control col-8';
                                        textAreaDescriFamiliarRelacionComercial.placeholder = 'Explique su elección';
                                        textAreaDescriFamiliarRelacionComercial.id = "textAreaDescriFamiliarRelacionComercial";
                                        textAreaDescriFamiliarRelacionComercial.name = 'textAreaDescriFamiliarRelacionComercial';
                                        textAreaDescriFamiliarRelacionComercial.required = true;
                                        div_familiar_relacion_comercial.appendChild(textAreaDescriFamiliarRelacionComercial);
                                    } else {
                                        var textArea = document.getElementById("textAreaDescriFamiliarRelacionComercial");
                                        div_familiar_relacion_comercial.removeChild(textArea);
                                    }
                                });
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica la existencia o no de una relación comercial o profesional entre un familiar del diligenciador del form y Media Commerce.
                                var check_tiene_familiar_proveedores = document.getElementById("tiene_familiar_proveedores");
                                var div_familiar_proveedores = document.getElementById('div_familiar_proveedores');

                                check_tiene_familiar_proveedores.addEventListener('change', (event) => {
                                    if (check_tiene_familiar_proveedores.checked) {
                                        var textAreaDescriFamiliarProveedores = document.createElement('textarea');
                                        textAreaDescriFamiliarProveedores.className += 'form-control col-8';
                                        textAreaDescriFamiliarProveedores.placeholder = 'Explique su elección';
                                        textAreaDescriFamiliarProveedores.id = "textAreaDescriFamiliarProveedores";
                                        textAreaDescriFamiliarProveedores.name = 'textAreaDescriFamiliarProveedores';
                                        textAreaDescriFamiliarProveedores.required = true;
                                        div_familiar_proveedores.appendChild(textAreaDescriFamiliarProveedores);
                                    } else {
                                        var textArea = document.getElementById("textAreaDescriFamiliarProveedores");
                                        div_familiar_proveedores.removeChild(textArea);
                                    }
                                });
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica la existencia o no de una relación comercial o profesional entre un familiar del diligenciador del form y Media Commerce.
                                var check_tiene_familiar_relacion_gobierno = document.getElementById("tiene_familiar_relacion_gobierno");
                                var div_familiar_relacion_gobierno = document.getElementById('div_familiar_relacion_gobierno');

                                check_tiene_familiar_relacion_gobierno.addEventListener('change', (event) => {
                                    if (check_tiene_familiar_relacion_gobierno.checked) {
                                        var textAreaDescriFamiliarGobierno = document.createElement('textarea');
                                        textAreaDescriFamiliarGobierno.className += 'form-control col-8';
                                        textAreaDescriFamiliarGobierno.placeholder = 'Explique su elección';
                                        textAreaDescriFamiliarGobierno.id = "textAreaDescriFamiliarGobierno";
                                        textAreaDescriFamiliarGobierno.name = 'textAreaDescriFamiliarGobierno';
                                        textAreaDescriFamiliarGobierno.required = true;
                                        div_familiar_relacion_gobierno.appendChild(textAreaDescriFamiliarGobierno);
                                    } else {
                                        var textArea = document.getElementById("textAreaDescriFamiliarGobierno");
                                        div_familiar_relacion_gobierno.removeChild(textArea);
                                    }
                                });
                                //Bloque para agregar la creación dinámica del textárea del checkbox que indica la existencia o no de una relación comercial o profesional entre un familiar del diligenciador del form y Media Commerce.
                                var check_beneficios_tercero = document.getElementById("ha_tenido_beneficios_tercero");
                                var div_beneficios_tercero = document.getElementById('div_beneficios_tercero');

                                check_beneficios_tercero.addEventListener('change', (event) => {
                                    if (check_beneficios_tercero.checked) {
                                        var textAreaDescriBeneficiosTercero = document.createElement('textarea');
                                        textAreaDescriBeneficiosTercero.className += 'form-control col-8';
                                        textAreaDescriBeneficiosTercero.placeholder = 'Explique su elección';
                                        textAreaDescriBeneficiosTercero.id = "textAreaDescriBeneficiosTercero";
                                        textAreaDescriBeneficiosTercero.name = 'textAreaDescriBeneficiosTercero';
                                        textAreaDescriBeneficiosTercero.required = true;
                                        div_beneficios_tercero.appendChild(textAreaDescriBeneficiosTercero);
                                    } else {
                                        var textArea = document.getElementById("textAreaDescriBeneficiosTercero");
                                        div_beneficios_tercero.removeChild(textArea);
                                    }
                                });
                            </script>
                        </form>
                        <script type="text/javascript">
                            var form_PTEE = document.getElementById('PTEE');
                            //Autocomplete de la sección 9 en caso tal que ya estuviera completada:
                            var check_vinculado_procesos_judiciales = document.getElementById("vinculado_procesos_judiciales");
                            var textarea_vinculado_procesos_judiciales = document.getElementById("textAreaDescriVinculadoProcesos");

                            var check_tiene_politica_anticorrupcion = document.getElementById("tiene_politica_anticorrupcion");
                            var textarea_tiene_politica_anticorrupcion = document.getElementById("textAreaDescriPolitAnticor");

                            var check_tiene_sanciones_regulatorias = document.getElementById("tiene_sanciones_regulatorias");
                            var textarea_tiene_sanciones_regulatorias = document.getElementById("textAreaSancionesRegulatorias");

                            var check_tiene_familiar_interes_economico = document.getElementById("tiene_familiar_interes_economico");
                            var textarea_tiene_familiar_interes_economico = document.getElementById("textAreaDescriFamiliarInteres");

                            var check_tiene_familiar_relacion_comercial = document.getElementById("tiene_familiar_relacion_comercial");
                            var textarea_tiene_familiar_relacion_comercial = document.getElementById("textAreaDescriFamiliarRelacionComercial");

                            var check_tiene_familiar_proveedores = document.getElementById("tiene_familiar_proveedores");
                            var textarea_tiene_familiar_proveedores = document.getElementById("textAreaDescriFamiliarProveedores");

                            var check_tiene_familiar_relacion_gobierno = document.getElementById("tiene_familiar_relacion_gobierno");
                            var textarea_tiene_familiar_relacion_gobierno = document.getElementById("textAreaDescriFamiliarGobierno");

                            var check_ha_tenido_beneficios_tercero = document.getElementById("ha_tenido_beneficios_tercero");
                            var textarea_ha_tenido_beneficios_tercero = document.getElementById("textAreaDescriBeneficiosTercero");

                            var check_acepto_verificacion = document.getElementById("acepto_verificacion");
                            var check_acepto_PTEE = document.getElementById("acepto_PTEE");

                            var seccion_10_completada = <?php echo $array_secciones['FORMCOMPLET_9']; ?>;
                            //Renovacion e la sección 1:
                            var seccion_10_renovacion = <?php echo $_SESSION['TOTAL_RESPUESTAS']['FORMRENOVA']; ?>;
                            if (seccion_10_completada) {
                                var bool_vincu_proc = <?php echo $array_seccion_10['FORMPROCEJUDIC']; ?>;
                                var bool_polit_anticor = <?php echo $array_seccion_10['FORMPOLITANTICOR']; ?>;
                                var bool_sanci_regul = <?php echo $array_seccion_10['FORMSANCENTIDREGUL']; ?>;
                                var bool_fami_inter_econ = <?php echo $array_seccion_10['FORMINTERECONFAMIL']; ?>;
                                var bool_fami_rela_com = <?php echo $array_seccion_10['FORMRELACOMERFAMIL']; ?>;
                                var bool_fami_prove = <?php echo $array_seccion_10['FORMINTERCOMPROVEED']; ?>;
                                var bool_fami_rela_gov = <?php echo $array_seccion_10['FORMRELAGOBIERFAMIL']; ?>;
                                var bool_benefic_terc = <?php echo $array_seccion_10['FORMBENEFICTERCER']; ?>;

                                var bool_ok_verif = <?php echo $array_seccion_10['FORMDECLARINFOVERIDIC']; ?>;
                                var bool_ok_PTEE = <?php echo $array_seccion_10['FORMACEPTOPTEE']; ?>;

                                if (bool_vincu_proc) {
                                    check_vinculado_procesos_judiciales.setAttribute('checked', '');
                                    var textAreaDescriVinculadoProcesos = document.createElement('textarea');
                                    textAreaDescriVinculadoProcesos.className += 'form-control col-8';
                                    textAreaDescriVinculadoProcesos.id = "textAreaDescriVinculadoProcesos";
                                    textAreaDescriVinculadoProcesos.name = 'textAreaDescriVinculadoProcesos';
                                    textAreaDescriVinculadoProcesos.value = '<?php echo $array_seccion_10['FORMPROCEJUDICEXPLIC']; ?>';
                                    document.getElementById('div_vinculado_procesos').appendChild(textAreaDescriVinculadoProcesos);
                                } else {
                                    check_vinculado_procesos_judiciales.removeAttribute('checked');
                                }

                                if (bool_polit_anticor) { //este es el único check que nace checkeado y que dispara el textarea de la explicación en caso de que se marque como negativo.
                                    check_tiene_politica_anticorrupcion.setAttribute('checked', '');
                                } else {
                                    check_tiene_politica_anticorrupcion.removeAttribute('checked');
                                    var textAreaDescriPolitAnticor = document.createElement('textarea');
                                    textAreaDescriPolitAnticor.className += 'form-control col-8';
                                    textAreaDescriPolitAnticor.id = "textAreaDescriPolitAnticor";
                                    textAreaDescriPolitAnticor.name = 'textAreaDescriPolitAnticor';
                                    textAreaDescriPolitAnticor.value = '<?php echo $array_seccion_10['FORMPOLITANTICOREXPLIC']; ?>';
                                    document.getElementById('div_politica_anticorrupcion').appendChild(textAreaDescriPolitAnticor);
                                }

                                if (bool_sanci_regul) {
                                    check_tiene_sanciones_regulatorias.setAttribute('checked', '');
                                    var textAreaDescriSanciones = document.createElement('textarea');
                                    textAreaDescriSanciones.className += 'form-control col-8';
                                    textAreaDescriSanciones.id = "textAreaSancionesRegulatorias";
                                    textAreaDescriSanciones.name = 'textAreaSancionesRegulatorias';
                                    textAreaDescriSanciones.value = '<?php echo $array_seccion_10['FORMSANCENTIDREGULEXPLIC']; ?>';
                                    document.getElementById('div_sanciones_regulatorias').appendChild(textAreaDescriSanciones);
                                } else {
                                    check_tiene_sanciones_regulatorias.removeAttribute('checked');

                                }
                                if (bool_fami_inter_econ) {
                                    check_tiene_familiar_interes_economico.setAttribute('checked', '');
                                    var textAreaDescriTieneFamiliarInteres = document.createElement('textarea');
                                    textAreaDescriTieneFamiliarInteres.className += 'form-control col-8';
                                    textAreaDescriTieneFamiliarInteres.id = "textAreaDescriFamiliarInteres";
                                    textAreaDescriTieneFamiliarInteres.name = 'textAreaDescriFamiliarInteres';
                                    textAreaDescriTieneFamiliarInteres.value = '<?php echo $array_seccion_10['FORMINTERECONFAMILEXPLIC']; ?>';
                                    document.getElementById('div_familiar_interes_economico').appendChild(textAreaDescriTieneFamiliarInteres);
                                } else {
                                    check_tiene_familiar_interes_economico.removeAttribute('checked');
                                }
                                if (bool_fami_rela_com) {
                                    check_tiene_familiar_relacion_comercial.setAttribute('checked', '');
                                    var textAreaDescriFamiliarRelacionComercial = document.createElement('textarea');
                                    textAreaDescriFamiliarRelacionComercial.className += 'form-control col-8';
                                    textAreaDescriFamiliarRelacionComercial.id = "textAreaDescriFamiliarRelacionComercial";
                                    textAreaDescriFamiliarRelacionComercial.name = 'textAreaDescriFamiliarRelacionComercial';
                                    textAreaDescriFamiliarRelacionComercial.value = '<?php echo $array_seccion_10['FORMRELACOMERFAMILEXPLIC']; ?>';
                                    document.getElementById('div_familiar_relacion_comercial').appendChild(textAreaDescriFamiliarRelacionComercial);
                                } else {
                                    check_tiene_familiar_relacion_comercial.removeAttribute('checked');
                                }
                                if (bool_fami_prove) {
                                    check_tiene_familiar_proveedores.setAttribute('checked', '');
                                    var textAreaDescriFamiliarProveedores = document.createElement('textarea');
                                    textAreaDescriFamiliarProveedores.className += 'form-control col-8';
                                    textAreaDescriFamiliarProveedores.id = "textAreaDescriFamiliarProveedores";
                                    textAreaDescriFamiliarProveedores.name = 'textAreaDescriFamiliarProveedores';
                                    textAreaDescriFamiliarProveedores.value = '<?php echo $array_seccion_10['FORMINTERCOMPROVEEDEXPLIC']; ?>';
                                    document.getElementById('div_familiar_proveedores').appendChild(textAreaDescriFamiliarProveedores);
                                } else {
                                    check_tiene_familiar_proveedores.removeAttribute('checked');
                                }
                                if (bool_fami_rela_gov) {
                                    check_tiene_familiar_relacion_gobierno.setAttribute('checked', '');
                                    var textAreaDescriFamiliarGobierno = document.createElement('textarea');
                                    textAreaDescriFamiliarGobierno.className += 'form-control col-8';
                                    textAreaDescriFamiliarGobierno.id = "textAreaDescriFamiliarGobierno";
                                    textAreaDescriFamiliarGobierno.name = 'textAreaDescriFamiliarGobierno';
                                    textAreaDescriFamiliarGobierno.value = '<?php echo $array_seccion_10['FORMRELAGOBIERFAMILEXPLIC']; ?>';
                                    document.getElementById('div_familiar_relacion_gobierno').appendChild(textAreaDescriFamiliarGobierno);
                                } else {
                                    check_tiene_familiar_relacion_gobierno.removeAttribute('checked');
                                }
                                if (bool_benefic_terc) {
                                    check_ha_tenido_beneficios_tercero.setAttribute('checked', '');
                                    var textAreaDescriBeneficiosTercero = document.createElement('textarea');
                                    textAreaDescriBeneficiosTercero.className += 'form-control col-8';
                                    textAreaDescriBeneficiosTercero.id = "textAreaDescriBeneficiosTercero";
                                    textAreaDescriBeneficiosTercero.name = 'textAreaDescriBeneficiosTercero';
                                    textAreaDescriBeneficiosTercero.value = '<?php echo $array_seccion_10['FORMBENEFICTERCEREXPLIC']; ?>';
                                    document.getElementById('div_beneficios_tercero').appendChild(textAreaDescriBeneficiosTercero);
                                } else {
                                    check_ha_tenido_beneficios_tercero.removeAttribute('checked');
                                }

                                if (bool_ok_verif) {
                                    check_acepto_verificacion.setAttribute('checked', '');
                                } else {
                                    check_acepto_verificacion.removeAttribute('checked');
                                }
                                if (check_acepto_PTEE) {
                                    check_acepto_PTEE.setAttribute('checked', '');
                                } else {
                                    check_acepto_PTEE.removeAttribute('checked');
                                }

                                //Desactivamos los elementos del Form que fueron autocompletados:
                                var arrayInputs = form_PTEE.querySelectorAll("input, button, textarea");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_IX");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;
                                //Aplicamos el estilo verde a la sección que está completada:
                                var nav_pill_10 = document.getElementById('v-pills-link10-tab');
                                nav_pill_10.style.backgroundColor = '#139c49';
                                nav_pill_10.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                nav_pill_10.style.color = '#f7f7f7';

                            }
                            if (seccion_10_completada == '0' && seccion_10_renovacion == '1') {
                                var bool_vincu_proc = <?php echo $array_seccion_10['FORMPROCEJUDIC']; ?>;
                                var bool_polit_anticor = <?php echo $array_seccion_10['FORMPOLITANTICOR']; ?>;
                                var bool_sanci_regul = <?php echo $array_seccion_10['FORMSANCENTIDREGUL']; ?>;
                                var bool_fami_inter_econ = <?php echo $array_seccion_10['FORMINTERECONFAMIL']; ?>;
                                var bool_fami_rela_com = <?php echo $array_seccion_10['FORMRELACOMERFAMIL']; ?>;
                                var bool_fami_prove = <?php echo $array_seccion_10['FORMINTERCOMPROVEED']; ?>;
                                var bool_fami_rela_gov = <?php echo $array_seccion_10['FORMRELAGOBIERFAMIL']; ?>;
                                var bool_benefic_terc = <?php echo $array_seccion_10['FORMBENEFICTERCER']; ?>;

                                var bool_ok_verif = <?php echo $array_seccion_10['FORMDECLARINFOVERIDIC']; ?>;
                                var bool_ok_PTEE = <?php echo $array_seccion_10['FORMACEPTOPTEE']; ?>;

                                if (bool_vincu_proc) {
                                    check_vinculado_procesos_judiciales.setAttribute('checked', '');
                                    var textAreaDescriVinculadoProcesos = document.createElement('textarea');
                                    textAreaDescriVinculadoProcesos.className += 'form-control col-8';
                                    textAreaDescriVinculadoProcesos.id = "textAreaDescriVinculadoProcesos";
                                    textAreaDescriVinculadoProcesos.name = 'textAreaDescriVinculadoProcesos';
                                    textAreaDescriVinculadoProcesos.value = '<?php echo $array_seccion_10['FORMPROCEJUDICEXPLIC']; ?>';
                                    document.getElementById('div_vinculado_procesos').appendChild(textAreaDescriVinculadoProcesos);
                                } else {
                                    check_vinculado_procesos_judiciales.removeAttribute('checked');
                                }

                                if (bool_polit_anticor) { //este es el único check que nace checkeado y que dispara el textarea de la explicación en caso de que se marque como negativo.
                                    check_tiene_politica_anticorrupcion.setAttribute('checked', '');
                                } else {
                                    check_tiene_politica_anticorrupcion.removeAttribute('checked');
                                    var textAreaDescriPolitAnticor = document.createElement('textarea');
                                    textAreaDescriPolitAnticor.className += 'form-control col-8';
                                    textAreaDescriPolitAnticor.id = "textAreaDescriPolitAnticor";
                                    textAreaDescriPolitAnticor.name = 'textAreaDescriPolitAnticor';
                                    textAreaDescriPolitAnticor.value = '<?php echo $array_seccion_10['FORMPOLITANTICOREXPLIC']; ?>';
                                    document.getElementById('div_politica_anticorrupcion').appendChild(textAreaDescriPolitAnticor);
                                }

                                if (bool_sanci_regul) {
                                    check_tiene_sanciones_regulatorias.setAttribute('checked', '');
                                    var textAreaDescriSanciones = document.createElement('textarea');
                                    textAreaDescriSanciones.className += 'form-control col-8';
                                    textAreaDescriSanciones.id = "textAreaSancionesRegulatorias";
                                    textAreaDescriSanciones.name = 'textAreaSancionesRegulatorias';
                                    textAreaDescriSanciones.value = '<?php echo $array_seccion_10['FORMSANCENTIDREGULEXPLIC']; ?>';
                                    document.getElementById('div_sanciones_regulatorias').appendChild(textAreaDescriSanciones);
                                } else {
                                    check_tiene_sanciones_regulatorias.removeAttribute('checked');

                                }
                                if (bool_fami_inter_econ) {
                                    check_tiene_familiar_interes_economico.setAttribute('checked', '');
                                    var textAreaDescriTieneFamiliarInteres = document.createElement('textarea');
                                    textAreaDescriTieneFamiliarInteres.className += 'form-control col-8';
                                    textAreaDescriTieneFamiliarInteres.id = "textAreaDescriFamiliarInteres";
                                    textAreaDescriTieneFamiliarInteres.name = 'textAreaDescriFamiliarInteres';
                                    textAreaDescriTieneFamiliarInteres.value = '<?php echo $array_seccion_10['FORMINTERECONFAMILEXPLIC']; ?>';
                                    document.getElementById('div_familiar_interes_economico').appendChild(textAreaDescriTieneFamiliarInteres);
                                } else {
                                    check_tiene_familiar_interes_economico.removeAttribute('checked');
                                }
                                if (bool_fami_rela_com) {
                                    check_tiene_familiar_relacion_comercial.setAttribute('checked', '');
                                    var textAreaDescriFamiliarRelacionComercial = document.createElement('textarea');
                                    textAreaDescriFamiliarRelacionComercial.className += 'form-control col-8';
                                    textAreaDescriFamiliarRelacionComercial.id = "textAreaDescriFamiliarRelacionComercial";
                                    textAreaDescriFamiliarRelacionComercial.name = 'textAreaDescriFamiliarRelacionComercial';
                                    textAreaDescriFamiliarRelacionComercial.value = '<?php echo $array_seccion_10['FORMRELACOMERFAMILEXPLIC']; ?>';
                                    document.getElementById('div_familiar_relacion_comercial').appendChild(textAreaDescriFamiliarRelacionComercial);
                                } else {
                                    check_tiene_familiar_relacion_comercial.removeAttribute('checked');
                                }
                                if (bool_fami_prove) {
                                    check_tiene_familiar_proveedores.setAttribute('checked', '');
                                    var textAreaDescriFamiliarProveedores = document.createElement('textarea');
                                    textAreaDescriFamiliarProveedores.className += 'form-control col-8';
                                    textAreaDescriFamiliarProveedores.id = "textAreaDescriFamiliarProveedores";
                                    textAreaDescriFamiliarProveedores.name = 'textAreaDescriFamiliarProveedores';
                                    textAreaDescriFamiliarProveedores.value = '<?php echo $array_seccion_10['FORMINTERCOMPROVEEDEXPLIC']; ?>';
                                    document.getElementById('div_familiar_proveedores').appendChild(textAreaDescriFamiliarProveedores);
                                } else {
                                    check_tiene_familiar_proveedores.removeAttribute('checked');
                                }
                                if (bool_fami_rela_gov) {
                                    check_tiene_familiar_relacion_gobierno.setAttribute('checked', '');
                                    var textAreaDescriFamiliarGobierno = document.createElement('textarea');
                                    textAreaDescriFamiliarGobierno.className += 'form-control col-8';
                                    textAreaDescriFamiliarGobierno.id = "textAreaDescriFamiliarGobierno";
                                    textAreaDescriFamiliarGobierno.name = 'textAreaDescriFamiliarGobierno';
                                    textAreaDescriFamiliarGobierno.value = '<?php echo $array_seccion_10['FORMRELAGOBIERFAMILEXPLIC']; ?>';
                                    document.getElementById('div_familiar_relacion_gobierno').appendChild(textAreaDescriFamiliarGobierno);
                                } else {
                                    check_tiene_familiar_relacion_gobierno.removeAttribute('checked');
                                }
                                if (bool_benefic_terc) {
                                    check_ha_tenido_beneficios_tercero.setAttribute('checked', '');
                                    var textAreaDescriBeneficiosTercero = document.createElement('textarea');
                                    textAreaDescriBeneficiosTercero.className += 'form-control col-8';
                                    textAreaDescriBeneficiosTercero.id = "textAreaDescriBeneficiosTercero";
                                    textAreaDescriBeneficiosTercero.name = 'textAreaDescriBeneficiosTercero';
                                    textAreaDescriBeneficiosTercero.value = '<?php echo $array_seccion_10['FORMBENEFICTERCEREXPLIC']; ?>';
                                    document.getElementById('div_beneficios_tercero').appendChild(textAreaDescriBeneficiosTercero);
                                } else {
                                    check_ha_tenido_beneficios_tercero.removeAttribute('checked');
                                }

                                if (bool_ok_verif) {
                                    check_acepto_verificacion.setAttribute('checked', '');
                                } else {
                                    check_acepto_verificacion.removeAttribute('checked');
                                }
                                if (check_acepto_PTEE) {
                                    check_acepto_PTEE.setAttribute('checked', '');
                                } else {
                                    check_acepto_PTEE.removeAttribute('checked');
                                }

                            }
                            //Evento Submit del form de la sección 10.
                            form_PTEE.addEventListener('submit', function(event) {
                                <?php $_SESSION['seccion_IX_completada'] = '1'; ?>
                                event.preventDefault(); // Prevent the form from submitting normally
                                console.log("entró al submit 9");
                                // Get the form data
                                var formData = new FormData(event.target);
                                // Send the form data to server

                                var arrayInputs = form_PTEE.querySelectorAll("input, button, textarea");
                                arrayInputs.forEach(function(element) {
                                    element.disabled = true; // To disable
                                });
                                boton_guardar = document.getElementById("guardar_IX");
                                boton_guardar.innerText = " SECCIÓN COMPLETADA ";
                                boton_guardar.className = " btn btn-success ";
                                boton_guardar.disabled = true;

                                // Mostrar spinner
                                const spinner = document.getElementById("spinnerOverlay");
                                spinner.style.display = "flex";

                                fetch('BACK/PTEE.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        //document.getElementById("result_9").innerHTML = data; // Verificación exitosa
                                        // Realiza cualquier acción necesaria aquí

                                        var nav_pill_10 = document.getElementById('v-pills-link10-tab');
                                        nav_pill_10.style.backgroundColor = '#139c49';
                                        nav_pill_10.innerHTML += '&nbsp;<i class="fa fa-check-circle fa-lg" style="--fa-primary-color: #5ce665; --fa-secondary-color: #5ce665; --fa-secondary-opacity: 0.2;"></i>';
                                        nav_pill_10.style.color = '#f7f7f7';
                                        saveActiveTabBeforeReload();
                                        setTimeout(function() {
                                            location.reload();
                                        }, 1500);
                                    })
                                    .catch(error => {
                                        console.error("Error:", error);

                                    });
                            });
                        </script>
                    </div> <!-- End of Tab pannel -->
                </div> <!-- End of Tab content -->
            </div>
        </div> <!-- End of Row div -->
        <!--Spinner oculto al inicio -->
        <div id="spinnerOverlay"
            style="display:none;
                    position:fixed;
                    top:0;left:0;width:100%;height:100%;
                    background:rgba(255,255,255,0.8);
                    z-index:9999;
                    justify-content:center;
                    align-items:center;">
            <div class="spinner-border text-primary" role="status" style="width:4rem;height:4rem;">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <div style="margin-top:10px;font-weight:bold;">Procesando Datos...</div>
        </div>
        <br>
        <?php
        include("FRONT/footer.php");
        ?>
        <script type="text/javascript">
            var razon_social = document.getElementById("razon_social");

            var texto_operaciones = document.getElementById("texto_disclaimer_operaciones");
            var texto_implementacion_sistema = document.getElementById(
                "texto_disclaimer_implementacion_sistema");
            var texto_revision_FPADM = document.getElementById("texto_disclaimer_revision_FPADM");
            var texto_empresa_vinculado_procesos = document.getElementById('texto_empresa_vinculado_procesos');
            var texto_tiene_politica_anticorrupcion = document.getElementById('texto_tiene_politica_anticorrupcion');
            var texto_tiene_sanciones_regulatorias = document.getElementById('texto_tiene_sanciones_regulatorias');

            //Función que actualiza el nombre de la empresa en los disclaimers
            document.addEventListener('DOMContentLoaded', function() {
                texto_operaciones.innerHTML = texto_operaciones.innerHTML.replace(/{empresa}/g, razon_social.value);
                texto_implementacion_sistema.innerHTML = texto_implementacion_sistema.innerHTML.replace(/{empresa}/g, razon_social.value);
                texto_revision_FPADM.innerHTML = texto_revision_FPADM.innerHTML.replace(/{empresa}/g, razon_social.value);
                texto_empresa_vinculado_procesos.innerHTML = texto_empresa_vinculado_procesos.innerHTML.replace(/{empresa}/g, razon_social.value);
                texto_tiene_politica_anticorrupcion.innerHTML = texto_tiene_politica_anticorrupcion.innerHTML.replace(/{empresa}/g, razon_social.value);
                texto_tiene_sanciones_regulatorias.innerHTML = texto_tiene_sanciones_regulatorias.innerHTML.replace(/{empresa}/g, razon_social.value);

                //se crea la lógica que permita vigilar si al menos 1 check dentro de los beneficiarios finales indica que la persona goza de reconocimiento público.
                //Para lo anterior, se crea  una variable con valor cero, y cambiará a 1 en el caso en que al menos 1 de los beneficiarios se marque verde en el check de Goza reconocimiento público.
                var hay_al_menos_una_persona_que_es_pep = 0; //Se crea en valor cero, cambiará a 1 si al menos una persona se marca como PEP:
                let inputsGozaReconBen = document.querySelectorAll('input[name="goza_reconocimiento_publico_adicional[]"]');
                inputsGozaReconBen.forEach(input => {
                    if (input.checked == true) {
                        hay_al_menos_una_persona_que_es_pep = 1;
                    }
                });
                // Al pasar por el anterior bloque, la lógica definirá si la variable tomó el valor de 1 o si permanece en cero.
                // A continuación, validamos si el tab #6 correspondiente a la sección #6 - Relacionamiento PEP se mostrará o no dependiendo de si existe al menos una persona marcada como PEP:
                if (hay_al_menos_una_persona_que_es_pep) {
                    mostrarTabRelacionamientoPEP();
                } else {
                    ocultarTabRelacionamientoPEP();
                }

                //Se crea la lógica para hacer que la tab de PTEE sea visible si se seleccionó el tipo de contraparte: Proveddor/Contratista :
                const tipo_contraparte = document.getElementById("tipo_contraparte");
                const selectedOption = tipo_contraparte.options[tipo_contraparte.selectedIndex].value;
                if (selectedOption == '1') {
                    mostrarTabPTEE();
                } else {
                    ocultarTabPTEE();
                }
                //verificarSeccionesCompletadas();
            });

            document.addEventListener('change', function() {
                //Se crea la lógica para hacer que la tab de PTEE sea visible si se seleccionó el tipo de contraparte: Proveddor/Contratista :
                var tipo_contraparte = document.getElementById('tipo_contraparte');
                if (tipo_contraparte.selectedIndex == '1') {
                    mostrarTabPTEE();
                } else {
                    ocultarTabPTEE();
                }

                //verificarSeccionesCompletadas();
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                //---Selecciona todos los tabs---
                const tabs = document.querySelectorAll('[data-bs-toggle="pill"], [data-mdb-toggle="pill"]');

                //---Restaurar la pestaña activa guardada---
                const lastActiveTab = localStorage.getItem("activeTab");
                if (lastActiveTab) {
                    const tabToActivate = document.querySelector(`[href="${lastActiveTab}"]`);
                    if (tabToActivate) {
                        //Si usas Bootstrap
                        if (typeof bootstrap !== "undefined" && bootstrap.Tab) {
                            const tab = new bootstrap.Tab(tabToActivate);
                            tab.show();
                        }
                        //Si usas MDBootstrap
                        if (typeof mdb !== "undefined" && mdb.Tab) {
                            const tab = new mdb.Tab(tabToActivate);
                            tab.show();
                        }
                    }
                }

                //---Guardar pestaña activa al hacer clic---
                tabs.forEach(tab => {
                    tab.addEventListener("click", function() {
                        const target = this.getAttribute("href");
                        localStorage.setItem("activeTab", target);
                    });
                });

                //---Si haces reload con JS, guarda la pestaña activa antes ---
                window.saveActiveTabBeforeReload = function() {
                    const activePane = document.querySelector(".tab-pane.active.show");
                    if (activePane) {
                        localStorage.setItem("activeTab", "#" + activePane.id);
                    }
                };
            });
        </script>
    </body>

    </html>

<?php
} else header('Location: ' . $parametros["SAGINDEX"]);
?>