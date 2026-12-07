<?php
require_once __DIR__ . "/database.php";

function rowData($info){
  echo "<td>";
  echo $info;
  echo "</td>";
}
  echo "
  <head>
  <link rel=\"stylesheet\" href=\"../fruteriayCMXL.css\">
  </head>
";


$categories = centralConnection()->query("SELECT Id_categoria, NombreCategoria FROM categoria");
$categoryNames = [];
while ($category = $categories->fetch_assoc()) {
  $categoryNames[$category["Id_categoria"]] = $category["NombreCategoria"];
}


$fragmentos = [
    "F3" => connectDatabase("f3", "proyecto_final_f3"),
    "F4" => connectDatabase("f4", "proyecto_final_f4"),
];

$products = [];
foreach ($fragmentos as $nodo => $conexion) {
    try {
        $stmt = $conexion->prepare(
            "SELECT Nombre, CantidadDisponible, Id_categoria
            FROM producto
            WHERE unidad_medida = 'L'"
        );
        $stmt->execute();

        // PHP lee y acumula las filas devueltas por ese nodo
        $result = $stmt->get_result();
        $currentRows = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        $products = array_merge($products, $currentRows);
    } catch (mysqli_sql_exception $e) {
        error_log("Error al consultar el nodo {$nodo}: " . $e->getMessage());
    }
}


$rows = [];

foreach ($products as $product) {
    $categoryName = $categoryNames[$product["Id_categoria"]] ?? null;
    if ($categoryName !== null) {
        $rows[] = [$product, $categoryName];
    }
}


printf("Select returned %d rows.\n", count($rows));
echo "<br>";
echo "<table><tr>
<th>Nombre</th>
<th>Categoria</th>
<th>Cantidad disponible</th>
</tr>";

foreach ($rows as [$product, $categoryName]) {
  echo "<tr>";
  rowData($product["Nombre"] ?? null);
  rowData($categoryName);
  rowData($product["CantidadDisponible"] ?? null);
  echo "</tr>";
}
echo "</table>";

?>
