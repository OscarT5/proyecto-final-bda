<?php
require_once __DIR__ . "/database.php";

$resultados = [];
$mensaje = "";
$bytesTransferidos = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    // Umbral de fragmentación desde .env (50)
    $umbralPrecio = (float)($_ENV["FRAGMENT_PRICE_THRESHOLD"] ?? getenv("FRAGMENT_PRICE_THRESHOLD") ?: 50);
    $user = $_ENV["DB_USER"] ?? getenv("DB_USER") ?: "kochi";
    $pass = $_ENV["DB_PASSWORD"] ?? getenv("DB_PASSWORD") ?: "kochi";

    // 1. Conexión al nodo central (db) para obtener categorías proyectadas (5 bytes/tupla)
    $connCentral = centralConnection();
    $resCat = $connCentral->query("SELECT Id_categoria, NombreCategoria FROM categoria");

    $categorias = [];
    while ($cat = $resCat->fetch_object()) {
      $categorias[$cat->Id_categoria] = $cat->NombreCategoria;
    }

    // 2. Conexión solo a los nodos F1 y F2 (F3 y F4 se descartan por tener Precio <= 50)
    $connF1 = new mysqli(
      $_ENV["DB_F1_HOST"] ?? getenv("DB_F1_HOST") ?: "f1",
      $user,
      $pass,
      $_ENV["DB_F1_NAME"] ?? getenv("DB_F1_NAME") ?: "proyecto_final_f1"
    );

    $connF2 = new mysqli(
      $_ENV["DB_F2_HOST"] ?? getenv("DB_F2_HOST") ?: "f2",
      $user,
      $pass,
      $_ENV["DB_F2_NAME"] ?? getenv("DB_F2_NAME") ?: "proyecto_final_f2"
    );

    // 3. Proyección temprana en cada fragmento (solo 39 bytes/tupla en lugar de 123)
    $sqlFragmento = "SELECT Nombre, Precio_venta, Id_categoria FROM producto WHERE Precio_venta > $umbralPrecio";

    $resF1 = $connF1->query($sqlFragmento);
    $resF2 = $connF2->query($sqlFragmento);

    $totalTuplasProductos = 0;

    // 4. Unión (F1 U F2) y JOIN con categoria en el nodo coordinador
    while ($prod = $resF1->fetch_object()) {
      $totalTuplasProductos++;
      if (isset($categorias[$prod->Id_categoria])) {
        $resultados[] = [
          "Nombre" => $prod->Nombre,
          "NombreCategoria" => $categorias[$prod->Id_categoria],
          "Precio_venta" => $prod->Precio_venta,
          "Nodo" => "F1 (proyecto_final_f1)"
        ];
      }
    }

    while ($prod = $resF2->fetch_object()) {
      $totalTuplasProductos++;
      if (isset($categorias[$prod->Id_categoria])) {
        $resultados[] = [
          "Nombre" => $prod->Nombre,
          "NombreCategoria" => $categorias[$prod->Id_categoria],
          "Precio_venta" => $prod->Precio_venta,
          "Nodo" => "F2 (proyecto_final_f2)"
        ];
      }
    }

    // Cálculo del peso en bytes enviados por red (39 B/producto + 5 B/categoría)
    $bytesTransferidos = ($totalTuplasProductos * 39) + (count($categorias) * 5);

    $connF1->close();
    $connF2->close();
  } catch (Throwable $e) {
    $mensaje = "Error en la consulta: " . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Consulta Optimizada (2 Nodos)</title>
    <link rel="stylesheet" href="../fruteriayCMXL.css">
  </head>
  <body>
    <h2>Consulta Distribuida Optimizada (Productos con Precio &gt; 50)</h2>

    <form method="post">
      <input type="submit" value="Ejecutar Consulta">
      <a href="menu.php">Volver al menú</a>
    </form>

    <?php if ($mensaje !== ""): ?>
      <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $mensaje === ""): ?>
      <p>
        <strong>Nodos consultados:</strong> F1, F2 y Central |
        <strong>Tráfico en red:</strong> <?= $bytesTransferidos ?> bytes
      </p>

      <table border="1">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Precio de Venta</th>
            <th>Nodo Origen</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($resultados) > 0): ?>
            <?php foreach ($resultados as $fila): ?>
              <tr>
                <td><?= htmlspecialchars($fila["Nombre"]) ?></td>
                <td><?= htmlspecialchars($fila["NombreCategoria"]) ?></td>
                <td>$<?= number_format((float)$fila["Precio_venta"], 2) ?></td>
                <td><?= htmlspecialchars($fila["Nodo"]) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4">No se encontraron productos con precio mayor a 50.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </body>
</html>