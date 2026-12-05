<!DOCTYPE html>
<html>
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

$names = [];
foreach (allProducts() as $product) {
  $names[] = $product["Nombre"];
}

$central = centralConnection();
foreach ($central->query("SELECT NombreEmpleado AS Nombre FROM empleado") as $row) {
  $names[] = $row["Nombre"];
}
foreach ($central->query("SELECT NombreCategoria AS Nombre FROM categoria") as $row) {
  $names[] = $row["Nombre"];
}

$names = array_values(array_unique($names));
printf("Select returned %d rows.\n", count($names));
echo "<br>";
echo "<table><tr>
  <th>Nombre</th>
  </tr>";

foreach ($names as $name) {
  echo "<tr>";
  rowData($name);
  echo "</tr>";
}
echo "</table>";
?>

</html>
