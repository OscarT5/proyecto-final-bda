<?php

require_once __DIR__ . "/database.php";

$central = centralConnection();
$constraint = $central->query(
    "SELECT COUNT(*) AS total
    FROM information_schema.REFERENTIAL_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar'
      AND CONSTRAINT_NAME = 'Id_producto_registrar'"
)->fetch_assoc();

if ((int) $constraint["total"] > 0) {
    $central->query("ALTER TABLE registrar DROP FOREIGN KEY Id_producto_registrar");
}

$nodes = productNodeConnections();
$products = $central->query("SELECT * FROM producto");
$delete = $central->prepare("DELETE FROM producto WHERE Id_producto = ?");
$migrated = 0;

while ($product = $products->fetch_assoc()) {
    $node = productNodeFor($product);
    $target = $nodes[$node];
    $statement = $target->prepare("SELECT 1 FROM producto WHERE Id_producto = ?");
    $statement->bind_param("i", $product["Id_producto"]);
    $statement->execute();

    if ($statement->get_result()->num_rows === 0) {
        insertProductOnNode($target, $product);
    }

    $delete->bind_param("i", $product["Id_producto"]);
    $delete->execute();
    $migrated++;
}

echo "Distributed product migration complete ({$migrated} products moved).\n";
