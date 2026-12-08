<?php
require_once __DIR__ . "/database.php";

$resultados = [];
$mensaje = "";
$bytesTransferidos = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    $umbralPrecio = filter_var(
      getenv("FRAGMENT_PRICE_THRESHOLD") ?: "50",
      FILTER_VALIDATE_FLOAT
    );
    if ($umbralPrecio === false) {
      throw new RuntimeException("El umbral de precio configurado no es valido.");
    }

    $fragments = [
      "F1" => connectDatabase(
        getenv("DB_F1_HOST") ?: "f1",
        getenv("DB_F1_NAME") ?: "proyecto_final_f1"
      ),
      "F2" => connectDatabase(
        getenv("DB_F2_HOST") ?: "f2",
        getenv("DB_F2_NAME") ?: "proyecto_final_f2"
      ),
    ];

    $productos = [];
    $idsCategorias = [];
    $bytesProductos = 0;
    $tuplasProductos = 0;

    foreach ($fragments as $nodo => $connection) {
      $statement = $connection->prepare(
        "SELECT Nombre, Precio_venta, Id_categoria
         FROM producto
         WHERE Precio_venta > ?"
      );
      $statement->bind_param("d", $umbralPrecio);
      $statement->execute();
      $result = $statement->get_result();

      while ($producto = $result->fetch_assoc()) {
        $tuplasProductos++;
        $bytesProductos += strlen((string) $producto["Nombre"]) + 1;
        $bytesProductos += strlen((string) $producto["Precio_venta"]) + 1;
        $bytesProductos += strlen((string) $producto["Id_categoria"]) + 1;

        $categoriaId = (int) $producto["Id_categoria"];
        $idsCategorias[$categoriaId] = true;
        $productos[] = [
          "producto" => $producto,
          "nodo" => $nodo,
        ];
      }
      $statement->close();
      $connection->close();
    }

    $bytesCategorias = 0;
    $categorias = [];
    if ($idsCategorias) {
      $idsCategoriasSql = implode(",", array_map("intval", array_keys($idsCategorias)));
      $central = centralConnection();
      $categoriaResult = $central->query(
        "SELECT Id_categoria, NombreCategoria
         FROM categoria
         WHERE Id_categoria IN ($idsCategoriasSql)"
      );
      while ($categoria = $categoriaResult->fetch_assoc()) {
        $categoriaId = (int) $categoria["Id_categoria"];
        $nombreCategoria = $categoria["NombreCategoria"];
        $categorias[$categoriaId] = $nombreCategoria;
        $bytesCategorias += strlen((string) $categoriaId) + 1;
        $bytesCategorias += strlen((string) $nombreCategoria) + 1;
      }
      $central->close();
    }

    foreach ($productos as $fila) {
      $producto = $fila["producto"];
      $categoriaId = (int) $producto["Id_categoria"];
      if (!isset($categorias[$categoriaId])) {
        continue;
      }

      $resultados[] = [
        "Nombre" => $producto["Nombre"],
        "NombreCategoria" => $categorias[$categoriaId],
        "Precio_venta" => $producto["Precio_venta"],
        "Nodo" => $fila["nodo"] . " (proyecto_final_" . strtolower($fila["nodo"]) . ")",
      ];
    }

    $bytesTransferidos = $bytesProductos + $bytesCategorias;
  } catch (Throwable $e) {
    $mensaje = "Error en la consulta: " . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Consulta distribuida optimizada</title>
    <link rel="stylesheet" href="../fruteriayCMXL.css">
  </head>
  <body>
    <h2>Consulta distribuida: productos con precio mayor a <?= htmlspecialchars((string) ($umbralPrecio ?? (getenv("FRAGMENT_PRICE_THRESHOLD") ?: "50"))) ?> y categoria</h2>

    <form method="post">
      <input type="submit" value="Ejecutar consulta">
      <a href="menu.php">Volver al menu</a>
    </form>

    <?php if ($mensaje !== ""): ?>
      <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $mensaje === ""): ?>
      <p>
        <strong>Nodos consultados:</strong> F1, F2 y Central |
        <strong>Tuplas de producto:</strong> <?= (int) $tuplasProductos ?> |
        <strong>Payload estimado:</strong> <?= (int) $bytesTransferidos ?> bytes
      </p>

      <table border="1">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Categoria</th>
            <th>Precio de venta</th>
            <th>Nodo origen</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($resultados) > 0): ?>
            <?php foreach ($resultados as $fila): ?>
              <tr>
                <td><?= htmlspecialchars($fila["Nombre"]) ?></td>
                <td><?= htmlspecialchars($fila["NombreCategoria"]) ?></td>
                <td>$<?= number_format((float) $fila["Precio_venta"], 2) ?></td>
                <td><?= htmlspecialchars($fila["Nodo"]) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4">No se encontraron productos con precio mayor al umbral.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </body>
</html>
