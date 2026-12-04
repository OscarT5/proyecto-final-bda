<!DOCTYPE html>
<html>
  <head>
  <link rel="stylesheet" href="fruteriayCMXL.css">
  </head>
  <h2>Consulta con filtro</h2>
  <form method="post">
    <select name="categoria">
      <option value="Frutas y verduras">Frutas y verduras</option>
      <option value="Productos orgánicos o especiales">Productos orgánicos o especiales</option>
      <option value="Granos, semillas y legumbres">Granos, semillas y legumbres</option>
      <option value="Productos procesados o derivados">Productos procesados o derivados</option>
      <option value="Bebidas y líquidos">Bebidas y líquidos</option>
      <option value="Empacados y preparados">Empacados y preparados</option>
      <option value="Productos lacteos">Productos lacteos</option>
      <option value="Carnicería">Carnicería</option>
    </select>
    <select name="unidad" id="unidad">
      <option value="Kg">Kilogramo</option>
      <option value="g">gramos</option>
      <option value="u">Unidad</option>
      <option value="Docena">Docena</option>
      <option value="Media docena">Media docena</option>
      <option value="L">Litro</option>
      <option value="ml">Milimetro</option>
      <option value="Caja">Caja</option>
      <option value="Bolsa">Bolsa</option>
      <option value="Saco">Saco</option>
      <option value="Canastilla">Canastilla</option>
      <option value="Bulto">Bulto</option>
      <option value="Mazo">Mazo</option>
      <option value="Bandeja">Bandeja</option>
    </select>
    <input type="submit" value="Buscar">
  </form>
<?php
require_once __DIR__ . "/database.php";
function rowData($info){
  echo "<td>";
  echo $info;
  echo "</td>";
}


$conn = databaseConnection();
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

  $query = sprintf("SELECT e.NombreEmpleado, r.FechaUA, r.Observacion, p.*, c.NombreCategoria FROM producto as p INNER JOIN categoria as c on p.Id_categoria = c.Id_categoria 
  INNER JOIN registrar as r on r.Id_producto = p.Id_producto INNER JOIN empleado as e on r.Id_empleado = e.Id_empleado 
  where p.unidad_medida IN (Select unidad_medida from producto where unidad_medida = '%s') AND 
  c.NombreCategoria IN (Select NombreCategoria from categoria where NombreCategoria = '%s');", $_POST["unidad"], $_POST["categoria"]);

$result = $conn->query($query);

printf("Select returned %d rows.\n", $result->num_rows);
echo "<br>";
echo "<table><tr>
<th>Nombre de empleado</th>
<th>Fecha</th>
<th>Observacion</th>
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
  rowData($obj->NombreEmpleado);
  rowData($obj->FechaUA);
  rowData($obj->Observacion);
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
