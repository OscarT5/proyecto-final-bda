<?php
require_once __DIR__ . "/database.php";
$conn = databaseConnection();
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$producto = null;

// Si se envió para buscar
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["buscar"])) {
    $id = $_POST["id"];
    $stmt = $conn->prepare("SELECT * FROM producto WHERE Id_producto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();
    } else {
        $mensaje = "❌ El producto con ID $id no existe.";
    }
}

// Si se confirmó la eliminación
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $id = $_POST["id"];
    $stmt = $conn->prepare("DELETE FROM producto WHERE Id_producto = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "✅ Producto eliminado correctamente.";
    } else {
        $mensaje = "❌ Error al eliminar el producto.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Eliminar Producto</title>
  <script>
    function confirmarEliminacion() {
      return confirm("¿Estás seguro de que deseas eliminar este producto?");
    }
  </script>
  <link rel="stylesheet" href="fruteriayCMXL.css">
</head>
<body>
  <h2>Eliminar Producto</h2>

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

    <form method="post" onsubmit="return confirmarEliminacion();">
      <input type="hidden" name="id" value="<?= $producto['Id_producto'] ?>">
      <input type="submit" name="eliminar" value="Eliminar">
    </form>
  <?php endif; ?>
</body>
</html>
