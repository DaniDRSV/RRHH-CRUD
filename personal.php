<?php
session_start();
if(isset($_SESSION['usuario'])== null){
    Header('Location: index.php');
}
include_once('./conf/conf.php');
?>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal</title>
    <?php include_once('pluginsHead.php'); ?>
</head>
<body id="body-pd">
    <?php
        include_once('nav.php');

        $consulta = "SELECT * FROM personal";
        $ejecutar_consulta = mysqli_query($con, $consulta);
        $i = 1;
    ?>

    <div class="contenido">
        <br>
        <a href="agregarPersonal.php" class="btn btn-success">Nuevo Personal</a>
        <br>

        <table class="table">
            <tr>
                <th>N°</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>DUI</th>
                <th>Fecha Nacimiento</th>
                <th>Departamento</th>
                <th>Distrito</th>
                <th>Dirección</th>
                <th>Estado Civil</th>
                <th>Foto Perfil</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>

            <?php while($lista = mysqli_fetch_array($ejecutar_consulta)) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $lista['nombre']; ?></td>
                <td><?php echo $lista['telefono']; ?></td>
                <td><?php echo $lista['DUI']; ?></td>
                <td><?php echo $lista['fecha_nacimiento']; ?></td>
                <td><?php echo $lista['departamento']; ?></td>
                <td><?php echo $lista['distrito']; ?></td>
                <td><?php echo $lista['direccion']; ?></td>
                <td><?php echo $lista['estado_civil']; ?></td>
                <td>
                    <?php if (!empty($lista['foto_perfil'])): ?>
                        <img src="<?php echo $lista['foto_perfil']; ?>" alt="Foto" width="50" height="50">
                    <?php else: ?>
                        <span>Sin foto</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $lista['fecha_registro']; ?></td>
                <td>
                    <a href="editar-personal.php?id=<?php echo $lista['id']; ?>" class="btn btn-primary">Editar</a>
                    <form action="crud-personal.php" method="POST" style="display:inline;">
                        <input type="hidden" name="bandera" value="3">
                        <input type="hidden" name="id" value="<?php echo $lista['id']; ?>">
                        <button class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <?php mysqli_close($con); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/graficas.js"></script>
</body>
</html>
