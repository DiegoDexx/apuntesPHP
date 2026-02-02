<?php

require "apuntes3.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";

    [$ok, $mensaje] = loginUser($dsn, $db_user, $db_pass, $email, $pass);
    $msg = $mensaje;

    if ($ok) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<p><?= htmlspecialchars($msg) ?></p>

<form method="post">
  <input name="email" type="email" placeholder="Email" required><br>
  <input name="password" type="password" placeholder="Contraseña" required><br>
  <button type="submit">Entrar</button>
</form>

<a href="register.php">Crear cuenta</a>
</body>
</html>
