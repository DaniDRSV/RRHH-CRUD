<?php
session_start();
if(isset($_SESSION['usuario'])== null){
    Header('Location: index.php');
}
include_once('./conf/conf.php');
$nombre=isset($_GET['usuario']) ? $_GET['usuario']:"";
$usuario=isset($_GET['correo']) ? $_GET['correo']:"";
$error=isset($_GET['error']) ? $_GET['error']:"";
if($error==1){
     echo "<script>alert('El nombre de usuario ya existe pruebe con otro')</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Agregar Usuarios</title>
    <?php
    include_once ('pluginsHead.php');
    ?>
</head>
<body id="body-pd">
    <?php
    include_once ('nav.php');
    ?>
    <br>
    <div class="contenido">
        <form action="crud-usuarios.php" method="POST" class="form-control">
            <input type="hidden" name="bandera" value="1">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" required placeholder="Ingrese su nombre de usuario" value="<?php echo $nombre ?>">

            <label for="correo" class="form-label">Correo</label>
            <input type="email" name="correo" id="correo" class="form-control" required placeholder="Ingrese su correo valido" value="<?php echo $usuario ?>">
        
            <label for="pwd" class="form-label">Contraseña</label>
            <input type="password" name="pwd" id="pwd" class="form-control" required placeholder="*********">
            <br>
            <input type="submit" class="form-control btn btn-primary" value="Registrar">
        </form>
    </div>
</body>
</html>

<script src="assets/js/graficas.js"></script>