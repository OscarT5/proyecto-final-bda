<?php
require_once __DIR__ . "/database.php";

function rowData($info){
  echo "<td>";
  echo $info;
  echo "</td>";
}
  echo "
  <head>
  <link rel=\"stylesheet\" href=\"fruteriayCMXL.css\">
  </head>
";

$conn = databaseConnection();
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT Nombre, unidad_medida, Descripcion, Precio_venta, CantidadDisponible, proveedor FROM producto;";

$result = $conn->query($query);

printf("Select returned %d rows.\n", $result->num_rows);
echo "<br>";
echo "<table><tr>
<th>Nombre</th>
<th>Unidad</th>
<th>Descripcion</th>
<th>Venta</th>
<th>Cantidad disponible</th>
<th>Proveedor</th>
</tr>";

while($obj = $result->fetch_object()){
  echo "<tr>";
  rowData($obj->Nombre);
  rowData($obj->unidad_medida);
  rowData($obj->Descripcion);
  rowData($obj->Precio_venta);
  rowData($obj->CantidadDisponible);
  rowData($obj->proveedor);
  echo "</tr>";
}
echo "</table>";

?>
