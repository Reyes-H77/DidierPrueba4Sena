<?php
session_start();
require_once("config/database.php");
$db = new Database();
$con = $db->conectar();

?>

<?php
if (isset($_POST['btn1'])) {


    $Placa = $_POST['Placa'];
    $marca_moto = $_POST['m1'];
    $tipo_moto = $_POST['m2'];
    $modelo = $_POST['m3'];
    $precio = $_POST['m4'];
    $fecha_compra = $_POST['m5'];
    $documento = $_POST['documento'];

    $sql = $con->prepare("SELECT * FROM compras WHERE placa = '$Placa'");
    $sql->execute();

    $fila = $sql ->  fetchAll(mode: PDO::FETCH_ASSOC);
    if ($fila) {
        echo '<script>alert ("Placa Existen //Cambielos//");</script>';
        echo '<script>window.location="compras.php"</script>';
    }

else 
    if($Placa=="" || $marca_moto=="" || $tipo_moto=="" || $modelo=="" || $precio=="" || $fecha_compra==""|| $documento=="")
    {
        echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
        echo '<script>window.location="compras.php"</script>';
    }

else
{
    $insertSQL = $con->prepare("INSERT INTO compras (placa, marca_moto, tipo_moto, modelo, precio, fecha_compra, documento ) 
    VALUES ('$Placa', '$marca_moto', '$tipo_moto', '$modelo' , '$precio' , '$fecha_compra' , '$documento')");
    $insertSQL->execute();
     echo '<script>alert ("Compra EXITOSA");</script>';
    echo '<script>window.location="index.php"</script>';    
}    
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>registrarme</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Favicon -->
    <link href="img/LOGO.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Rubik:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    
    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top py-0 pe-5">
        <a href="index.html" class="navbar-brand ps-5 me-0">
        <img src="img/logo3.png">
        </a>

       
    </nav>
    <!-- Navbar End -->

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container-fluid" style="border-top: 1px solid #E1E1E1; padding: 20px; ">
            <div class="row gy-5 gx-4">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
                    <!-- LIBRE -->
                   
                </div>
            </div>
        </div>
    </div>
    <div class="container" align="center">
        <fieldset class="mb-4">
            <legend><i class="fas fa-user" ></i> &nbsp; Compra Moto</legend>
                <form role="form" class="form-horizontal" method="post" name="form1" id="form1"  autocomplete="off">
                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>PLACA </strong></label>
                                            <input type="text" id="Placa" class="form-control Input" name="Placa" maxlength="8" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>MARCA DE LA MOTO </strong></label>
                                        <input type="text" id="m1" class="form-control Input" name="m1" maxlength="10" required>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">

                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>TIPO DE MOTO </strong></label>
                                        <input type="text" id="m2" class="form-control Input" name="m2" maxlength="10" required>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">

                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>MODELO </strong></label>
                                        <input type="text" id="m3" class="form-control Input" name="m3" maxlength="90" required>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">

                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>PRECIO </strong></label>
                                        <input type="text" id="m4" class="form-control Input" name="m4" maxlength="12" required>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>FECHA DE COMPRA </strong></label>
                                        <input type="datetime-local" id="m5" class="form-control Input" name="m5" maxlength="12" required>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="col-12 col-md-9">
                            <div class="form-outline mb-4">
                                <div class="mb-4">
                                    <div class="form-outline mb-4">
                                        <label for="cargo" class="nav-link"> &nbsp;<strong>DOCUMENTO </strong></label>
                                        <input type="text" id="documento" class="form-control Input" name="documento" maxlength="12" required>   
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        
                        <input type="submit" name="btn1" id="inicio" value="   Validar  " class="btn btn-info center-block"/>
                    </div><br>
                    <div class="form-group" align="center">
                        <a href="recuperar_cont.php"><h6>Recuperar Contrase&ntilde;a</h6></a>
                    </div>
                    <div class="form-group" align="center">
                        <a href="registrar_usuario.php"><h6>Registrarse</h6></a>
                    </div>
                    <input type="hidden" name="MM_insert" value="form1">
                </form>
            </fieldset>
    </div>

    

    


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

</body>

</html>