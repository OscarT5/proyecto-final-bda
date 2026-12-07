<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function connectQueryNode(string $node): mysqli
{
    $host = getenv("QUERY_{$node}_HOST");
    $database = getenv("QUERY_{$node}_NAME");
    $port = filter_var(getenv("QUERY_{$node}_PORT"), FILTER_VALIDATE_INT);
    $user = getenv("DB_USER");
    $password = getenv("DB_PASSWORD");

    if (
        !$host
        || !$database
        || $port === false
        || $port < 1
        || $port > 65535
        || $user === false
        || $password === false
    ) {
        throw new RuntimeException("Invalid database configuration for node {$node}.");
    }

    $connection = new mysqli($host, $user, $password, $database, $port);
    $connection->set_charset("utf8mb4");

    return $connection;
}

$queries = [
    [
        "connection" => connectQueryNode("F1"),
        "condition" => "Precio_venta > 60 AND CantidadDisponible > 25",
    ],
    [
        "connection" => connectQueryNode("F4"),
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
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos F1/F4</title>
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
