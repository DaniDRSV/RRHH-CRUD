<?php
session_start();
if(isset($_SESSION['usuario']) == null){
    Header('Location: index.php');
}
include_once('./conf/conf.php');

$error = isset($_GET['error']) ? $_GET['error'] : "";
if($error == 1){
    echo "<script>alert('Error al registrar el personal. Verifique los datos.')</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Personal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include_once('pluginsHead.php'); ?>
    <script>
        function soloNumeros(input, max) {
            input.value = input.value.replace(/\D/g, '').slice(0, max);
        }
    </script>
</head>
<body id="body-pd">
    <?php include_once('nav.php'); ?>
    <br>
    <div class="contenido">
        <form action="crud-personal.php" method="POST" class="form-control">
            <input type="hidden" name="bandera" value="1">

            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required placeholder="Ingrese el nombre completo">

            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" oninput="soloNumeros(this, 8)" required placeholder="Ej: 71234567">

            <label class="form-label">DUI</label>
            <input type="number" name="dui" class="form-control" oninput="soloNumeros(this, 9)" required placeholder="Ej: 12345678-9 Sin el guion">

            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" required>

            <label class="form-label">Departamento</label>
            <input type="text" name="departamento" class="form-control" required placeholder="Ej: San Miguel">

            <label class="form-label">Distrito</label>
            <input type="text" name="distrito" class="form-control" required placeholder="Ej: Santa Rosa de Lima">

            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-control" required placeholder="Ingrese la dirección completa"></textarea>

            <label class="form-label">Estado Civil</label>
            <select name="estado_civil" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="Soltero/a">Soltero/a</option>
                <option value="Casado/a">Casado/a</option>
                <option value="Viudo/a">Viudo/a</option>
                <option value="Divorciado/a">Divorciado/a</option>
            </select>

            <label class="form-label">Foto de perfil</label>
            <input type="file" name="foto_perfil" class="form-control" accept="image/*" required>

            <br>
            <input type="submit" class="form-control btn btn-primary" value="Registrar">
        </form>
    </div>
</body>
</html>

<script src="assets/js/graficas.js"></script>
