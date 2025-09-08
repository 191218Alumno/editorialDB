<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro Visitante</title>
</head>
<body>
    <link rel="stylesheet" href="estilos.css">
  <h2>Registro de Visitante</h2>
  <form method="post">
    Nombre: <input type="text" name="nombre" required><br><br>
    Trabajo: <input type="text" name="trabajo"><br><br>
    Motivo: <textarea name="motivo"></textarea><br><br>
    <input type="submit" name="registrar" value="Registrar">
  </form>
  <br>
  <a href="lista_visitantes.php">Ver lista de visitantes</a>
</body>
</html>

<?php
if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $trabajo = $_POST['trabajo'];
    $motivo = $_POST['motivo'];

    $stmt = $conn->prepare("INSERT INTO visitantes (nombre, trabajo, motivo) VALUES (?,?,?)");
    $stmt->bind_param("sss", $nombre, $trabajo, $motivo);
    if ($stmt->execute()) {
        echo "Visitante registrado correctamente.";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
