<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Método no permitido."
    ]);
    exit;
}

// Leer datos de forma segura
$nombre = "";
if (isset($_POST["nombre"])) {
    $nombre = trim($_POST["nombre"]);
}

$email = "";
if (isset($_POST["email"])) {
    $email = trim($_POST["email"]);
}

$telefono = "";
if (isset($_POST["telefono"])) {
    $telefono = trim($_POST["telefono"]);
}

$perfil = "";
if (isset($_POST["perfil"])) {
    $perfil = trim($_POST["perfil"]);
}

$motivo = "";
if (isset($_POST["motivo"])) {
    $motivo = trim($_POST["motivo"]);
}

$mensaje = "";
if (isset($_POST["mensaje"])) {
    $mensaje = trim($_POST["mensaje"]);
}

$terminos = 0;
if (isset($_POST["terminos"]) && $_POST["terminos"] === "1") {
    $terminos = 1;
}

// 1. Campos obligatorios
if ($nombre === "" || $email === "" || $perfil === "" || $motivo === "" || $mensaje === "" || $terminos === 0) {
    http_response_code(400);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Por favor, completa todos los campos obligatorios."
    ]);
    exit;
}

// 2. Longitudes máximas
if (mb_strlen($nombre) > 120) {
    http_response_code(400);
    echo json_encode(["exito" => false, "mensaje" => "El nombre no puede superar los 120 caracteres."]);
    exit;
}

if (mb_strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["exito" => false, "mensaje" => "Ingresa un correo electrónico válido."]);
    exit;
}

if (mb_strlen($mensaje) > 500) {
    http_response_code(400);
    echo json_encode(["exito" => false, "mensaje" => "El mensaje no puede superar los 500 caracteres."]);
    exit;
}

// 3. Teléfono opcional (formato válido o NULL si está vacío)
if ($telefono === "") {
    $telefono = null;
} else {
    if (!preg_match("/^[0-9+\-\s()]{6,30}$/", $telefono)) {
        http_response_code(400);
        echo json_encode(["exito" => false, "mensaje" => "El teléfono contiene caracteres no válidos."]);
        exit;
    }
}

// 4. Validar opciones permitidas (listas blancas)
$perfilesPermitidos = ["Estudiante", "Profesor", "Visitante"];
if (!in_array($perfil, $perfilesPermitidos, true)) {
    http_response_code(400);
    echo json_encode(["exito" => false, "mensaje" => "El perfil seleccionado no es válido."]);
    exit;
}

$motivosPermitidos = ["duda_curso", "problema_tecnico", "sugerencia", "colaboracion", "otro"];
if (!in_array($motivo, $motivosPermitidos, true)) {
    http_response_code(400);
    echo json_encode(["exito" => false, "mensaje" => "El motivo seleccionado no es válido."]);
    exit;
}

// 5. Filtrar checkboxes de áreas
$areasPermitidas = ["Programación", "Matemáticas", "Idiomas", "Diseño", "Otros"];
$areasValidas = [];
if (isset($_POST["areas"]) && is_array($_POST["areas"])) {
    foreach ($_POST["areas"] as $area) {
        if (in_array($area, $areasPermitidas, true)) {
            $areasValidas[] = $area;
        }
    }
}

$areas = null;
if (count($areasValidas) > 0) {
    $areas = implode(", ", $areasValidas);
}

// 6. Insertar en MySQL con manejo de errores
try {
    $sql = "INSERT INTO contactos (nombre, email, telefono, perfil, motivo, areas, mensaje, acepto_terminos)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssssssi", $nombre, $email, $telefono, $perfil, $motivo, $areas, $mensaje, $terminos);
    $stmt->execute();

    echo json_encode([
        "exito" => true,
        "mensaje" => "¡Mensaje enviado correctamente! Gracias por escribir a Rupedu."
    ]);

    $stmt->close();
    $conexion->close();
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Ocurrió un error al guardar el mensaje en la base de datos."
    ]);
}
?>