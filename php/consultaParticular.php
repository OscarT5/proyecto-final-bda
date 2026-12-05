<?php
require_once __DIR__ . "/database.php";

$mensaje = "";
$producto = null;

// Si se envió para buscar
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["buscar"])) {
    $resultado = findProduct((int) $_POST["id"]);
    if ($resultado !== null) {
        $producto = $resultado["row"];
    } else {
        $mensaje = "❌ El producto con ID " . (int) $_POST["id"] . " no existe.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Busqueda por ID</title>
  <link rel="stylesheet" href="../fruteriayCMXL.css">
</head>
<body>
  <h2>Consulta particular</h2>

  <?php if ($mensaje): ?>
    <p><?= $mensaje ?></p>
  <?php endif; ?>

  <!-- Formulario para buscar -->
  <form method="post">
    <label>ID del producto:</label>
    <input type="number" name="id" required>
    <input type="submit" name="buscar" value="Buscar">
  </form>

  <?php if ($producto): ?>
    <h3>Datos del producto encontrado:</h3>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($producto['Nombre']) ?></p>
    <p><strong>Descripción:</strong> <?= htmlspecialchars($producto['Descripcion']) ?></p>
    <p><strong>Proveedor:</strong> <?= htmlspecialchars($producto['proveedor']) ?></p>
    <p><strong>Cantidad disponible:</strong> <?= htmlspecialchars($producto['CantidadDisponible']) ?></p>

  <?php endif; ?>
</body>
</html>