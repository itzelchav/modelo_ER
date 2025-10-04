<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];

$sql = "INSERT INTO proveedor (nombre, direccion) VALUES ('$nombre', '$direccion')";
if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>

