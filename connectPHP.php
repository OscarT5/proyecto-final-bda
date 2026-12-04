<?php
require_once __DIR__ . "/database.php";

$conn = databaseConnection();

$id = $_POST["id"];
$password = $_POST["password"];

$statement = $conn->prepare("SELECT Id_empleado, Contraseña FROM empleado WHERE Id_empleado = ?");
$statement->bind_param("i", $id);
$statement->execute();
$result = $statement->get_result();

while($obj = $result->fetch_object()){
  if (password_verify($password, $obj->Contraseña)){
    echo "Pass<br>";
    include "menu.php";
  }
  else{
    echo "No pass";
  }
}

?>
