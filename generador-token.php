<?php
    //$urlParams = explode('/', $_SERVER['REQUEST_URI']);
    //$parametroURL= explode('?',$urlParams[count($urlParams) -1]);
    
    function generateToken($id) {
        $secretKey = '*Media.2023*'; // You can use any string here as a secret key
        return hash('sha256', $id . $secretKey);
    }
    function token_es_valido($usuario, $token){
        $generar_token_verificacion = generateToken($usuario);
         return($generar_token_verificacion === $token);         
    } 

    $usr='';
    if (isset($_POST['usuario_sagrilaft']) ) {
        $usr = $_POST['usuario_sagrilaft'];
        $usr_tkn=generateToken($usr);        
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador Token de Usuario</title>
    <title>Login SAGRILAFT MC</title>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <!-- Importando CSS y JS de MDB (Material Design Bootstrap) -->
    <link href="CSS/mdb.min.css" rel="stylesheet">
    <script src="JS/mdb.min.js"></script>
    <!-- Importando CSS y JS de DataTables, PDFMake, GZIP y BOOTSTRAP 5 -->
    <link href="/insignias/JS/RESOURCES/DataTables/datatables.min.css" rel="stylesheet"> 
    <script src="/insignias/JS/RESOURCES/DataTables/datatables.min.js"></script>
    <!-- Importando CSS y JS de Font Awesome -->
    <link href="RESOURCES/FONT-AWESOME/font-awesome.css" rel="stylesheet">
    <!-- CSS personalizado para el sitio -->
    <link href="CSS/estilos_propios.css" rel="stylesheet">
</head>
<body>
    <section>
        <form action="#" method="POST" id="form">
            <div class="row justify-content-center align-middle text-center my-3">
                <div class="input-group  my-3 justify-content-center  text-center col-5"> <!-- offset-md-4  -->
                <br><br>
                </div>
                <div class="input-group  my-3 justify-content-center  text-center col-5"> <!-- offset-md-4  -->
                    <h2><i class="fa fa-user prefix grey-text "></i> Generar Token de Usuario </h2>
                    <br><br><br>
                    <label class="form-label col-12" > Generador de tokens de seguridad para los usuarios del sistema <strong>SAGRILAFT MC.</strong></label>
                    <div class="form-group col-4">                    
                        <br><br>
                        <input type="text" class= "form-control form-control-sm " required name="usuario_sagrilaft" id="usuario_sagrilaft" placeholder="usuario"> 
                        <button type="submit" class="btn btn-success btn-sm p-1 my-1">Generar Tóken</button>
                    </div>
                </div>
                <!-- <div class="input-group  my-3 justify-content-center  text-center col-12"> <!-- offset-md-4  --> 
                    <div class="form-group col-8">
                        <input type="text" readonly class= "form-control form-control-sm col-12" maxlength="70"  name="token_sagrilaft" id="token_sagrilaft" placeholder="Token"> 
                    </div>
                <!-- </div> -->
            
            </div>
        </form>
    </section>

</body>
<script type="text/javascript">
    /* var form = document.getElementById("form").addEventListener("submit",function(event){
        event.preventDefault(); //evita que se recargue la pagina al hacer submit del formulario
        var formData = new FormData(event.target);
        var usuario;
        formData.forEach(function(value, key){
            console.log(key + ': ' + value);
            usuario = value;
        });
        
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'generador_token.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                alert(xhr.responseText);
            }
        }
        console.log(usuario);
        xhr.send('&usuario=' + usuario);
        
        
    }); */
</script>

<script type="text/javascript"> 
        $(document).ready(function(){
             
            document.getElementById("usuario_sagrilaft").value= "<?php echo $usr; ?>";
            document.getElementById("token_sagrilaft").value= "<?php echo $usr_tkn; ?>";
        })  
        </script>
</html>