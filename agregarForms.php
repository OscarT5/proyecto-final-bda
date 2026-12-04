
<!DOCTYPE html>
<html>
  <head>
  <title>Registrar Producto</title>
  <link rel="stylesheet" href="fruteriayCMXL.css">
  </head>
  <body>
    <h2>Registrar Producto</h2>

<?php
require_once __DIR__ . "/database.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
  try{
  $conn = databaseConnection();
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  echo "<br>";

  $query = sprintf("INSERT INTO producto (Id_producto, Nombre, unidad_medida, Descripcion,
    Precio_venta, Precio_costo, Id_categoria, CantidadDisponible, proveedor)
    VALUES('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')", 
    $_POST["id"], $_POST["nombre"], $_POST["unidad"], $_POST["desc"], $_POST["venta"], $_POST["costo"],
    $_POST["cat"], $_POST["stock"], $_POST["proveedor"]);

  $result = $conn->query($query);

  $query = sprintf("INSERT INTO registrar (Id_producto, Id_empleado, FechaUA, Observacion) VALUES('%s', '%s', '%s', '%s');", $_POST['id'], "1", date("Y-m-d H:i:s"), $_POST["DESC"]);
  $result = $conn->query($query);
  echo "Producto registrado correctamente";
  }
  catch(Exception $e){echo $e->getMessage();}
  }
?>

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
            $conn = databaseConnection();
            if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
            }
          $query = "Select * FROM categoria";

          $result = $conn->query($query);
          while($obj = $result->fetch_object()){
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
