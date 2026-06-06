<?php

header("Content-Type: application/json");

// Incluir conexión
require_once "config/database.php";


$data = json_decode(file_get_contents("php://input"), true);

//Validar que los campos no esten vacions

if(
    empty($data["usuario"]) ||
    empty($data["password"])
) {

    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos"
    ]);

    exit;
}



$usuario = $data["usuario"];
$password = $data["password"];


//consulta de usuario

$sql = "SELECT * FROM usuarios WHERE usuario = :usuario";

$stmt = $conexion->prepare($sql);

$stmt->bindParam(":usuario", $usuario);

$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

//validacion

if(
    $user &&
    password_verify($password, $user["password"])
) {

    echo json_encode([
        "success" => true,
        "message" => "Autenticación satisfactoria"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Error en la autenticación"
    ]);

}

?>
