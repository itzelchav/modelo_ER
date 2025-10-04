<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$fecha_na = $_POST['fecha_na'];
$tfno = $_POST['tfno'];

$sql = "INSERT INTO cliente (nombre, fecha_na, tfno) VALUES ('$nombre', '$fecha_na', '$tfno')";
if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>
