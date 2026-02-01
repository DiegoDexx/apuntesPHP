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


// ==================================================
// 1) CREAR TABLA
createTable("mysql:host=localhost;dbname=pruebapdo;charset=utf8", "root", "", "
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE=InnoDB;
");

// ==================================================
// 4) EJEMPLO CRUD COMPLETO (usuarios)
// ==================================================

$dsn = "mysql:host=localhost;dbname=pruebapdo;charset=utf8";
$usuario = "root";
$contraseña = "";

// CREATE
insertData($dsn, $usuario, $contraseña, "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)", [
    ':nombre' => 'Ana',
    ':email' => 'ana@example.com'
]);

// READ (todos)
$usuarios = getData($dsn, $usuario, $contraseña, "SELECT * FROM usuarios");

// READ (por id)
$usuarioPorId = getDataById($dsn, $usuario, $contraseña, "SELECT * FROM usuarios WHERE id = :id", [
    ':id' => 1
]);

// UPDATE
updateData($dsn, $usuario, $contraseña, "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id", [
    ':nombre' => 'Ana Gómez',
    ':email' => 'ana.gomez@example.com',
    ':id' => 1
]);

// DELETE
deleteData($dsn, $usuario, $contraseña, "DELETE FROM usuarios WHERE id = :id", [
    ':id' => 2
]);






?>