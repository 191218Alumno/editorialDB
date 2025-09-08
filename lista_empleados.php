<?php
session_start();
if (!isset($_SESSION['empleado'])) {
    header("Location: login_empleado.php");
    exit;
}
include "conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Empleados</title>
</head>
<body>
<h2>Empleados Registrados</h2>
<a href="index.php">Inicio</a>
<table border="1">
<tr><th>Número</th><th>Nombre</th><th>Puesto</th><th>Fecha</th></tr>
<?php
$result = $conn->query("SELECT numero_empleado, nombre, puesto, fecha_registro FROM empleados ORDER BY fecha_registro DESC");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['numero_empleado']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['puesto']}</td>
            <td>{$row['fecha_registro']}</td>
          </tr>";
}
?>
</table>
</body>
</html>
