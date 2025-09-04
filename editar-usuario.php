<?php
session_start();
if(isset($_SESSION['usuario'])== null){
    Header('Location: index.php');
}
include_once('./conf/conf.php');
$id=isset($_GET['id']) ? $_GET['id']:"";
$error=isset($_GET['error']) ? $_GET['error']:"";
$seleccion="SELECT usuario, email from usuario where id=$id";
$ejecutar= mysqli_query($con, $seleccion);
$datos=mysqli_fetch_assoc($ejecutar);
if($error==1){
     echo "<script>alert('El nombre de usuario ya existe pruebe con otro')</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .contenido{
            margin:40px;
        }
    </style>
    <?php
    include_once('pluginsHead.php')
    ?>
</head>
<body id="body-pd">
    <?php
        include_once('nav.php')
    ?>
    <br>
    <div class="contenido">
        <form action="crud-usuarios.php" method="POST" class="form-control">
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <input type="hidden" name="bandera" value="2">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" name="usuario" id="usuario" class="form-control" required placeholder="Ingrese su nombre de usuario" value="<?php echo $datos['usuario'] ?>">

        <label for="correo" class="form-label">Correo</label>
        <input type="email" name="correo" id="correo" class="form-control" required placeholder="Ingrese su correo valido" value="<?php echo $datos['email'] ?>">
    
        <br>
        <input type="submit" class="form-control btn btn-primary" value="Guardar cambios">
        </form>
    </div>
</body>
</html>
<script src="assets/js/graficas.js"></script>   