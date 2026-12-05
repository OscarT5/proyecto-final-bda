<?php
require_once __DIR__ . "/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit;
}

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
$password = $_POST["password"] ?? "";

$conn = centralConnection();
$statement = $conn->prepare("SELECT Id_empleado, Contraseña FROM empleado WHERE Id_empleado = ?");
$statement->bind_param("i", $id);
$statement->execute();
$employee = $statement->get_result()->fetch_assoc();

if (
  $id !== false
  && $password !== ""
  && $employee !== null
  && password_verify($password, $employee["Contraseña"])
) {
  header("Location: menu.php");
  exit;
}

header("Location: index.php?error=1");
exit;
