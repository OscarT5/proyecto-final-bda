
<?php
require_once __DIR__ . "/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    $product = [
      "Id_producto" => $_POST["id"],
      "Nombre" => $_POST["nombre"],
      "unidad_medida" => $_POST["unidad"],
      "Descripcion" => $_POST["desc"],
      "Precio_venta" => $_POST["venta"],
      "Precio_costo" => $_POST["costo"],
      "Id_categoria" => $_POST["cat"],
      "CantidadDisponible" => $_POST["stock"],
      "proveedor" => $_POST["proveedor"],
    ];

    createProduct($product);

    $conn = centralConnection();
    $statement = $conn->prepare(
      "INSERT INTO registrar (Id_producto, Id_empleado, FechaUA, Observacion) VALUES (?, ?, ?, ?)"
    );
    $employeeId = 1;
    $date = date("Y-m-d");
    $statement->bind_param("iiss", $product["Id_producto"], $employeeId, $date, $_POST["DESC"]);
    $statement->execute();
    $mensaje = "Producto registrado correctamente";
  } catch (Throwable $e) {
    $mensaje = $e->getMessage();
  }
}

$conn = centralConnection();
$categories = $conn->query("SELECT * FROM categoria");
?>
<!DOCTYPE html>
<html>
  <head>
  <title>Registrar Producto</title>
  <link rel="stylesheet" href="../fruteriayCMXL.css">
  </head>
  <body>
    <h2>Registrar Producto</h2>

    <?php if (isset($mensaje)): ?>
      <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

  <form method="post">
    <input type="number" placeholder="ID del producto" name="id" id="id">
    <input type="text" placeholder="Nombre" name="nombre" id="nombre">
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
    <textarea placeholder="Descripcion" name="desc" id="desc"></textarea>
    <input type="number" placeholder="Precio venta" name="venta" id="venta">
    <input type="number" placeholder="Costo" name="costo" id="costo">

    <select name="cat" id="cat">
        <?php
          while($obj = $categories->fetch_object()){
          echo "<option value=\"$obj->Id_categoria\" title=\"$obj->Descripcion\">$obj->NombreCategoria</option>";
          }
        ?>
    </select>

    <input type="number" placeholder="Cantidad disponible" name="stock" id="stock">
    <input type="text" placeholder="Proveedor" name="proveedor" id="proveedor">
    <input type="text" placeholder="Descripcion sobre registro" name="DESC" id="DESC">
    <input type="submit" value="Registrar">
  </form>
  </body>
</html>
