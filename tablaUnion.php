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
  <link rel=\"stylesheet\" href=\"fruteriayCMXL.css\">
  </head>
";

  $conn = databaseConnection();
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  $query = sprintf("SELECT Nombre FROM producto UNION SELECT NombreEmpleado from empleado UNION Select NombreCategoria from categoria;");

  $result = $conn->query($query);

  printf("Select returned %d rows.\n", $result->num_rows);
  echo "<br>";
  echo "<table><tr>
  <th>Nombre</th>
  </tr>";

  while($obj = $result->fetch_object()){
    echo "<tr>";
    rowData($obj->Nombre);
    echo "</tr>";
  }
  echo "</table>";
?>

</html>
