<!DOCTYPE html>
<html>
  <h2>Consultas con categoria</h2>
  <form method="post">
    <input type="radio" name="tipo" value="Inner"> Inner
    <input type="radio" name="tipo" value="Left"> Left
    <input type="radio" name="tipo" value="Right"> Right
    <input type="submit" value="Buscar">
  </form>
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
  </head>";

$type = $_POST["tipo"] ?? "";
$categories = centralConnection()->query("SELECT Id_categoria, NombreCategoria FROM categoria");
$categoryNames = [];
while ($category = $categories->fetch_assoc()) {
  $categoryNames[$category["Id_categoria"]] = $category["NombreCategoria"];
}

$products = allProducts();
$rows = [];

if ($type === "Right") {
  foreach ($categoryNames as $categoryId => $categoryName) {
    $matched = false;
    foreach ($products as $product) {
      if ((int) $product["Id_categoria"] === (int) $categoryId) {
        $rows[] = [$product, $categoryName];
        $matched = true;
      }
    }
    if (!$matched) {
      $rows[] = [null, $categoryName];
    }
  }
} elseif ($type === "Inner" || $type === "Left") {
  foreach ($products as $product) {
    $categoryName = $categoryNames[$product["Id_categoria"]] ?? null;
    if ($categoryName !== null || $type === "Left") {
      $rows[] = [$product, $categoryName];
    }
  }
}

printf("Select returned %d rows.\n", count($rows));
echo "<br>";
echo "<table><tr>
<th>ID</th>
<th>Nombre</th>
<th>Unidad</th>
<th>Descripcion</th>
<th>Venta</th>
<th>Costo</th>
<th>Categoria</th>
<th>Cantidad disponible</th>
<th>Proveedor</th>
</tr>";

foreach ($rows as [$product, $categoryName]) {
  echo "<tr>";
  rowData($product["Id_producto"] ?? null);
  rowData($product["Nombre"] ?? null);
  rowData($product["unidad_medida"] ?? null);
  rowData($product["Descripcion"] ?? null);
  rowData($product["Precio_venta"] ?? null);
  rowData($product["Precio_costo"] ?? null);
  rowData($categoryName);
  rowData($product["CantidadDisponible"] ?? null);
  rowData($product["proveedor"] ?? null);
  echo "</tr>";
}
echo "</table>";
?>

</html>
