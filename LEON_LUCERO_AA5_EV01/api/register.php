<?php

header("Content-Type: application/json");

// Incluir conexión
require_once "config/database.php";



$data = json_decode(file_get_contents("php://input"), true);

//campos no vacios

if(
    empty($data["usuario"]) ||
    empty($data["password"])
) {

    echo json_encode([
        "success" => false,
        "message" => "Usuario y contraseña son obligatorios"
    ]);

    exit;
}



$usuario = $data["usuario"];

// Encriptar contraseña
$password = password_hash(
    $data["password"],
    PASSWORD_DEFAULT
);

//INsert de usuario

try {

    $sql = "INSERT INTO usuarios(usuario, password)
            VALUES(:usuario, :password)";

    $stmt = $conexion->prepare($sql);

    $stmt->bindParam(":usuario", $usuario);
    $stmt->bindParam(":password", $password);

    $stmt->execute();

    echo json_encode([
        "success" => true,
        "message" => "Usuario registrado correctamente"
    ]);

} catch(PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error: usuario ya existe"
    ]);

}

?>
