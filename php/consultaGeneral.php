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

$products = allProducts();
printf("Select returned %d rows.\n", count($products));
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

foreach ($products as $product) {
  $obj = (object) $product;
  echo "<tr>";
  rowData($obj->Id_producto);
  rowData($obj->Nombre);
  rowData($obj->unidad_medida);
  rowData($obj->Descripcion);
  rowData($obj->Precio_venta);
  rowData($obj->Precio_costo);
  rowData($obj->Id_categoria);
  rowData($obj->CantidadDisponible);
  rowData($obj->proveedor);
  echo "</tr>";
}
echo "</table>";

?>
