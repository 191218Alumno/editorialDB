<?php
session_start();
include "conexion.php";

if (isset($_POST['login'])) {
    $numero = $_POST['numero_empleado'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM empleados WHERE numero_empleado=?");
    $stmt->bind_param("i", $numero);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['empleado'] = $row['numero_empleado'];
            header("Location: lista_empleados.php");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Empleado no encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Empleado</title>
</head>
<body>
<h2>Iniciar Sesión Empleado</h2>
<form method="post">
  Número de Empleado: <input type="number" name="numero_empleado" required><br><br>
  Contraseña: <input type="password" name="password" required><br><br>
  <input type="submit" name="login" value="Entrar">
</form>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
</body>
</html>
