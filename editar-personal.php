<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

include_once('./conf/conf.php');

$id = isset($_GET['id']) ? $_GET['id'] : "";
$error = isset($_GET['error']) ? $_GET['error'] : "";

if ($error == 1) {
    echo "<script>alert('Error al actualizar el registro.')</script>";
}

// Obteneniendo los datos del personal
$consulta = "SELECT * FROM personal WHERE id = $id";
$ejecutar = mysqli_query($con, $consulta);
$datos = mysqli_fetch_assoc($ejecutar);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Personal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include_once('pluginsHead.php'); ?>
    <script>
        function formatoDUI(input) {
            let valor = input.value.replace(/\D/g, '').slice(0, 9);
            if (valor.length === 9) {
                input.value = valor.slice(0, 8) + '-' + valor.slice(8);
            } else {
                input.value = valor;
            }
        }

        function soloNumeros(input, max) {
            input.value = input.value.replace(/\D/g, '').slice(0, max);
        }
    </script>
</head>
<body id="body-pd">
    <?php include_once('nav.php'); ?>
    <br>
    <div class="contenido">
        <form action="crud-personal.php" method="POST" enctype="multipart/form-data" class="form-control">
            <input type="hidden" name="bandera" value="2">
            <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">

            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required value="<?php echo $datos['nombre']; ?>">

            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" oninput="soloNumeros(this, 8)" required value="<?php echo $datos['telefono']; ?>">

            <label class="form-label">DUI</label>
            <input type="text" name="dui" class="form-control" oninput="formatoDUI(this)" required value="<?php echo substr($datos['DUI'], 0, 8) . '-' . substr($datos['DUI'], 8, 1); ?>">

            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" required value="<?php echo $datos['fecha_nacimiento']; ?>">

            <label class="form-label">Departamento</label>
            <input type="text" name="departamento" class="form-control" required value="<?php echo $datos['departamento']; ?>">

            <label class="form-label">Distrito</label>
            <input type="text" name="distrito" class="form-control" required value="<?php echo $datos['distrito']; ?>">

            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-control" required><?php echo $datos['direccion']; ?></textarea>

            <label class="form-label">Estado Civil</label>
            <select name="estado_civil" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="Soltero/a" <?php if ($datos['estado_civil'] == 'Soltero/a') echo 'selected'; ?>>Soltero/a</option>
                <option value="Casado/a" <?php if ($datos['estado_civil'] == 'Casado/a') echo 'selected'; ?>>Casado/a</option>
                <option value="Viudo/a" <?php if ($datos['estado_civil'] == 'Viudo/a') echo 'selected'; ?>>Viudo/a</option>
                <option value="Divorciado/a" <?php if ($datos['estado_civil'] == 'Divorciado/a') echo 'selected'; ?>>Divorciado/a</option>
            </select>

            <label class="form-label">Foto de perfil</label>
            <input type="file" name="foto_perfil" class="form-control" accept="image/*">
            <?php if (!empty($datos['foto_perfil'])): ?>
                <br>
                <img src="<?php echo $datos['foto_perfil']; ?>" alt="Foto actual" width="100">
            <?php endif; ?>

            <br>
            <input type="submit" class="form-control btn btn-primary" value="Actualizar">
        </form>
    </div>
</body>
</html>

<script src="assets/js/graficas.js"></script>
