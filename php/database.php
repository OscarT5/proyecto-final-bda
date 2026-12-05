<?php

function connectDatabase(string $host, string $database): mysqli
{
    $connection = new mysqli(
        $host,
        getenv("DB_USER") ?: "kochi",
        getenv("DB_PASSWORD") ?: "kochi",
        $database
    );

    if ($connection->connect_error) {
        throw new RuntimeException("Database connection failed: " . $connection->connect_error);
    }

    return $connection;
}

function centralConnection(): mysqli
{
    return connectDatabase(
        getenv("DB_HOST") ?: "localhost",
        getenv("DB_NAME") ?: "proyecto_final"
    );
}

function productNodeConnections(): array
{
    $connections = [];

    foreach (["F1", "F2", "F3", "F4"] as $node) {
        $host = getenv("DB_{$node}_HOST");
        if (!$host) {
            throw new RuntimeException("Missing database host for node {$node}.");
        }

        $connections[$node] = connectDatabase(
            $host,
            getenv("DB_{$node}_NAME") ?: "proyecto_final_" . strtolower($node)
        );
    }

    return $connections;
}

function productNodeFor(array $product): string
{
    $priceThreshold = filter_var(getenv("FRAGMENT_PRICE_THRESHOLD") ?: "50", FILTER_VALIDATE_FLOAT);
    $stockThreshold = filter_var(getenv("FRAGMENT_STOCK_THRESHOLD") ?: "20", FILTER_VALIDATE_INT);

    if ($priceThreshold === false || $stockThreshold === false) {
        throw new RuntimeException("Invalid product fragment thresholds.");
    }

    $priceGroup = (float) $product["Precio_venta"] > $priceThreshold ? "HIGH" : "LOW";
    $stockGroup = (int) $product["CantidadDisponible"] > $stockThreshold ? "HIGH" : "LOW";
    $fragment = null;

    foreach (["F1", "F2", "F3", "F4"] as $node) {
        if (
            getenv("{$node}_PRICE_GROUP") === $priceGroup
            && getenv("{$node}_STOCK_GROUP") === $stockGroup
        ) {
            if ($fragment !== null) {
                throw new RuntimeException("Product fragment configuration is ambiguous.");
            }
            $fragment = $node;
        }
    }

    if ($fragment === null) {
        throw new RuntimeException("Product fragment configuration does not cover this product.");
    }

    return $fragment;
}

function productInsertValues(array $product): array
{
    return [
        (int) $product["Id_producto"],
        $product["Nombre"],
        $product["unidad_medida"],
        $product["Descripcion"],
        (float) $product["Precio_venta"],
        (float) $product["Precio_costo"],
        (int) $product["Id_categoria"],
        (int) $product["CantidadDisponible"],
        $product["proveedor"],
    ];
}

function insertProductOnNode(mysqli $connection, array $product): void
{
    $statement = $connection->prepare(
        "INSERT INTO producto
        (Id_producto, Nombre, unidad_medida, Descripcion, Precio_venta, Precio_costo, Id_categoria, CantidadDisponible, proveedor)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $values = productInsertValues($product);
    $statement->bind_param(
        "isssddiis",
        $values[0],
        $values[1],
        $values[2],
        $values[3],
        $values[4],
        $values[5],
        $values[6],
        $values[7],
        $values[8]
    );
    $statement->execute();
}

function findProduct(int $id): ?array
{
    $found = null;
    foreach (productNodeConnections() as $node => $connection) {
        $statement = $connection->prepare("SELECT * FROM producto WHERE Id_producto = ?");
        $statement->bind_param("i", $id);
        $statement->execute();
        $result = $statement->get_result();

        if ($result->num_rows > 0) {
            if ($found !== null) {
                throw new RuntimeException("Duplicate product ID found in multiple nodes.");
            }
            $found = ["node" => $node, "row" => $result->fetch_assoc()];
        }
    }

    return $found;
}

function allProducts(): array
{
    $products = [];
    $ids = [];

    foreach (productNodeConnections() as $connection) {
        $result = $connection->query("SELECT * FROM producto");
        while ($product = $result->fetch_assoc()) {
            if (isset($ids[$product["Id_producto"]])) {
                throw new RuntimeException("Duplicate product ID found in multiple nodes.");
            }
            $ids[$product["Id_producto"]] = true;
            $products[] = $product;
        }
    }

    return $products;
}

function createProduct(array $product): void
{
    if (findProduct((int) $product["Id_producto"]) !== null) {
        throw new RuntimeException("Ya existe un producto con ese ID.");
    }

    $connections = productNodeConnections();
    insertProductOnNode($connections[productNodeFor($product)], $product);
}

function updateProduct(array $product): void
{
    $id = (int) $product["Id_producto"];
    $existing = findProduct($id);
    if ($existing === null) {
        throw new RuntimeException("No se encontró el producto para actualizar.");
    }

    $connections = productNodeConnections();
    $targetNode = productNodeFor($product);
    $target = $connections[$targetNode];

    if ($existing["node"] === $targetNode) {
        $statement = $target->prepare(
            "UPDATE producto SET Nombre = ?, unidad_medida = ?, Descripcion = ?, Precio_venta = ?,
            Precio_costo = ?, Id_categoria = ?, CantidadDisponible = ?, proveedor = ? WHERE Id_producto = ?"
        );
        $statement->bind_param(
            "sssddiisi",
            $product["Nombre"],
            $product["unidad_medida"],
            $product["Descripcion"],
            $product["Precio_venta"],
            $product["Precio_costo"],
            $product["Id_categoria"],
            $product["CantidadDisponible"],
            $product["proveedor"],
            $id
        );
        $statement->execute();
        return;
    }

    insertProductOnNode($target, $product);
    $statement = $connections[$existing["node"]]->prepare("DELETE FROM producto WHERE Id_producto = ?");
    $statement->bind_param("i", $id);
    $statement->execute();
}

function deleteProduct(int $id): bool
{
    $existing = findProduct($id);
    if ($existing === null) {
        return false;
    }

    $connection = productNodeConnections()[$existing["node"]];
    $statement = $connection->prepare("DELETE FROM producto WHERE Id_producto = ?");
    $statement->bind_param("i", $id);
    $statement->execute();

    return $statement->affected_rows > 0;
}
