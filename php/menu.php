<?php
function button($page, $text)
{
  echo "<form method=\"GET\" action=\"$page\"><button type=\"submit\">$text</button></form>";
}

  echo "
  <head>
  <link rel=\"stylesheet\" href=\"../fruteriayCMXL.css\">
  </head>
";

echo "<h2>Operaciones de productos</h2>";
echo button("agregarForms.php", "Agregar productos") . "<br>";
echo button("editForms.php", "Modificar productos") . "<br>";
echo button("eliminarProducto.php", "Eliminar productos") . "<br>";
echo "<h2>Consultas</h2>";
echo button("consultaParticular.php", "Consulta por ID") . "<br>";
echo button("consultaGeneral.php", "Consulta general de productos") . "<br>";
echo button("tablaProyeccion.php", "Consulta general de productos simplificada") . "<br>";
echo button("tablaSeleccion.php", "Consulta unidad de medida") . "<br>";
echo button("tablaUnion.php", "Consulta de nombres") . "<br>";
echo button("tablaJoin.php", "Consulta con categorias") . "<br>";
echo button("tablaSub.php", "Consulta con filtro de categorias y unidad") . "<br>";
echo "<h2>Consultas por integrante</h2>";
echo button("Consulta_Oscar.php", "Consulta de Oscar") . "<br>";
echo button("Consulta_Luis.php", "Consulta de Luis") . "<br>";
echo button("Consulta_Josue.php", "Consulta de Josué") . "<br>";
echo button("Consulta_Ethan.php", "Consulta de Ethan") . "<br>";
?>
