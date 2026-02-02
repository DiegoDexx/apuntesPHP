<?php
require "apuntes3.php"; // aquí pondrías tus funciones + las nuevas (registerUser, etc.)

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $pass   = $_POST["password"] ?? "";

    if ($nombre === "" || $email === "" || $pass === "") {
        $msg = "Completa todos los campos";
    } else {
        $ok = registerUser($dsn, $usuario, $contraseña, $nombre, $email, $pass);
        $msg = $ok ? "Usuario registrado. Ya puedes iniciar sesión." : "No se pudo registrar (¿email ya existe?)";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Registro</title></head>
<body>
<h2>Registro</h2>
<p><?= htmlspecialchars($msg) ?></p>

<form method="post">
  <input name="nombre" placeholder="Nombre" required><br>
  <input name="email" type="email" placeholder="Email" required><br>
  <input name="password" type="password" placeholder="Contraseña" required><br>
  <button type="submit">Crear cuenta</button>
</form>

<a href="login.php">Ir a login</a>
</body>
</html>
