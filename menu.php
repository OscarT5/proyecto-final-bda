<?php
function button($page, $text){
  echo "<form method=\"GET\" action=\"$page\">
  <input type=\"hidden\"></input>
  <button type=\"submit\">$text</button>
  </form>
  ";
}
  echo "
  <head>
  <link rel=\"stylesheet\" href=\"fruteriayCMXL.css\">
  </head>
";

if($_SERVER["REQUEST_METHOD"] === "POST"){
  echo button("agregarForms.php", "Agregar productos") . "<br>";
  echo button("editForms.php", "Modificar productos") . "<br>";
  echo button("eliminarProducto.php", "Eliminar productos") . "<br>";
  echo button("consultaParticular.php", "Consulta por ID") . "<br>";
  echo button("consultaGeneral.php", "Consulta general de productos") . "<br>";
  echo button("tablaProyeccion.php", "Consulta general de productos simplificada") . "<br>";
  echo button("tablaSeleccion.php", "Consulta unidad de medida") . "<br>";
  echo button("tablaUnion.php", "Consulta de nombres") . "<br>";
  echo button("tablaJoin.php", "Consulta con categorias") . "<br>";
  echo button("tablaSub.php", "Consulta con filtro de categorias y unidad") . "<br>";
}
?>
