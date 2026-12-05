<!DOCTYPE html>
<html>
  <head>
  <link rel="stylesheet" href="../fruteriayCMXL.css">
  </head>
  <body>
  <?php if (isset($_GET["error"])): ?>
    <p class="alert error">ID de empleado o contraseña incorrectos.</p>
  <?php endif; ?>
  <form action="connectPHP.php" method="post">
    <input type="number" placeholder="ID del empleado" name="id" id="id" required>
    <input type="password" placeholder="Contraseña" name="password" id="password" required>
    <input type="submit">
  </form>
  </body>
</html>
