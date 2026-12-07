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
echo button("Consulta_1197680.php", "Consulta optimizada de productos mayores al umbral - 1197680") . "<br>";
echo button("Consulta_2100754.php", "Consulta de productos mayores a $50 con categoría - 2100754") . "<br>";
echo "<h2>Consultas Especiales</h2>";
echo button("consulta3Proyecto.php", "Consulta 3: Nombre, categoría y cantidad de productos medidos en Litros") . "<br>";
?>
