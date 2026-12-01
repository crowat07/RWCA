<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "rupedu_db";

try {
    $conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    header("Content-Type: application/json; charset=UTF-8");
    http_response_code(500);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Error de conexión con la base de datos. Verifica que MySQL esté activo."
    ]);
    exit;
}
?>