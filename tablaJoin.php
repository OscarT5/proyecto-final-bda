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
  <link rel=\"stylesheet\" href=\"fruteriayCMXL.css\">
  </head>";

$conn = databaseConnection();
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$query = "";
if($_POST["tipo"] === "Inner"){
  $query = sprintf("SELECT p.*, c.NombreCategoria FROM producto as p INNER JOIN categoria as c on p.Id_categoria = c.Id_categoria;");
}
else if($_POST["tipo"] === "Left"){
  $query = sprintf("SELECT p.*, c.NombreCategoria FROM producto as p LEFT JOIN categoria as c on p.Id_categoria = c.Id_categoria;");
}
else if($_POST["tipo"] === "Right"){
  $query = sprintf("SELECT p.*, c.NombreCategoria FROM producto as p RIGHT JOIN categoria as c on p.Id_categoria = c.Id_categoria;");
}
$result = $conn->query($query);

printf("Select returned %d rows.\n", $result->num_rows);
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

while($obj = $result->fetch_object()){
  echo "<tr>";
  rowData($obj->Id_producto);
  rowData($obj->Nombre);
  rowData($obj->unidad_medida);
  rowData($obj->Descripcion);
  rowData($obj->Precio_venta);
  rowData($obj->Precio_costo);
  rowData($obj->NombreCategoria);
  rowData($obj->CantidadDisponible);
  rowData($obj->proveedor);
  echo "</tr>";
}
  echo "</table>";
?>

</html>
