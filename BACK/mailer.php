<?php
    include_once('../BACK/con_db.php');
    include_once('../BACK/funciones.php');
    //include_once('../FRONT/generador_PDF.php');    
    //generarPdfRespuestas();
    
    function notificarClientePorCorreo( $cliente,$id, $correo_enviar_copia){  
        require('../RESOURCES/PHPMAILER/class.phpmailer.php');
        require('../RESOURCES/PHPMAILER/class.smtp.php');
        //require('../BACK/con_db.php');
        
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);
        
        try {           
            $parametros=devolverParametrosGenerales();
            $oficial_cumplimiento= $parametros['SAGMAILOFICUMPLI'];  
            
            //Server settings
            $mail->SMTPDebug = false;                                   //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = $parametros['SAGSMTPHOST'];                     //Set the SMTP server to send through
            $mail->SMTPAuth   = $parametros['SAGSMTPAUTH'];                                    //Enable SMTP authentication
            $mail->Username   = $parametros['SAGSMTPUSERNAME'];                      //SMTP username
            $mail->Password   = $parametros['SAGSMTPPWD'];                               //SMTP password
            $mail->SMTPSecure = $parametros['SAGSMTPSECURE'];     //PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = $parametros['SAGSMTPPORT'];                     //TCP port 465 to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
            
            //Recipients
            $mail->setFrom($parametros['SAGSMTPSETFROM'], 'Canal de Notificaciones MC');
            $mail->addAddress($parametros['SAGMAILLISTDISTR'], 'Lista Distribución Sagrilaft MC');

			//$mail->addAddress($parametros['SAGMAILOFICUMPLI'], 'Oficial de Cumplimiento MC'); 
            //$mail->addAddress($parametros['SAGSMTPMAILTEST'], 'Usuario receptor de Pruebas');     //Add a recipient
            $mail->addAddress($correo_enviar_copia, 'Contraparte');
            //$mail->addAddress('cristian.ramirez@mc.net.co', 'Yesid Marquez');  
            //$mail->addReplyTo('info@example.com', 'Information');
            /*$mail->addCC('cc@example.com');
            $mail->addBCC('bcc@example.com'); */
            
            //Attachments
            //$mail->addAttachment('../FRONT/repositorio_respuestas/respuestas_cliente_'.$_SESSION['user_id'].'.pdf','Formato SAGRILAFT Diligenciado por '.$cliente.'.pdf');         //Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');  */   //Optional name
            
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Formulario SAGRILAFT COMPLETADO!!';
            //$mail->Body    = 'El formulario SAGRILAFT del cliente <b>'.$cliente.'</b> ha sido <b>COMPLETADO!!</b> <br><br>';
            /* 
            <p style="margin: 30px 0 30px 0;">
                Adjunto encontrará un documento PDF con sus respuestas.
            </p> */
            $texto = utf8_decode('
                <!DOCTYPE html>
                <html lang="es">
                <head>                
                    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                    <style type="text/css">
                    img {
                            width: 100%;
                            height: 50%;                 
                            padding: 0;
                            display:block;
                            margin:auto;
                        }
                    </style>
                </head>
                <body style="background-color: aliceblue; margin: 0 !important; padding: 60px 0 60px 0 !important;">
                    <img src="https://incentivosfil.mc.net.co/media/img/header.png" >
                    <table border="0" cellspacing="0" cellpadding="0" role="presentation" width="100%">
                        <tr>
                            <td bgcolor="aliceblue" style="font-size: 0;"></td>
                            <td bgcolor="white" width="600" style="border-radius: 4px; color: grey; font-family: sans-serif; font-size: 18px; line-height: 28px; padding: 40px 40px;">
                                <article>
                                    <h1 style="color: black; font-size: 32px; font-weight: bold; line-height: 36px; margin: 0 0 30px 0;">¡¡Hemos recibido sus respuestas!!</h1>
                                    <br>
                                    <p style="margin: 30px 0 30px 0;">El formulario <b>SAGRILAFT</b> de la contraparte que se registró como: <b>').utf8_decode($cliente).utf8_decode('</b> con ID: <b>'.$id.'</b> se encuentra en estado: <b>COMPLETADO</b>!!</p>                            
                                    <p style="margin: 30px 0 30px 0;">
                                        Estimado usuario. <br><br>
                                        Gracias por su tiempo y esfuerzo al completar nuestro formulario de conocimiento de contrapartes.
                                        <br>
                                        Valoramos enormemente su confianza en nuestros servicios y nos comprometemos a utilizar esta información bajo los más estrictos estándares de conservación y confidencialidad de la información.
                                        <br><br>
                                        Si tiene alguna pregunta o necesita asistencia adicional, no dude en ponerse en contacto con nosotros:<br>Oficial de cumplimiento: <strong>'.$oficial_cumplimiento.'</strong><br>
                                    </p>
                                </article>
                            </td>
                            <td bgcolor="aliceblue" style="font-size: 0;"></td>
                        </tr>
                    </table>
                    <img src="https://incentivosfil.mc.net.co/media/img/header.png">
                </body>
                </html>
            '); // con NIT: <b>'.$_SESSION['user_id'].'</b> 
            $texto_analista= '<br> El formulario SAGRILAFT ha sido completado.';
            $mail->AltBody = '<br> El formulario SAGRILAFT ha sido completado.';
            
            $mail->Body    = $texto;
            
            $mail->send();
            echo 'Correo Enviado';
        } catch (Exception $e) {
            echo "Error en el envío del correo. Código de Error: {$mail->ErrorInfo}";
        }
    }
?>