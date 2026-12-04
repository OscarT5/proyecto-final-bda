<?php
require_once __DIR__ . "/database.php";
$conn = databaseConnection();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = sprintf("UPDATE producto SET 
    Nombre='%s',
    unidad_medida='%s',
    Descripcion='%s',
    Precio_venta='%s',
    Precio_costo='%s',
    Id_categoria='%s',
    CantidadDisponible='%s',
    proveedor='%s'
    WHERE Id_producto='%s'",
    $_POST["nombre"],
    $_POST["unidad"],
    $_POST["desc"],
    $_POST["venta"],
    $_POST["costo"],
    $_POST["cat"],
    $_POST["stock"],
    $_POST["proveedor"],
    $_POST["id"]
);

$result = $conn->query($query);

if ($conn->query($query)) {
    header("Location: editForms.php?actualizado=1");
    exit;
} else {
    header("Location: editForms.php?error=" . urlencode($conn->error));
    exit;
}
?>
