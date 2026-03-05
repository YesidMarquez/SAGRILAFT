<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login SAGRILAFT MC</title>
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
    <link rel="icon" href="favicon.ico" type="image/x-icon" sizes ="32x16">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>

<body>
    <section class="vh-100" style="background-color: #a0a0a0;">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card" style="border-radius: 1rem;">
                        <div class="row g-0 align-middle align-items-center">
                            <div class="col-md-6 col-lg-5 d-none d-md-block ">
                                <img src="IMG/jurudi-login.png" alt="login form" class="img-fluid "
                                    style="border-radius: 1rem 0 0 1rem;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    
                                    <form id="form-login-usr" method="POST" action="BACK/procesar_login.php">
                                        <div class="d-flex align-items-center mb-3 pb-1">
                                        <!--<i class="fa fa-cubes fa-2x me-3"  -->
                                            <i class="fa fa-handshake fa-2x me-3" style="color: #ff6219;"></i>
                                            <span class="h1 fw-bold mb-0">SAGRILAFT MC.</span>
                                        </div>
                                        
                                        <h5 class="fw-normal mb-3 pb-3 pt-3" style="letter-spacing: 1px;">Acceda a su
                                            cuenta</h5>
                                        
                                        <div class="form-outline mb-4">
                                            <input type="text" id="usuario" class="form-control form-control-lg"
                                                name="usuario" required autocomplete="off" />
                                            <label class="form-label" for="usuario">Usuario</label>
                                        </div>

                                        <div class="form-outline mb-4">
                                            <input type="password" id="token" class="form-control form-control-lg"
                                                name="token" required />
                                            <label class="form-label" for="token">Token de seguridad</label>
                                        </div>

                                        <div class="pt-1 mb-4">
                                            <button class="btn btn-warning btn-lg btn-block"
                                                type="submit">Ingresar</button>
                                        </div>
                                        <!-- <div class="form-group text-center">
                                            <a class="small text-muted col-12" href="#!" style="color: #393f81;">¿Olvidó
                                                sus credenciales? Click aquí</a>
                                        </div>
                                        <br>
                                        <div class="form-group text-center">
                                            <a href="#!" class="small text-muted col-12">Términos de de uso</a>
                                        </div>
                                        <div class="form-group text-center">
                                            <a href="#!" class="small text-muted col-12">Políticas de privacidad</a>
                                        </div> -->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
        include("FRONT/footer.php");
    ?>
</body>

</html>
<!-- <script type="text/javascript">
    var form_login_usr= document.getElementById('form-login-usr');
    form_login_usr.addEventListener('submit', function(event) {
        
        event.preventDefault(); // Prevent the form from submitting normally
        
        // Get the form data
        var formData = new FormData(event.target);
        //console.log(formData);
        // Convert the form data to JSON format
        var jsonData = {};
        for(var pair of formData.entries()) {
            jsonData[pair[0]] = pair[1];                            
        }
        
        let arrayInputs = form_informacion_general.querySelectorAll("input, select");
        arrayInputs.forEach(function(element) {
            element.disabled = true; // To disable
        });
        boton_guardar= document.getElementById("guardar_I");
        boton_guardar.innerText=" SECCIÓN COMPLETADA "; 
        boton_guardar.className=" btn btn-success ";
        boton_guardar.disabled= true; 
        
                                
        // Convert the JSON data to a string
        var jsonString = JSON.stringify(jsonData);
        
        
        // Send the JSON data to the server and store it in the answers.json file
        fetch('BACK/informacion_general.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: jsonString
        });
    });
</script> -->