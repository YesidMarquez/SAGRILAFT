<?php
    include_once('../RESOURCES/TCPDF/tcpdf.php');
    include_once('../BACK/funciones.php');
     
    function generarPdfRespuestas(){ //$arrayData es un array asociativo que contiene los campos de la base de datos.
        // create a new TCPDF object
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $array_form_general = devolverAutocompletadoFormTotal($_SESSION['user_id']);
        //$array_seccion_1 = devolverAutocompletadoFormSeccion1($_SESSION['user_id']);
        
        // set document information
        $pdf->SetCreator('Comercial Business');
        $pdf->SetAuthor('Cristian Alberto Ramírez Muñoz');
        $pdf->SetTitle('PDF de Respuestas SAGRILAFT');
        $pdf->SetSubject('SAGRILAFT');
        $pdf->SetKeywords('Form, Data, Políticas, SAGRILAFT, LAFT, FPADM, PTEE, PEP, CUMPLIMIENTO, COMPLIANCE');
       
        
        $name = $_SESSION['user_name'];
        $id = $_SESSION['user_id'];
                
        // set a font
        //$pdf->SetFont('helvetica', 'B', 16);
        
        // add a new page to the PDF document
        $pdf->AddPage();
            $pdf->Rect(0,0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'DF', "", array(246,246,246));
            // set default header data
            $pdf->SetHeaderData("", "", 'CONSECUTIVO FORMULARIO: '.$array_form_general['FORMCODIGO'] , array(200,200,200), array(200,200,200) );
            $pdf->Header();
            $marca_agua = '../IMG/confidencial.png';
            
            /* $pdf->Ln(10); */
            /* $pdf->Write(0, 'INFORMACIÓN GENERAL', '', 0, 'L', true, 0, false, false, 0);
            // add some vertical space
            $pdf->Ln(10); */
            
            // set a font
            //$pdf->SetFont('helvetica', 'N', 16);
            /*      
            //$pdf->Write(0, 'Fecha de diligenciamiento: '.$_SESSION['TOTAL_RESPUESTAS']['FORMFECDIL'], '', 0, 'L', true, 0, false, false, 0);
            $pdf->Cell(0,10, 'Fecha de diligenciamiento: '.$_SESSION['TOTAL_RESPUESTAS'][],0,1,'L');
            //$pdf->Write(0, 'NIT de la empresa: '        .$_SESSION['TOTAL_RESPUESTAS']['FORMNITEMP'], '', 0, 'L', true, 0, false, false, 0);
            $pdf->Cell(0,10, 'NIT de la empresa: '        .$_SESSION['TOTAL_RESPUESTAS'][''],0,1,'L');
            //$pdf->Write(0, 'DV:  '                      .$_SESSION['TOTAL_RESPUESTAS']['FORMNITDV'], '', 0, 'L', true, 0, false, false, 0);
            $pdf->Cell(0,10, 'DV:  '                       .$_SESSION['TOTAL_RESPUESTAS'][''],0,1,'L');                                   
            //$pdf->Write(0, 'Tipo de Contraparte:  '     .devolverTipoContraparte($_SESSION['TOTAL_RESPUESTAS']['FORMTIPCONT']) , '', 0, 'L', true, 0, false, false, 0);
            $pdf->Cell(0,10, 'Tipo de Contraparte:  '     .$_SESSION['TOTAL_RESPUESTAS']['']),0,1,'L');
            //$pdf->Write(0, 'Razón Social:  '            .$_SESSION['TOTAL_RESPUESTAS']['FORMRAZSOC'] , '', 0, 'L', true, 0, false, false, 0);
            $pdf->Cell(0,10, 'Razón Social:  '            .$_SESSION['TOTAL_RESPUESTAS'][''] ,0,1,'L');            
            $pdf->Write(0, 'Telefono corporativo:  '      .$_SESSION['TOTAL_RESPUESTAS'][''] , '', 0, 'L', true, 0, false, false, 0);
            $pdf->Write(0, 'Celular corporativo:  '       .$_SESSION['TOTAL_RESPUESTAS'][''] , '', 0, 'L', true, 0, false, false, 0);
            
            // add some vertical space
            $pdf->Ln(10);
            
            $pdf->Write(0, '¿Está obligado a contratar Revisor Fiscal?:  '    .$revisor_fiscal , '', 0, 'L', true, 0, false, false, 0);
            if ($revisor_fiscal=='Si') {
                $pdf->Write(0,10, 'Nombre del Revisor Fiscal: '    .$_SESSION['TOTAL_RESPUESTAS'][''] , '', 0, 'L', true, 0, false, false, 0);       
                $pdf->Write(0,10, 'Tipo de Documento del Revisor Fiscal: '    .$_SESSION['TOTAL_RESPUESTAS']['']) , '', 0, 'L', true, 0, false, false, 0);
                $pdf->Write(0,10, 'Nro documento Revisor Fiscal: '    .$_SESSION['TOTAL_RESPUESTAS'][''] , '', 0, 'L', true, 0, false, false, 0);       
            
            }
            // add some vertical space
            $pdf->Ln(10);
            //$pdf->Write(0, 'Tipo de Empresa: '    .devolverTipoEmpresa($_SESSION['TOTAL_RESPUESTAS']['FORMTIPEMP']) , '', 0, 'L', true, 0, false, false, 0);
            $pdf->Cell(0,10, 'Tipo de Empresa: '    .$_SESSION['TOTAL_RESPUESTAS']['']),0,1,'L');
            
            //$pdf->Write(0, 'Actividad Económica Empresa: '    .devolverActividadEconomicaEmpresa($_SESSION['TOTAL_RESPUESTAS']['FORMACTECON']) , '', 0, 'L', true, 0, false, false, 0);
            $html_act_econ_emp = '<p> Actividad Económica Empresa: </p>   ';
            //$pdf->Cell(0,10, ''    .devolverActividadEconomicaEmpresa($_SESSION['TOTAL_RESPUESTAS']['FORMACTECON']),0,1,'L',false,"",2);
            $pdf->writeHTML($html_act_econ_emp,true,0,true,0); */
            $revisor_fiscal;
            $retval= ($array_form_general['FORMCONTREVFIS'])?$revisor_fiscal='Si':$revisor_fiscal='No';
                
        //Página #1 - INFORMACIÓN GENERAL
            $html_seccion_1 = '
            <!DOCTYPE html>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <html>
                <head>
                    <style>
                        table {
                        border-collapse: collapse;
                        border: 2px solid rgb(90,90,90);
                        letter-spacing: 1px;
                        }
                    
                        td, th {
                        border: 1px solid rgb(70,70,70);
                        padding: 10px 20px;
                        }
                    
                        td {
                        text-align: center;
                        }
                    </style>
                </head>  
                <body>
                    <p> </p> <h3 style="text-align:center;">SECCIÓN I. INFORMACIÓN GENERAL </h3> <p></p>
                    <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                        <tr>
                            <th style="text-align center"><b>Fecha diligenciado</b></th>                
                            <th style="text-align center"><b>NIT</b></th>                
                            <th style="text-align center"><b>Dígito de verificación</b></th>                
                            <th style="text-align center"><b>Razón social</b></th>
                        </tr>
                        <tr>
                            <td style="text-align center">'.$array_form_general['FORMFECDIL'].'</td>
                            <td style="text-align center">'.$array_form_general['FORMNITEMP'].'</td>
                            <td style="text-align center">'.$array_form_general['FORMNITDV'].'</td>
                            <td style="text-align center">'.$array_form_general['FORMRAZSOC'].'</td>
                        </tr>
                    </table>
                    <p>   </p>
                    <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;"> 
                        <tr>
                            <th style="text-align center"><b>Tipo de contraparte</b></th>                
                            <th style="text-align center"><b>Teléfono corporativo</b></th>                
                            <th style="text-align center"><b>Celular corporativo</b></th>  
                        </tr>
                        <tr>
                            <td style="text-align center">'.devolverTipoContraparte($array_form_general['FORMTIPCONT']).'</td>
                            <td style="text-align center">'.$array_form_general['FORMTELCOR'].'</td>
                            <td style="text-align center">'.$array_form_general['FORMCELCOR'].'</td>
                        </tr>
                    </table>
                    <p>   </p>
                    <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                        <tr>
                            <th style="text-align center"><b>¿Está obligado a contar con revisor fiscal?</b></th>                
                            <th style="text-align center"><b>Nombre del revisor fiscal</b></th>                
                            <th style="text-align center"><b>Tipo de documento del revisor fiscal</b></th>                
                            <th style="text-align center"><b>Número de documento del revisor fiscal</b></th>            
                        </tr>
                        <tr>
                            <td>'.$revisor_fiscal.'</td>
                            <td>'.$array_form_general['FORMNOMREVFIS'].'</td>
                            <td>'.devolverTipoDocumento($array_form_general['FORMTIPDOCREVFIS']).'</td>
                            <td>'.$array_form_general['FORMDOCIDREVFIS'].'</td>
                        </tr>            
                    </table>
                    <p>   </p>
                    <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                        <tr>
                            <th style="text-align center"><b>Tipo de empresa</b></th>
                            <th style="text-align center"><b>Actividad económica de la empresa</b></th>
                        </tr>
                        <tr>
                            <td style="text-align center">'.devolverTipoEmpresa($array_form_general['FORMTIPEMP']).'</td>
                            <td style="text-align center">'.devolverActividadEconomicaEmpresa($array_form_general['FORMACTECON']).'</td>
                        </tr>
                    </table>
                    <p>   </p>
                
            ';     

            $pdf->writeHTML($html_seccion_1,true,0,true,0);
            $pdf->Image($marca_agua, 0, 245, 60, 27, '', '', '', false, 300, 'C', false, false, 0);
            
        //Página #2
        $pdf->AddPage();
            $pdf->Rect(0,0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'DF', "", array(246,246,246));
            // set default header data
            $pdf->SetHeaderData("", "", 'CONSECUTIVO FORMULARIO: '.$array_form_general['FORMCODIGO'] , array(200,200,200), array(200,200,200) );
            $pdf->Header();
            $marca_agua = '../IMG/confidencial.png';
           
        $html_contactos = '        
                <p><h3 style="text-align:center;">Personas de Contacto</h3></p>                   
                <table cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                    <tr>
                        <th style="text-align center"><h4>Nombre contacto</h4></th>
                        <th style="text-align center"><h4>Teléfono contacto</h4></th>
                        <th style="text-align center"><h4>Correo contacto</h4></th>
                        <th style="text-align center"><h4>Cargo contacto</h4></th>
                    </tr>            
            ';
            $array_contactos = devolverContactosActivosContraparte($id);//Obtenemos el array de contactos activos de la contraparte para imprimirlos en el PDF.
            for ($indice = 0 ; $indice < count($array_contactos) ; $indice++) {
                $html_contactos = $html_contactos . '
                <tr>
                    <td><u>'.$array_contactos[$indice]['SAGCONTNOM'].'</u></td>
                    <td><u>'.$array_contactos[$indice]['SAGCONTTEL'].'</u></td>
                    <td><u>'.$array_contactos[$indice]['SAGCONTCOR'].'</u></td>
                    <td><u>'.$array_contactos[$indice]['SAGCONTCARG'].'</u></td>
                </tr>
                ';
            }
            $html_contactos =  $html_contactos . '</table> ';
            $pdf->writeHTML($html_contactos,true,0,true,0);
            $pdf->Image($marca_agua, 0, 245, 60, 27, '', '', '', false, 300, 'C', false, false, 0);
            
        //Página #3
        /* $pdf->AddPage();
            $pdf->Rect(0,0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'DF', "", array(246,246,246));
            // set default header data
            $pdf->SetHeaderData("", "", 'CONSECUTIVO FORMULARIO: '.$array_form_general['FORMCODIGO'] , array(200,200,200), array(200,200,200) );
            $pdf->Header();
            $marca_agua = '../IMG/confidencial.png';
            
        // add form data to the PDF document
            $pdf->Cell(0, 10, 'Name: ' . $name, 0, 1, 'L');
            $pdf->Cell(0, 10, 'ID: ' . $id, 0, 1, 'L');
            //$pdf->Write(0, , '', 0, 'L', true, 0, false, false, 0);
            $pdf->Image($marca_agua, 0, 245, 60, 27, '', '', '', false, 300, 'C', false, false, 0);
         */
        //Página #3
        $pdf->AddPage();
            $pdf->Rect(0,0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'DF', "", array(246,246,246));
            // set default header data
            $pdf->SetHeaderData("", "", 'CONSECUTIVO FORMULARIO: '.$array_form_general['FORMCODIGO'] , array(200,200,200), array(200,200,200) );
            $pdf->Header();
            $marca_agua = '../IMG/confidencial.png';
            
            $nacion_internac = "";
            $ciu_pais= "";
            if (isset($array_form_general['FORMCONTRINTERNAC']) && $array_form_general['FORMCONTRINTERNAC'] == '0' )
            {$nacion_internac="Nacional";$ciu_pais=devolverCiudad($array_form_general['FORMCIUDAD']).', COLOMBIA'; }
            else {$nacion_internac="Internacional";$ciu_pais= $array_form_general['FORMCIUDPAIS'];}
            $html_contraparte = '
            <p> <h3 style="text-align:center;">SECCIÓN II. INFORMACIÓN GENERAL II</h3>  </p>
            <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                <tr>
                    <th style="text-align center"><b>Es una contraparte</b></th>                
                    <th style="text-align center"><b>Ciudad y país</b></th>                
                    <th style="text-align center"><b>Dirección</b></th>
                </tr>
                <tr>
                    <td style="text-align center";>'.$nacion_internac.'</td>
                    <td style="text-align center";>'.$ciu_pais.'</td>
                    <td style="text-align center";>'.$array_form_general['FORMDIRECC'].'</td>
                </tr>
                <p></p>
            </table>
            '; 
            $html_representante_legal_1 = '
            <p> <h3 style="text-align:center;">Información del representante legal</h3>  </p>
            <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                <tr>
                    <th style="text-align center"><b>Nombre Representante Legal</b></th>                
                    <th style="text-align center"><b>Correo Representante Legal</b></th>
                </tr>
                <tr>
                    <td style="text-align center">'.$array_form_general['FORMNOMREPLEG'].'</td>
                    <td style="text-align center">'.$array_form_general['FORMCORREPLEG'].'</td>
                </tr>
                <p></p>
            </table>
            ';
            $html_representante_legal_2 = '
            <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                <tr>
                    <th style="text-align center"><b>Tipo de Documento</b></th>                
                    <th style="text-align center"><b>Número de Documento</b></th>                
                    <th style="text-align center"><b>Teléfono del Representante Legal</b></th>
                </tr>
                <tr>
                    <td style="text-align center">'. devolverTipoDocumento($array_form_general['FORMTIPDOREPLEG']).'</td>
                    <td style="text-align center">'.$array_form_general['FORMDOCREPLEG'].'</td>
                    <td style>'.$array_form_general['FORMTELREPLEG'].'</td>
                </tr>
                <p></p>
            </table>
            '; 
            $pdf->writeHTML($html_contraparte,true,0,true,0); 
            $pdf->writeHTML($html_representante_legal_1,true,0,true,0);
            $pdf->writeHTML($html_representante_legal_2,true,0,true,0);
            $pdf->Image($marca_agua, 0, 245, 60, 27, '', '', '', false, 300, 'C', false, false, 0);
        
        //Página #4
        $pdf->AddPage();
            $pdf->Rect(0,0, $pdf->getPageWidth(), $pdf->getPageHeight(), 'DF', "", array(246,246,246));
            // set default header data
            $pdf->SetHeaderData("", "", 'CONSECUTIVO FORMULARIO: '.$array_form_general['FORMCODIGO'] , array(200,200,200), array(200,200,200) );
            $pdf->Header();
            $marca_agua = '../IMG/confidencial.png';
            $html_beneficiarios = '
            <p> <h3 style="text-align:center;">SECCIÓN III. INFORMACIÓN DE BENEFICIARIOS FINALES</h3>  </p> '; 
            
            $array_beneficiarios =devolverBeneficiariosActivosContraparte($id);//Obtenemos el array de Beneficiarios activos de la contraparte para imprimirlos en el PDF.
             for ($indice = 0 ; $indice < count($array_beneficiarios) ; $indice++) {
                $html_beneficiarios = $html_beneficiarios . '
                <table  cellpadding="1" cellspacing="1" border="1" style="text-align:center;">
                    <tr> 
                        <th style="text-align center"><b>Nombre del beneficiario</b></th>
                        <th style="text-align center">'.$array_beneficiarios[$indice]['SAGBENENOMBRE'].'</th>                
                        <th style="text-align center"><b>Tipo Identificación del beneficiario</b></th>
                        <th style="text-align center">'.devolverTipoDocumento($array_beneficiarios[$indice]['SAGBENETIPID']).'</th>
                        <th style="text-align center"><b>Número Identificación del beneficiario</b></th>
                        <th style="text-align center">'.$array_beneficiarios[$indice]['SAGBENENUMIDE'].'</th>
                    </tr>
                ';
            } 
            $html_beneficiarios =  $html_beneficiarios . '</table> ';
            $pdf->writeHTML($html_beneficiarios,true,0,true,0);
            $pdf->Image($marca_agua, 0, 245, 60, 27, '', '', '', false, 300, 'C', false, false, 0);
        //Close and output PDF document
        //$pdf->lastPage();
        
        // save the PDF document to a file
        $pdf->Output(__DIR__.'/repositorio_respuestas/respuestas_cliente_'.$id.'.pdf', 'F'); //
            
    }
    
    
?>