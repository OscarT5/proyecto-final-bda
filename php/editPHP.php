<?php
require_once __DIR__ . "/database.php";

try {
    updateProduct([
        "Id_producto" => $_POST["id"],
        "Nombre" => $_POST["nombre"],
        "unidad_medida" => $_POST["unidad"],
        "Descripcion" => $_POST["desc"],
        "Precio_venta" => $_POST["venta"],
        "Precio_costo" => $_POST["costo"],
        "Id_categoria" => $_POST["cat"],
        "CantidadDisponible" => $_POST["stock"],
        "proveedor" => $_POST["proveedor"],
    ]);
    header("Location: editForms.php?actualizado=1");
    exit;
} catch (Throwable $e) {
    header("Location: editForms.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>
