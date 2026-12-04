<!DOCTYPE html>
<?php
require_once __DIR__ . "/database.php";
  echo "
  <head>
  <link rel=\"stylesheet\" href=\"fruteriayCMXL.css\">
  </head>";
echo "<html>
  <form method=\"POST\">
    <h2>Consulta con filtro</h2>
    <select name=\"unidad\" id=\"unidad\">
      <option value=\"Kg\">Kilogramo</option>
      <option value=\"g\">gramos</option>
      <option value=\"u\">Unidad</option>
      <option value=\"Docena\">Docena</option>
      <option value=\"Media docena\">Media docena</option>
      <option value=\"L\">Litro</option>
      <option value=\"ml\">Milimetro</option>
      <option value=\"Caja\">Caja</option>
      <option value=\"Bolsa\">Bolsa</option>
      <option value=\"Saco\">Saco</option>
      <option value=\"Canastilla\">Canastilla</option>
      <option value=\"Bulto\">Bulto</option>
      <option value=\"Mazo\">Mazo</option>
      <option value=\"Bandeja\">Bandeja</option>
    </select>
    <input type=\"submit\" name=\"submit\" value=\"Buscar\">
  </form>";


function rowData($info){
  echo "<td>";
  echo $info;
  echo "</td>";
}

try{
if(isset($_POST["unidad"])){
  $conn = databaseConnection();
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  $unidad = $_POST["unidad"];

  $query = sprintf("SELECT * FROM producto where unidad_medida = '%s';", $unidad);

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
    rowData($obj->Id_categoria);
    rowData($obj->CantidadDisponible);
    rowData($obj->proveedor);
    echo "</tr>";
  }
  echo "</table>";
}
}
  catch(Exception $e){
echo $e->getMessage();
}
?>

</html>
