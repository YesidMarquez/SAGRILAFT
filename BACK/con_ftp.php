<?php
    include('../BACK/con_db.php');
    
    $parametros = devolverParametrosGenerales();
    //Settings del servidor FTP:
    $host       = $parametros['SAGFTPSERVER'];
    $username   = $parametros['SAGFTPUSR'];
    $passwd     = $parametros['SAGFTPSCRT'];
    $puerto     = $parametros['SAGFTPPORT'];  

    // crear una conexión
    $conn_FTP = ftp_connect($host, $puerto);
    
    // verificar la conexión
    if (!$conn_FTP) {
        die('No se pudo conectar al servidor FTP');
    }

    // iniciar sesión con las credenciales de usuario
    if (!ftp_login($conn_FTP, $username, $passwd)) {
        die('No se pudo iniciar sesión en el servidor FTP');
    }

    // habilitar el modo pasivo
    if (!ftp_pasv($conn_FTP, true)) {
        die('No se pudo habilitar el modo pasivo');
    }
    
    // realizar operaciones FTP, como subir o descargar archivos
?>