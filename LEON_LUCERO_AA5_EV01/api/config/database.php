<?php

//Conexion

$host = "localhost";
$dbname = "api_usuarios";
$username = "root";
$password = "";

try {

    // Crear conexión PDO
    $conexion = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );

    // Configurar errores PDO
    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch(PDOException $e) {

    // Mostrar error conexión
    die(
        json_encode([
            "success" => false,
            "message" => "Error conexión: " . $e->getMessage()
        ])
    );

}

?>
