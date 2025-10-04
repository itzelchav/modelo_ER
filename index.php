<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🏍️ Comercio de Motos - Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans">

  <!-- Cabecera -->
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold text-gray-800">🏍️ Sistema de Gestión - Comercio de Motos</h1>
  </div>

  <!-- 🔹 NUEVOS FORMULARIOS -->
  <div class="grid grid-cols-2 gap-6 mb-6">

    <!-- Registrar Cliente -->
    <div class="bg-white p-6 rounded-2xl shadow-lg">
      <h2 class="text-xl font-bold mb-4">👤 Registrar Cliente</h2>
      <form action="guardar_cliente.php" method="POST" class="space-y-2">
        <input type="text" name="nombre" placeholder="Nombre del cliente" class="border p-2 rounded w-full" required>
        <input type="date" name="fecha_na" class="border p-2 rounded w-full">
        <input type="text" name="tfno" placeholder="Teléfono" class="border p-2 rounded w-full">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-800">Guardar Cliente</button>
      </form>
    </div>

    <!-- Registrar Proveedor -->
    <div class="bg-white p-6 rounded-2xl shadow-lg">
      <h2 class="text-xl font-bold mb-4">🏢 Registrar Proveedor</h2>
      <form action="guardar_proveedor.php" method="POST" class="space-y-2">
        <input type="text" name="nombre" placeholder="Nombre del proveedor" class="border p-2 rounded w-full" required>
        <input type="text" name="direccion" placeholder="Dirección del proveedor" class="border p-2 rounded w-full">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-800">Guardar Proveedor</button>
      </form>
    </div>

  </div>

  <!-- Formularios -->
  <div class="grid grid-cols-2 gap-6 mb-6">
    <!-- Registrar Producto con foto -->
    <div class="bg-white p-6 rounded-2xl shadow-lg">
      <h2 class="text-xl font-bold mb-4">🛒 Registrar Producto</h2>
      <form action="guardar_producto.php" method="POST" enctype="multipart/form-data" class="space-y-2">
        <input type="text" name="nombre" placeholder="Nombre del producto" class="border p-2 rounded w-full" required>
        <input type="number" step="0.01" name="precio" placeholder="Precio" class="border p-2 rounded w-full" required>
        <select name="id_proveedor" class="border p-2 rounded w-full">
          <?php
          $proveedores = $conexion->query("SELECT * FROM proveedor");
          while ($prov = $proveedores->fetch_assoc()) {
            echo "<option value='{$prov['id_proveedor']}'>{$prov['nombre']}</option>";
          }
          ?>
        </select>
        <label class="block">Foto del producto:</label>
        <input type="file" name="foto_producto" class="border p-2 rounded w-full">
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-800">Guardar Producto</button>
      </form>
    </div>
  </div>

  <!-- Lista de productos -->
  <div class="bg-white p-6 rounded-2xl shadow-lg">
    <h2 class="text-2xl font-bold mb-4">📋 Productos</h2>
    <table class="w-full border-collapse">
      <tr class="bg-gray-200">
        <th class="border p-2">Foto</th>
        <th class="border p-2">Producto</th>
        <th class="border p-2">Precio</th>
        <th class="border p-2">Proveedor</th>
      </tr>
      <?php
      $productos = $conexion->query("
        SELECT pr.id_producto, pr.nombre, pr.precio, pr.id_proveedor
        FROM producto pr
      ");
      while ($p = $productos->fetch_assoc()) {
        $foto = "{$p['id_producto']}.jpg"; // Carpeta donde guardes fotos de productos
        $proveedor = $conexion->query("SELECT nombre FROM proveedor WHERE id_proveedor={$p['id_proveedor']}")->fetch_assoc();
        echo "<tr>
                <td class='border p-2'><img src='{$foto}' class='h-12 w-20 object-cover'></td>
                <td class='border p-2'>{$p['nombre']}</td>
                <td class='border p-2'>$ {$p['precio']}</td>
                <td class='border p-2'>{$proveedor['nombre']}</td>
              </tr>";
      }
      ?>
    </table>
  </div>

</body>
</html>
