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
    $umbralStock = filter_var(
      getenv("FRAGMENT_STOCK_THRESHOLD") ?: "20",
      FILTER_VALIDATE_INT
    );
    if ($umbralPrecio === false || $umbralStock === false) {
      throw new RuntimeException("Los umbrales de fragmentacion configurados no son validos.");
    }

    $central = centralConnection();
    $categorias = [];
    $categoriaResult = $central->query(
      "SELECT Id_categoria, NombreCategoria FROM categoria"
    );
    while ($categoria = $categoriaResult->fetch_assoc()) {
      $categorias[(int) $categoria["Id_categoria"]] = $categoria["NombreCategoria"];
    }
    $central->close();

    $fragments = [
      "F1" => connectDatabase(
        getenv("DB_F1_HOST") ?: "f1",
        getenv("DB_F1_NAME") ?: "proyecto_final_f1"
      ),
      "F2" => connectDatabase(
        getenv("DB_F2_HOST") ?: "f2",
        getenv("DB_F2_NAME") ?: "proyecto_final_f2"
      ),
      "F3" => connectDatabase(
        getenv("DB_F3_HOST") ?: "f3",
        getenv("DB_F3_NAME") ?: "proyecto_final_f3"
      ),
    ];

    $bytesProductos = 0;
    $tuplasProductos = 0;

    foreach ($fragments as $nodo => $connection) {
      $statement = $connection->prepare(
        "SELECT Nombre, Precio_venta, Id_categoria
         FROM producto
         WHERE Precio_venta > ? OR CantidadDisponible > ?"
      );
      $statement->bind_param("di", $umbralPrecio, $umbralStock);
      $statement->execute();
      $result = $statement->get_result();

      while ($producto = $result->fetch_assoc()) {
        $tuplasProductos++;
        $bytesProductos += strlen((string) $producto["Nombre"]) + 1;
        $bytesProductos += strlen((string) $producto["Precio_venta"]) + 1;
        $bytesProductos += strlen((string) $producto["Id_categoria"]) + 1;

        $categoriaId = (int) $producto["Id_categoria"];
        if (!isset($categorias[$categoriaId])) {
          continue;
        }

        $resultados[] = [
          "Nombre" => $producto["Nombre"],
          "NombreCategoria" => $categorias[$categoriaId],
          "Precio_venta" => $producto["Precio_venta"],
          "Nodo" => $nodo,
        ];
      }
      $statement->close();
      $connection->close();
    }

    $bytesCategorias = 0;
    foreach ($categorias as $categoriaId => $nombreCategoria) {
      $bytesCategorias += strlen((string) $categoriaId) + 1;
      $bytesCategorias += strlen((string) $nombreCategoria) + 1;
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
    <h2>Consulta distribuida: precio mayor a <?= htmlspecialchars((string) ($umbralPrecio ?? (getenv("FRAGMENT_PRICE_THRESHOLD") ?: "50"))) ?> o cantidad disponible mayor a <?= htmlspecialchars((string) ($umbralStock ?? (getenv("FRAGMENT_STOCK_THRESHOLD") ?: "20"))) ?></h2>

    <form method="post">
      <input type="submit" value="Ejecutar consulta">
      <a href="menu.php">Volver al menu</a>
    </form>

    <?php if ($mensaje !== ""): ?>
      <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $mensaje === ""): ?>
      <p>
        <strong>Nodos consultados:</strong> F1, F2, F3 y Central |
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
              <td colspan="4">No se encontraron productos que cumplan los filtros de precio o cantidad.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </body>
</html>
