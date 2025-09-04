<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

include_once('./conf/conf.php');

$id = $_POST['id'] ?? "";
$bandera = $_POST['bandera'] ?? "";

$nombre = $_POST['nombre'] ?? "";
$telefono = $_POST['telefono'] ?? "";
$dui = isset($_POST['dui']) ? preg_replace('/\D/', '', $_POST['dui']) : ""; // solo dígitos
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? "";
$departamento = $_POST['departamento'] ?? "";
$distrito = $_POST['distrito'] ?? "";
$direccion = $_POST['direccion'] ?? "";
$estado_civil = $_POST['estado_civil'] ?? "";
$foto_perfil = "";

function redirigirConDatos($archivo, $error, $id = "") {
    $params = http_build_query([
        'error' => $error,
        'id' => $id,
        'nombre' => $_POST['nombre'],
        'telefono' => $_POST['telefono'],
        'dui' => $_POST['dui'],
        'fecha_nacimiento' => $_POST['fecha_nacimiento'],
        'departamento' => $_POST['departamento'],
        'distrito' => $_POST['distrito'],
        'direccion' => $_POST['direccion'],
        'estado_civil' => $_POST['estado_civil']
    ]);
    header("Location: $archivo?$params");
    exit;
}

if ($bandera == 1) {
    // Validar DUI único
    $verificar_dui = mysqli_query($con, "SELECT id FROM personal WHERE DUI = '$dui'");
    if (mysqli_num_rows($verificar_dui) > 0) {
        redirigirConDatos('agregarPersonal.php', 2);
    }

    // Subida de imagen, no sirve :')
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $ruta = 'uploads/';
        $nombre_archivo = uniqid() . '_' . basename($_FILES['foto_perfil']['name']);
        $destino = $ruta . $nombre_archivo;
        if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $destino)) {
            $foto_perfil = $destino;
        }
    }

    $insertar = "INSERT INTO personal (nombre, telefono, DUI, fecha_nacimiento, departamento, distrito, direccion, estado_civil, foto_perfil)
                 VALUES ('$nombre', '$telefono', '$dui', '$fecha_nacimiento', '$departamento', '$distrito', '$direccion', '$estado_civil', '$foto_perfil')";
    $ejecucion = mysqli_query($con, $insertar);

    if ($ejecucion) {
        header('Location: personal.php');
    } else {
        redirigirConDatos('agregarPersonal.php', 1);
    }

} elseif ($bandera == 2) {
    // Validar DUI
    $verificar_dui = mysqli_query($con, "SELECT id FROM personal WHERE DUI = '$dui' AND id != $id");
    if (mysqli_num_rows($verificar_dui) > 0) {
        redirigirConDatos('editar-personal.php', 2, $id);
    }

    // Subida de imagen, sigue sin servir >:(
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $ruta = 'uploads/';
        $nombre_archivo = uniqid() . '_' . basename($_FILES['foto_perfil']['name']);
        $destino = $ruta . $nombre_archivo;
        if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $destino)) {
            $foto_perfil = ", foto_perfil = '$destino'";
        }
    }

    $update = "UPDATE personal SET 
                nombre = '$nombre',
                telefono = '$telefono',
                DUI = '$dui',
                fecha_nacimiento = '$fecha_nacimiento',
                departamento = '$departamento',
                distrito = '$distrito',
                direccion = '$direccion',
                estado_civil = '$estado_civil'
                $foto_perfil
               WHERE id = $id";

    $ejecucion = mysqli_query($con, $update);
    if ($ejecucion) {
        header('Location: personal.php');
    } else {
        redirigirConDatos('editar-personal.php', 1, $id);
    }

} elseif ($bandera == 3) {
    $eliminar = "DELETE FROM personal WHERE id = $id";
    $ejecutar_eliminar = mysqli_query($con, $eliminar);
    if ($ejecutar_eliminar) {
        header('Location: personal.php');
    }
}
?>
