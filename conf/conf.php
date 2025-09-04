<?php
$server="localhost";
$user="root";
$password="";
$database="dbrrhh";

$con= new mysqli($server, $user, $password, $database);
if($con)
{
    //echo "Conexión exitosa a la base de datos";
} else{
    echo "Error en la conexión a la base de datos";
}
?>