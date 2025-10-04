<?php
include("conexion.php");

$id_cliente = $_POST['id_cliente'];
$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO compras (id_cliente, id_producto, cantidad) VALUES ('$id_cliente', '$id_producto', '$cantidad')";
if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>
