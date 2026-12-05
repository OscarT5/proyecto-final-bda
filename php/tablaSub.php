<!DOCTYPE html>
<html>
  <head>
  <link rel="stylesheet" href="../fruteriayCMXL.css">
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

$rows = [];
if (isset($_POST["unidad"], $_POST["categoria"])) {
  $central = centralConnection();
  $categoryStatement = $central->prepare("SELECT Id_categoria FROM categoria WHERE NombreCategoria = ?");
  $categoryStatement->bind_param("s", $_POST["categoria"]);
  $categoryStatement->execute();
  $categoryIds = [];
  $categoryResult = $categoryStatement->get_result();
  while ($category = $categoryResult->fetch_assoc()) {
    $categoryIds[] = (int) $category["Id_categoria"];
  }

  $registrations = $central->query(
    "SELECT r.Id_producto, r.FechaUA, r.Observacion, e.NombreEmpleado
    FROM registrar AS r
    INNER JOIN empleado AS e ON r.Id_empleado = e.Id_empleado"
  );
  $registrationsByProduct = [];
  while ($registration = $registrations->fetch_assoc()) {
    $registrationsByProduct[$registration["Id_producto"]][] = $registration;
  }

  foreach (allProducts() as $product) {
    if (
      $product["unidad_medida"] !== $_POST["unidad"]
      || !in_array((int) $product["Id_categoria"], $categoryIds, true)
    ) {
      continue;
    }

    foreach ($registrationsByProduct[$product["Id_producto"]] ?? [] as $registration) {
      $rows[] = [$product, $registration];
    }
  }
}

printf("Select returned %d rows.\n", count($rows));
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

$categoryNames = [];
if ($rows) {
  $categories = centralConnection()->query("SELECT Id_categoria, NombreCategoria FROM categoria");
  while ($category = $categories->fetch_assoc()) {
    $categoryNames[$category["Id_categoria"]] = $category["NombreCategoria"];
  }
}

foreach ($rows as [$product, $registration]) {
  echo "<tr>";
  rowData($registration["NombreEmpleado"]);
  rowData($registration["FechaUA"]);
  rowData($registration["Observacion"]);
  rowData($product["Id_producto"]);
  rowData($product["Nombre"]);
  rowData($product["unidad_medida"]);
  rowData($product["Descripcion"]);
  rowData($product["Precio_venta"]);
  rowData($product["Precio_costo"]);
  rowData($categoryNames[$product["Id_categoria"]] ?? null);
  rowData($product["CantidadDisponible"]);
  rowData($product["proveedor"]);
  echo "</tr>";
}
echo "</table>";
?>

</html>
