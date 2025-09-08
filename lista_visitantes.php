<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Visitantes</title>
</head>
<body>
<h2>Visitantes Registrados</h2>
<table border="1">
  <tr>
    <th>ID</th><th>Nombre</th><th>Trabajo</th><th>Motivo</th><th>Fecha</th>
  </tr>
<?php
$result = $conn->query("SELECT * FROM visitantes ORDER BY fecha_visita DESC");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id_visitante']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['trabajo']}</td>
            <td>{$row['motivo']}</td>
            <td>{$row['fecha_visita']}</td>
          </tr>";
}
?>
</table>
</body>
</html>
