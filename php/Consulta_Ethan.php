<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . "/database.php";

$queries = [
    [
        "connection" => connectDatabase(
            getenv("DB_F1_HOST") ?: "f1",
            getenv("DB_F1_NAME") ?: "proyecto_final_f1"
        ),
        "condition" => "Precio_venta > 60 AND CantidadDisponible > 25",
    ],
    [
        "connection" => connectDatabase(
            getenv("DB_F4_HOST") ?: "f4",
            getenv("DB_F4_NAME") ?: "proyecto_final_f4"
        ),
        "condition" => "Precio_venta <= 40 AND CantidadDisponible <= 15",
    ],
];

$products = [];
foreach ($queries as $source) {
    $result = $source["connection"]->query(
        "SELECT Id_producto, Nombre, Precio_venta, CantidadDisponible
        FROM producto
        WHERE {$source["condition"]}"
    );

    while ($product = $result->fetch_assoc()) {
        $products[] = $product;
    }
    $source["connection"]->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Consulta de Ethan</title>
  <style>
    table {
      border-collapse: collapse;
      margin: 0 auto;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 8px;
    }
  </style>
</head>
<body>
  <table>
    <thead>
      <tr>
        <th>Id_producto</th>
        <th>Nombre</th>
        <th>Precio_venta</th>
        <th>CantidadDisponible</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product): ?>
      <tr>
        <td><?= htmlspecialchars((string) $product["Id_producto"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></td>
        <td><?= htmlspecialchars($product["Nombre"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></td>
        <td><?= htmlspecialchars($product["Precio_venta"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></td>
        <td><?= htmlspecialchars((string) $product["CantidadDisponible"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
