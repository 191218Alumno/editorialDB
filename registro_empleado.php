<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro Empleado</title>
</head>
<body>
    <link rel="stylesheet" href="estilos.css">
<h2>Registrar Empleado</h2>
<form method="post">
  Nombre: <input type="text" name="nombre" required><br><br>
  Puesto:
  <select name="puesto" required>
    <option value="Editor">Editor</option>
    <option value="Escritor">Escritor</option>
    <option value="Publicista">Publicista</option>
    <option value="Corrector">Corrector</option>
  </select><br><br>
  Contraseña: <input type="password" name="password" required><br><br>
  <input type="submit" name="registrar" value="Registrar">
</form>
</body>
</html>

<?php
if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO empleados (nombre, puesto, password_hash) VALUES (?,?,?)");
    $stmt->bind_param("sss", $nombre, $puesto, $password);
    if ($stmt->execute()) {
        echo "Empleado registrado correctamente.";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
