<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$id_proveedor = $_POST['id_proveedor'];

$sql = "INSERT INTO producto (nombre, precio, id_proveedor) VALUES ('$nombre', '$precio', '$id_proveedor')";
if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>

