<?php

function databaseConnection(): mysqli
{
    $host = getenv("DB_HOST");
    $database = getenv("DB_NAME");
    $user = getenv("DB_USER");
    $password = getenv("DB_PASSWORD");

    if (!$host || !$database || !$user || !$password) {
        throw new RuntimeException("Database connection settings are required.");
    }

    $connection = new mysqli($host, $user, $password, $database);
    $connection->set_charset("utf8mb4");

    return $connection;
}
