<?php
require_once __DIR__ . "/database.php";
$conn = databaseConnection();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$producto = [
    "Id_producto" => "",
    "Nombre" => "",
    "unidad_medida" => "",
    "Descripcion" => "",
    "Precio_venta" => "",
    "Precio_costo" => "",
    "Id_categoria" => "",
    "CantidadDisponible" => "",
    "proveedor" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["buscar"])) {
    $id = $_POST["id"];
    $query = "SELECT * FROM producto WHERE Id_producto = '$id'";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
    } else {
        echo '<div class="alert error">
                <strong>¡Error!</strong> Producto no encontrado.
                <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>
              </div>';
    }
  }

?>
<?php if (isset($_GET['actualizado'])): ?>
  <div class="alert correcto">
    <strong>¡Bien!</strong> Producto actualizado correctamente.
    <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
  </div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert error">
    <strong>¡Error!</strong> <?= htmlspecialchars($_GET['error']) ?>
    <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
  </div>
<?php endif; ?>

<script> //meti esto porque al momento de actualizar se quedaba siempre en Actualizado correctamente 
//osea que se quedaba con el url de actualizado=1 y lo que tenia que hacer es refrescar la pagina.
  if (window.history.replaceState) {
    const url = new URL(window.location);
    url.searchParams.delete('actualizado');
    url.searchParams.delete('error');
    window.history.replaceState({}, document.title, url.pathname);
  }
</script>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
  <link rel="stylesheet" href="fruteriayCMXL.css">
</head>
<body>
  <h2>Ingresa el ID del producto a editar</h2>
  <form method="post">
    <input type="number" placeholder="ID del producto" name="id" value="<?= $producto['Id_producto'] ?>">
    <input type="submit" name="buscar" value="Buscar">
  </form>

  <h2>Editar producto</h2>
  <form action="editPHP.php" method="post">
    <input type="number" placeholder="ID del producto" name="id" id="id" value="<?= $producto['Id_producto'] ?>" required>
    <input type="text" placeholder="Nombre" name="nombre" id="nombre" value="<?= $producto['Nombre'] ?>">
    
    <select name="unidad" id="unidad">
      <?php
      $opciones = ["Kg", "g", "u", "Docena", "Media docena", "L", "ml", "Caja", "Bolsa", "Saco", "Canastilla", "Bulto", "Mazo", "Bandeja"];
      foreach ($opciones as $opcion) {
        $selected = ($producto['unidad_medida'] == $opcion) ? "selected" : "";
        echo "<option value='$opcion' $selected>$opcion</option>";
      }
      ?>
    </select>
    
    <textarea placeholder="Descripcion" name="desc" id="desc"><?= $producto['Descripcion'] ?></textarea>
    <input type="number" placeholder="Precio venta" name="venta" id="venta" value="<?= $producto['Precio_venta'] ?>">
    <input type="number" placeholder="Costo" name="costo" id="costo" value="<?= $producto['Precio_costo'] ?>">
    <input type="number" placeholder="Categoria" name="cat" id="cat" value="<?= $producto['Id_categoria'] ?>">
    <input type="number" placeholder="Cantidad disponible" name="stock" id="stock" value="<?= $producto['CantidadDisponible'] ?>">
    <input type="text" placeholder="Proveedor" name="proveedor" id="proveedor" value="<?= $producto['proveedor'] ?>">
    <input type="submit" value="Actualizar">
  </form>
</body>
</html>
