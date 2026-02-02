<?php
// ==================================================
// 3) CLASE PDO Y GESTION DE DE BASES DE DATOS CON COMENTARIOS EN CADA FUNCIÓN
// ==================================================


//en todas las funciones 
// parametro $dsn: Data Source Name, cadena de conexión a la base de datos
// parametro $usuario: nombre de usuario de la base de datos
// parametro $contraseña: contraseña del usuario de la base de datos
// parametro $consulta: consulta SQL a ejecutar 
// variable stmt: objeto PDOStatement para preparar y ejecutar consultas
// retornas la consulta con execute o fetchAll o fetch según corresponda


function createTable($dsn, $usuario, $contraseña, $consulta) { // Crea una tabla en la base de datos
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec($consulta);
        echo "Tabla creada correctamente.\n";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}


function insertData($dsn, $usuario, $contraseña, $consulta, $parametros) { // Inserta datos en una tabla
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare($consulta);
        return $stmt->execute($parametros);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return false;
    }
}

function getData($dsn, $usuario, $contraseña, $consulta) { // Obtiene datos de una tabla
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query($consulta);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return [];
    }

}

function getDataById($dsn, $usuario, $contraseña, $consulta, $parametros) { // Obtiene un dato específico por ID
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare($consulta);
        $stmt->execute($parametros);
        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return null;
    }
}

function updateData($dsn, $usuario, $contraseña, $consulta, $parametros) { // Actualiza datos en una tabla
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare($consulta);
        return $stmt->execute($parametros);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return false;
    }
}

function deleteData($dsn, $usuario, $contraseña, $consulta, $parametros) { // Elimina datos de una tabla
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare($consulta);
        return $stmt->execute($parametros);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return false;
    }
}

function loginUser($dsn, $usuario, $contraseña, $email, $passwordPlano) {
    $user = getUserByEmail($dsn, $usuario, $contraseña, $email);

    if (!$user) return [false, "Email o contraseña incorrectos"];

    if (!password_verify($passwordPlano, $user['password_hash'])) {
        return [false, "Email o contraseña incorrectos"];
    }

    // Sesión OK
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Guarda lo mínimo necesario
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nombre'] = $user['nombre'];
    $_SESSION['user_email'] = $user['email'];

    // (Opcional) regenerar id para evitar session fixation
    session_regenerate_id(true);

    return [true, "Login correcto"];
}
function getUserByEmail($dsn, $usuario, $contraseña, $email) { // Obtiene un usuario por email
    try {
        $pdo = new PDO($dsn, $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return null;
    }
}


// ==================================================
// 1) CREAR TABLA
createTable("mysql:host=localhost;dbname=pruebapdo;charset=utf8", "root", "", "
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
");


// ==================================================
// 4) EJEMPLO CRUD COMPLETO (usuarios)
// ==================================================

$dsn = "mysql:host=localhost;dbname=pruebapdo;charset=utf8";
$usuario = "root";
$contraseña = "";

insertData($dsn, $usuario, $contraseña,
    "INSERT INTO usuarios (nombre, email, password_hash)
     VALUES (:nombre, :email, :password_hash)",
    [
        ':nombre' => 'Juan Pérez',
        ':email' => 'juan.perez@example.com',
        ':password_hash' => password_hash('contraseña123', PASSWORD_DEFAULT)
    ]
);

// CREATE
function registerUser($dsn, $usuario, $contraseña, $nombre, $email, $passwordPlano) {
    $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

    return insertData($dsn, $usuario, $contraseña,
        "INSERT INTO usuarios (nombre, email, password_hash)
         VALUES (:nombre, :email, :password_hash)",
        [
            ':nombre' => $nombre,
            ':email' => $email,
            ':password_hash' => $hash
        ]
    );
}

// READ (todos)
$usuarios = getData($dsn, $usuario, $contraseña, "SELECT * FROM usuarios");

// READ (por id)
$usuarioPorId = getDataById($dsn, $usuario, $contraseña, "SELECT * FROM usuarios WHERE id = :id", [
    ':id' => 1
]);

// UPDATE
updateData($dsn, $usuario, $contraseña, "UPDATE usuarios SET nombre = :nombre, email = :email, password_hash = :password_hash WHERE id = :id", [
    ':nombre' => 'Ana Gómez',
    ':email' => 'ana.gomez@example.com',
     ':password_hash' => password_hash('nuevaContraseña456', PASSWORD_DEFAULT),
    ':id' => 1
]);

// DELETE
deleteData($dsn, $usuario, $contraseña, "DELETE FROM usuarios WHERE id = :id", [
    ':id' => 2
]);






?>